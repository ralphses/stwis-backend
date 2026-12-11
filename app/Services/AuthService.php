<?php

namespace App\Services;

use App\Models\User;
use App\Utils\Utils;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SensitiveParameter;

class AuthService
{
    protected string $table;
    protected string $hashKey;

    public function __construct() {
        $this->table = config('auth.passwords.users.table');
        $this->hashKey = config('app.key');
    }

    public function create(User $user, string $identifier): string
    {
        $isEmail = $this->resolveChannel($user);

        list($tokenRaw, $token) = $this->generateToken($isEmail);

        $identifier = $this->checkIfIdentifierIsPhone($isEmail, $user, $identifier);

        $this->deleteExisting($identifier);

        $this->storeNewToken($identifier, $token, $isEmail);

        return $tokenRaw;
    }

    public function exists(string $identifier, #[SensitiveParameter] $token): bool
    {
        $record = DB::table($this->table)->where('email', $identifier)->first();

        if (!$record || (bool) $record->is_otp) {
            return false;
        }

        $hashToVerify = $this->getHmac($token);

        return hash_equals($record->token, $hashToVerify) &&
            \Illuminate\Support\Carbon::parse($record->created_at)->greaterThanOrEqualTo(now()->subMinutes((int) config('auth.passwords.users.expire', 60)));
    }

    public function resetPassword(User $user, string $identifier, #[SensitiveParameter] $token, string $password): bool
    {
        return DB::transaction(function () use ($user, $identifier, $token, $password): bool {
            $record = DB::table($this->table)
                ->where('email', $identifier)
                ->where('is_otp', false)
                ->lockForUpdate()
                ->first();

            if (!$record) {
                return false;
            }

            $hashToVerify = $this->getHmac($token);
            $isValid = hash_equals($record->token, $hashToVerify) &&
                \Illuminate\Support\Carbon::parse($record->created_at)->greaterThanOrEqualTo(now()->subMinutes((int) config('auth.passwords.users.expire', 60)));

            if (!$isValid) {
                return false;
            }

            $user->update([
                'password' => $password,
                'password_login_enabled' => true,
            ]);

            return DB::table($this->table)->where('email', $identifier)->delete() === 1;
        });
    }

    protected function deleteExisting(string $identifier): void
    {
        DB::table($this->table)->where('email', $identifier)->delete();
    }


    private function getHmac(string $token): string
    {
        return hash_hmac('sha256', $token, $this->hashKey);
    }


    private function generateNewOtp(): string
    {
        return (string) random_int(100000, 999999);
    }

    /**
     * @param string $identifier
     * @param string $token
     * @param bool $isEmail
     * @return void
     */
    private function storeNewToken(string $identifier, string $token, bool $isEmail): void
    {
        DB::table($this->table)->insert([
            'email' => $identifier,
            'token' => $token,
            'created_at' => now(),
            'is_otp' => !$isEmail,
        ]);
    }

    /**
     * @param bool $isEmail
     * @param User $user
     * @param mixed $identifier
     * @return mixed
     */
    private function checkIfIdentifierIsPhone(bool $isEmail, User $user, mixed $identifier): mixed
    {
        if (!$isEmail && $user->phone) {
            $identifier = $user->phone;
        }
        return $identifier;
    }

    /**
     * @param User $user
     * @return bool
     */
    private function resolveChannel(User $user): bool
    {
        $channel = $user->preferred_notification_channel ?? Utils::NOTIFICATION_CHANNEL_EMAIL;
        return $channel === Utils::NOTIFICATION_CHANNEL_EMAIL;
    }

    /**
     * @param bool $isEmail
     * @return array
     */
    private function generateToken(bool $isEmail): array
    {
        $tokenRaw = $isEmail ? Str::random(64) : $this->generateNewOtp();
        $token = $this->getHmac($tokenRaw);
        return array($tokenRaw, $token);
    }
}
