<?php

namespace Tests\Feature;

use App\Mail\AppointmentRequest;
use App\Models\Specialites;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthAndFormSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_locked_after_five_failed_attempts(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('toLogin'), ['email' => $user->email, 'password' => 'wrong-pass'])
                ->assertSessionHasErrors('email');
        }

        // Even the right password is refused while locked out.
        $this->post(route('toLogin'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_ends_the_session(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        $this->actingAs($user)->withSession(['google_access_token' => 'secret']);

        $this->delete(route('logout'))
            ->assertRedirect(route('home'))
            ->assertSessionMissing('google_access_token');
        $this->assertGuest();
    }

    public function test_appointment_form_is_rate_limited_and_uses_configured_inbox(): void
    {
        Mail::fake();
        config(['clinic.appointments_email' => 'rdv@clinic.test']);
        $specialite = Specialites::forceCreate(['nom' => 'Cardiologie']);

        $payload = [
            'name' => 'Amina Test',
            'cin' => 'AB123456',
            'email' => 'amina@example.com',
            'phone' => '0612345678',
            'specialite' => $specialite->id,
            'availability' => now()->addWeek()->toDateString(),
        ];

        for ($i = 0; $i < 3; $i++) {
            $this->from(route('form'))->post(route('sendForm'), $payload)
                ->assertSessionHas('success');
        }

        $this->from(route('form'))->post(route('sendForm'), $payload)
            ->assertRedirect(route('form'))
            ->assertSessionHasErrors('name');

        Mail::assertSent(AppointmentRequest::class, 3);
        Mail::assertSent(AppointmentRequest::class, fn ($mail) => $mail->hasTo('rdv@clinic.test'));
    }
}
