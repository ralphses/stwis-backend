<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Mail\PasswordResetConfirm;
use App\Utils\Utils;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Mail::fake();

        $user = User::factory()->create(['preferred_notification_channel' => Utils::NOTIFICATION_CHANNEL_EMAIL]);

        $this->post('/forgot-password', ['email' => $user->email]);

        Mail::assertSent(PasswordResetConfirm::class, fn ($mail) => $mail->user->is($user));
    }

    public function test_api_password_reset_request_can_be_initiated(): void
    {
        Mail::fake();

        $user = User::factory()->create(['preferred_notification_channel' => Utils::NOTIFICATION_CHANNEL_EMAIL]);

        $response = $this->postJson('/api/auth/forgot-password', ['email' => $user->email]);

        $response->assertOk()->assertJson(['success' => true]);
        Mail::assertSent(PasswordResetConfirm::class, fn ($mail) => $mail->user->is($user));
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Mail::fake();

        $user = User::factory()->create(['preferred_notification_channel' => Utils::NOTIFICATION_CHANNEL_EMAIL]);

        $this->post('/forgot-password', ['email' => $user->email]);

        Mail::assertSent(PasswordResetConfirm::class, function ($mail) use ($user) {
            $parts = parse_url($mail->confirmationUrl);
            parse_str($parts['query'] ?? '', $query);

            $expectedHost = parse_url(env('FRONTEND_URL', 'http://localhost:3000'), PHP_URL_HOST);
            $this->assertSame($expectedHost, $parts['host'] ?? null);
            $this->assertSame('/reset-password', $parts['path'] ?? null);
            $this->assertNotEmpty($query['token'] ?? null);
            $this->assertSame($user->email, $query['email'] ?? null);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Mail::fake();

        $user = User::factory()->create(['preferred_notification_channel' => Utils::NOTIFICATION_CHANNEL_EMAIL]);

        $this->post('/forgot-password', ['email' => $user->email]);

        Mail::assertSent(PasswordResetConfirm::class, function ($mail) use ($user) {
            $parts = parse_url($mail->confirmationUrl);
            parse_str($parts['query'] ?? '', $query);
            $response = $this->postJson('/api/auth/reset-password', [
                'token' => $query['token'],
                'email' => $query['email'] ?? $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertOk()
                ->assertJson(['success' => true]);

            $this->postJson('/api/auth/reset-password', [
                'token' => $query['token'],
                'email' => $query['email'] ?? $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ])->assertStatus(422);

            return true;
        });
    }
}
