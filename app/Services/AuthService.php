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

        $hashToVerify = $this->getHmac($token);

        return $record && hash_equals($record->token, $hashToVerify);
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
