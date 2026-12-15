<?php

namespace Tests\Feature;

use App\Mail\AppointmentRequest as AppointmentRequestMail;
use App\Mail\rdvMail;
use App\Mail\RequestDeclinedMail;
use App\Models\AppointmentRequest;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Rdvs;
use App\Models\Schedule;
use App\Models\Specialites;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppointmentRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    private Specialites $cardio;
    private Medecin $doctor;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        $this->cardio = Specialites::forceCreate(['nom' => 'Cardiologie']);
        $doctorUser = User::factory()->create(['name' => 'Alaoui']);
        $this->doctor = Medecin::forceCreate(['user_id' => $doctorUser->id, 'specialites_id' => $this->cardio->id]);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    private function slot(Medecin $medecin, string $date, string $status = 'available'): Schedule
    {
        return Schedule::forceCreate(['medecin_id' => $medecin->id, 'date' => $date, 'time' => '09:30:00', 'status' => $status]);
    }

    private function pendingRequest(array $overrides = []): AppointmentRequest
    {
        return AppointmentRequest::create(array_merge([
            'name' => 'Amina Benali',
            'cin' => 'AB123456',
            'email' => 'amina@example.com',
            'phone' => '0612345678',
            'specialite_id' => $this->cardio->id,
            'preferred_date' => now()->addDays(3)->toDateString(),
        ], $overrides));
    }

    public function test_public_form_saves_the_request_and_alerts_the_clinic(): void
    {
        $this->post(route('sendForm'), [
            'name' => 'Amina Benali',
            'cin' => 'ab123456',
            'email' => 'amina@example.com',
            'phone' => '0612345678',
            'specialite' => $this->cardio->id,
            'availability' => now()->addDays(3)->toDateString(),
        ])->assertSessionHas('success');

        $request = AppointmentRequest::sole();
        $this->assertSame('pending', $request->status);
        $this->assertSame('AB123456', $request->cin);
        $this->assertSame('0612345678', $request->phone);
        Mail::assertSent(AppointmentRequestMail::class, fn ($m) => $m->request->is($request));
    }

    public function test_admin_sees_pending_requests_and_free_slots(): void
    {
        $req = $this->pendingRequest();
        $slot = $this->slot($this->doctor, now()->addDays(3)->toDateString());

        $this->actingAs($this->admin)->get(route('requests.index'))
            ->assertOk()->assertSee('Amina Benali');

        $this->actingAs($this->admin)->get(route('requests.show', $req))
            ->assertOk()
            ->assertSee('value="'.$slot->id.'"', false)
            ->assertSee('Dr Alaoui');
    }

    public function test_accepting_creates_patient_and_appointment_and_emails_the_patient(): void
    {
        $req = $this->pendingRequest();
        $slot = $this->slot($this->doctor, now()->addDays(4)->toDateString());

        $this->actingAs($this->admin)
            ->post(route('requests.accept', $req), ['schedule_id' => $slot->id])
            ->assertRedirect(route('requests.index'));

        $req->refresh();
        $this->assertSame('accepted', $req->status);
        $this->assertSame($this->admin->id, $req->handled_by);

        $patient = Patient::where('cin', 'AB123456')->sole();
        $this->assertSame('Amina', $patient->prenom);
        $this->assertSame('Benali', $patient->nom);

        $rdv = Rdvs::sole();
        $this->assertSame($req->rdv_id, $rdv->id);
        $this->assertSame($patient->id, $rdv->patient_id);
        $this->assertSame($this->doctor->id, $rdv->medecin_id);
        $this->assertSame('booked', $slot->fresh()->status);

        Mail::assertSent(rdvMail::class, fn ($m) => $m->hasTo('amina@example.com') && $m->time === '09:30');
    }

    public function test_accepting_reuses_an_existing_patient_with_the_same_cin(): void
    {
        $existing = Patient::forceCreate(['nom' => 'Benali', 'prenom' => 'Amina', 'cin' => 'AB123456', 'email' => 'old@example.com']);
        $req = $this->pendingRequest();
        $slot = $this->slot($this->doctor, now()->addDays(4)->toDateString());

        $this->actingAs($this->admin)->post(route('requests.accept', $req), ['schedule_id' => $slot->id]);

        $this->assertSame(1, Patient::count());
        $this->assertSame($existing->id, Rdvs::sole()->patient_id);
    }

    public function test_cannot_accept_with_a_booked_slot_or_a_slot_from_another_specialty(): void
    {
        $req = $this->pendingRequest();
        $booked = $this->slot($this->doctor, now()->addDays(4)->toDateString(), 'booked');

        $neuro = Specialites::forceCreate(['nom' => 'Neurologie']);
        $neuroDoctor = Medecin::forceCreate(['user_id' => User::factory()->create()->id, 'specialites_id' => $neuro->id]);
        $neuroSlot = $this->slot($neuroDoctor, now()->addDays(4)->toDateString());

        $this->actingAs($this->admin)->post(route('requests.accept', $req), ['schedule_id' => $booked->id])
            ->assertSessionHasErrors('schedule_id');
        $this->actingAs($this->admin)->post(route('requests.accept', $req), ['schedule_id' => $neuroSlot->id])
            ->assertSessionHas('error');

        $this->assertSame('pending', $req->fresh()->status);
        $this->assertSame('available', $neuroSlot->fresh()->status);
        $this->assertSame(0, Rdvs::count());
        Mail::assertNotSent(rdvMail::class);
    }

    public function test_a_handled_request_cannot_be_handled_again(): void
    {
        $req = $this->pendingRequest();
        $this->actingAs($this->admin)->post(route('requests.decline', $req), ['decline_reason' => 'Complet']);
        $slot = $this->slot($this->doctor, now()->addDays(4)->toDateString());

        $this->actingAs($this->admin)->post(route('requests.accept', $req), ['schedule_id' => $slot->id])
            ->assertSessionHas('error');

        $this->assertSame('declined', $req->fresh()->status);
        $this->assertSame(0, Rdvs::count());
    }

    public function test_declining_records_the_reason_and_emails_the_patient(): void
    {
        $req = $this->pendingRequest();

        $this->actingAs($this->admin)
            ->post(route('requests.decline', $req), ['decline_reason' => 'Aucun créneau cette semaine'])
            ->assertRedirect(route('requests.index'));

        $req->refresh();
        $this->assertSame('declined', $req->status);
        $this->assertSame('Aucun créneau cette semaine', $req->decline_reason);
        Mail::assertSent(RequestDeclinedMail::class, fn ($m) => $m->hasTo('amina@example.com'));
    }

    public function test_doctors_and_guests_cannot_reach_the_requests_inbox(): void
    {
        $req = $this->pendingRequest();

        $this->get(route('requests.index'))->assertRedirect(route('login'));
        $this->actingAs($this->doctor->user)->get(route('requests.show', $req))->assertRedirect(route('home'));
        $this->actingAs($this->doctor->user)->post(route('requests.decline', $req))->assertRedirect(route('home'));

        $this->assertSame('pending', $req->fresh()->status);
    }

    public function test_emails_render(): void
    {
        $req = $this->pendingRequest();

        $this->assertStringContainsString('Amina Benali', (new AppointmentRequestMail($req))->render());
        $this->assertStringContainsString('09:30', (new rdvMail('Amina Benali', 'lundi 21 décembre 2026', '09:30', 'Alaoui', 'Cardiologie'))->render());
        $req->decline_reason = 'Complet';
        $this->assertStringContainsString('Complet', (new RequestDeclinedMail($req))->render());
    }
}
