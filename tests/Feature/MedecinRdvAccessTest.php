<?php

namespace Tests\Feature;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Rdvs;
use App\Models\Schedule;
use App\Models\Specialites;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedecinRdvAccessTest extends TestCase
{
    use RefreshDatabase;

    private Specialites $specialite;

    protected function setUp(): void
    {
        parent::setUp();
        $this->specialite = Specialites::forceCreate(['nom' => 'Cardiologie']);
    }

    private function makeMedecin(): Medecin
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'medecin'])->save();

        return Medecin::forceCreate([
            'user_id' => $user->id,
            'specialites_id' => $this->specialite->id,
        ]);
    }

    private function makeSlot(Medecin $medecin, string $status = 'available'): Schedule
    {
        return Schedule::forceCreate([
            'medecin_id' => $medecin->id,
            'date' => now()->addDays(3)->toDateString(),
            'time' => '10:00:00',
            'status' => $status,
        ]);
    }

    private function makePatient(string $cin): Patient
    {
        return Patient::forceCreate([
            'nom' => 'Nom'.$cin,
            'prenom' => 'Prenom'.$cin,
            'cin' => $cin,
            'email' => strtolower($cin).'@example.com',
        ]);
    }

    private function makeRdv(Medecin $medecin, Patient $patient): Rdvs
    {
        return Rdvs::forceCreate([
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'schedule_id' => $this->makeSlot($medecin, 'booked')->id,
            'etat_de_rdv' => 'encour',
        ]);
    }

    public function test_doctor_cannot_touch_another_doctors_appointment(): void
    {
        $owner = $this->makeMedecin();
        $other = $this->makeMedecin();
        $rdv = $this->makeRdv($owner, $this->makePatient('AB123456'));

        $this->actingAs($other->user);

        $this->get(route('medecin.rdvs.show', $rdv))->assertNotFound();
        $this->get(route('medecin.rdvs.edit', $rdv->id))->assertNotFound();
        $this->get(route('medecin.rdvs.downloadPdf', $rdv->id))->assertNotFound();
        $this->post(route('medecin.rdvs.updateEtat', $rdv->id), ['etat_de_rdv' => 'annuler'])->assertNotFound();
        $this->put(route('medecin.rdvs.update', $rdv->id), [
            'patient_id' => $rdv->patient_id,
            'schedule_id' => $this->makeSlot($other)->id,
        ])->assertNotFound();
        $this->delete(route('medecin.rdvs.destroy', $rdv))->assertNotFound();

        $rdv->refresh();
        $this->assertSame('encour', $rdv->etat_de_rdv);
        $this->assertSame($owner->id, $rdv->medecin_id);
    }

    public function test_doctor_can_update_status_of_own_appointment_with_valid_value_only(): void
    {
        $medecin = $this->makeMedecin();
        $rdv = $this->makeRdv($medecin, $this->makePatient('AB123456'));
        $this->actingAs($medecin->user);

        $this->post(route('medecin.rdvs.updateEtat', $rdv->id), ['etat_de_rdv' => 'hacked'])
            ->assertSessionHasErrors('etat_de_rdv');
        $this->assertSame('encour', $rdv->fresh()->etat_de_rdv);

        $this->post(route('medecin.rdvs.updateEtat', $rdv->id), ['etat_de_rdv' => 'realise'])
            ->assertRedirect(route('medecin.rdvs.index'));
        $this->assertSame('realise', $rdv->fresh()->etat_de_rdv);
    }

    public function test_patient_search_only_returns_the_doctors_own_patients(): void
    {
        $medecin = $this->makeMedecin();
        $other = $this->makeMedecin();
        $mine = $this->makePatient('AB111111');
        $theirs = $this->makePatient('AB222222');
        $this->makeRdv($medecin, $mine);
        $this->makeRdv($other, $theirs);

        $this->actingAs($medecin->user);

        $ids = collect($this->getJson(route('medecin.search-patients', ['search' => 'Nom']))->json())->pluck('id');
        $this->assertTrue($ids->contains($mine->id));
        $this->assertFalse($ids->contains($theirs->id));
    }

    public function test_doctor_cannot_book_another_doctors_slot_or_patient(): void
    {
        $medecin = $this->makeMedecin();
        $other = $this->makeMedecin();
        $mine = $this->makePatient('AB111111');
        $theirs = $this->makePatient('AB222222');
        $this->makeRdv($medecin, $mine);
        $this->makeRdv($other, $theirs);
        $otherSlot = $this->makeSlot($other);

        $this->actingAs($medecin->user);

        $this->post(route('medecin.rdvs.store'), ['patient_id' => $mine->id, 'schedule_id' => $otherSlot->id])
            ->assertSessionHasErrors('schedule_id');
        $this->post(route('medecin.rdvs.store'), ['patient_id' => $theirs->id, 'schedule_id' => $this->makeSlot($medecin)->id])
            ->assertSessionHasErrors('patient_id');

        $this->assertSame('available', $otherSlot->fresh()->status);
    }

    public function test_booking_and_deleting_own_appointment_updates_the_slot(): void
    {
        $medecin = $this->makeMedecin();
        $patient = $this->makePatient('AB111111');
        $this->makeRdv($medecin, $patient);
        $slot = $this->makeSlot($medecin);

        $this->actingAs($medecin->user);

        $this->post(route('medecin.rdvs.store'), ['patient_id' => $patient->id, 'schedule_id' => $slot->id])
            ->assertRedirect(route('medecin.rdvs.index'));
        $this->assertSame('booked', $slot->fresh()->status);

        $rdv = Rdvs::where('schedule_id', $slot->id)->firstOrFail();
        $this->delete(route('medecin.rdvs.destroy', $rdv))->assertRedirect(route('medecin.rdvs.index'));
        $this->assertSame('available', $slot->fresh()->status);
    }

    public function test_failed_reschedule_keeps_the_current_slot_booked(): void
    {
        $medecin = $this->makeMedecin();
        $rdv = $this->makeRdv($medecin, $this->makePatient('AB111111'));
        $taken = $this->makeSlot($medecin, 'booked');

        $this->actingAs($medecin->user);

        $this->put(route('medecin.rdvs.update', $rdv->id), [
            'patient_id' => $rdv->patient_id,
            'schedule_id' => $taken->id,
        ])->assertSessionHas('error');

        $this->assertSame('booked', $rdv->schedule->fresh()->status);
        $this->assertSame($rdv->schedule_id, $rdv->fresh()->schedule_id);
    }

    public function test_admin_status_update_rejects_unknown_values(): void
    {
        $medecin = $this->makeMedecin();
        $rdv = $this->makeRdv($medecin, $this->makePatient('AB111111'));
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin);

        $this->post(route('rdvs.updateEtat', $rdv->id), ['etat_de_rdv' => 'hacked'])
            ->assertSessionHasErrors('etat_de_rdv');
        $this->assertSame('encour', $rdv->fresh()->etat_de_rdv);
    }
}
