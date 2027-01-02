<?php

namespace Tests\Feature;

use App\Mail\EmailVerificationCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_an_unverified_customer_a_six_digit_code(): void
    {
        $this->freezeTime();
        Mail::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.com',
            'phone' => '081234567890',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
        ]);

        $response->assertRedirect(route('email.verification.show'));
        $user = User::query()->where('email', 'nadia@example.com')->firstOrFail();
        $this->assertGuest();
        $this->assertNull($user->email_verified_at);

        Mail::assertSent(EmailVerificationCode::class, function (EmailVerificationCode $mail): bool {
            return $mail->hasTo('nadia@example.com')
                && preg_match('/^\d{6}$/', $mail->code) === 1;
        });

        $mail = Mail::sent(EmailVerificationCode::class)->first();
        $verification = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        $this->assertNotNull($verification);
        $this->assertSame('registration', $verification->purpose);
        $this->assertTrue(Hash::check($mail->code, $verification->code_hash));
        $this->assertNotSame($mail->code, $verification->code_hash);
        $this->assertSame(
            now()->addMinutes(5)->toDateTimeString(),
            Carbon::parse($verification->expires_at)->toDateTimeString(),
        );
    }

    public function test_valid_code_verifies_the_registration_and_logs_in_the_customer(): void
    {
        Mail::fake();

        $this->post(route('register.store'), [
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.com',
            'phone' => '081234567890',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
        ]);

        $user = User::query()->where('email', 'nadia@example.com')->firstOrFail();
        $mail = Mail::sent(EmailVerificationCode::class)->first();

        $this->post(route('email.verification.verify'), ['code' => $mail->code])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertDatabaseMissing('email_verification_codes', ['user_id' => $user->id]);
    }

    public function test_email_link_opens_the_verification_popup_without_relying_on_the_registration_session(): void
    {
        Mail::fake();

        $this->post(route('register.store'), [
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.com',
            'phone' => '081234567890',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
        ]);

        $user = User::query()->where('email', 'nadia@example.com')->firstOrFail();
        $mail = Mail::sent(EmailVerificationCode::class)->first();
        $this->assertSame(1, preg_match('/href="([^"]*email\/verify[^"]*)"/', $mail->render(), $matches));
        $verificationUrl = html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5);

        $this->withSession(['email_verification_user_id' => null])
            ->get(route('email.verification.show', ['user' => $user->id]))
            ->assertForbidden();

        $this->withSession(['email_verification_user_id' => null])
            ->get($verificationUrl)
            ->assertOk()
            ->assertSee('data-email-verification-dialog', false)
            ->assertSee('nadia@example.com');

        $this->post(route('email.verification.verify'), ['code' => $mail->code])
            ->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_expired_code_is_rejected_and_resending_issues_a_different_code(): void
    {
        Mail::fake();

        $this->post(route('register.store'), [
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.com',
            'phone' => '081234567890',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
        ]);

        $oldCode = Mail::sent(EmailVerificationCode::class)->first()->code;

        $this->post(route('email.verification.verify'), ['code' => '000000'])
            ->assertRedirect(route('email.verification.show'))
            ->assertSessionHasErrors('code');

        $this->travel(6)->minutes();

        $this->post(route('email.verification.verify'), ['code' => $oldCode])
            ->assertRedirect(route('email.verification.show'))
            ->assertSessionHasErrors('code');

        $this->post(route('email.verification.resend'))
            ->assertRedirect(route('email.verification.show'));

        $newCode = Mail::sent(EmailVerificationCode::class)->last()->code;
        $this->assertNotSame($oldCode, $newCode);

        $this->post(route('email.verification.verify'), ['code' => $newCode])
            ->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_unverified_customer_login_sends_a_code_without_authenticating(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('email.verification.show'));

        $this->assertGuest();
        Mail::assertSent(EmailVerificationCode::class, fn (EmailVerificationCode $mail): bool => $mail->hasTo($user->email));
    }

    public function test_profile_email_change_is_applied_only_after_the_new_address_is_verified(): void
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'old@example.com']);

        $this->actingAs($user)
            ->post(route('profile.email.update'), ['email' => 'new@example.com'])
            ->assertRedirect(route('profile.show'));

        $this->assertSame('old@example.com', $user->fresh()->email);
        $this->get(route('profile.show'))
            ->assertOk()
            ->assertSee('data-email-verification-dialog', false)
            ->assertSee('new@example.com');
        Mail::assertSent(EmailVerificationCode::class, fn (EmailVerificationCode $mail): bool => $mail->hasTo('new@example.com'));

        $mail = Mail::sent(EmailVerificationCode::class)->first();
        $this->post(route('email.verification.verify'), ['code' => $mail->code])
            ->assertRedirect(route('profile.show'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'new@example.com',
        ]);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_customer_can_change_the_email_before_finishing_registration_verification(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create(['email' => 'old@example.com']);

        $this->actingAs($user)
            ->post(route('profile.email.update'), ['email' => 'new@example.com'])
            ->assertRedirect(route('profile.show'));

        $mail = Mail::sent(EmailVerificationCode::class)->first();
        $this->post(route('email.verification.verify'), ['code' => $mail->code])
            ->assertRedirect(route('profile.show'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'new@example.com',
        ]);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_profile_displays_an_email_change_dialog_before_an_email_change_is_started(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('data-email-change-open', false)
            ->assertSee('data-email-change-dialog', false)
            ->assertDontSee('data-email-verification-dialog', false);
    }

    public function test_email_verification_message_escapes_the_customer_name(): void
    {
        $mail = new EmailVerificationCode(
            '<script>alert(1)</script>',
            'nadia@example.com',
            1,
            now()->addMinutes(5),
            '482915',
        );

        $html = $mail->render();

        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('mailto:nadia@example.com', $html);
        $this->assertStringContainsString('>nadia@example.com</a>', $html);
    }

    public function test_unverified_customer_is_redirected_to_email_verification_before_checkout(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('checkout.show'))
            ->assertRedirect(route('email.verification.show'));

        $this->get(route('email.verification.show'))
            ->assertOk()
            ->assertSee('Verifikasi Alamat Email Kamu')
            ->assertSee('action="'.route('email.verification.resend').'"', false);
    }
}
