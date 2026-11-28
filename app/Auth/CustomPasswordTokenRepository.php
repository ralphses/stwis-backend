<?php

namespace App\Auth;

use Illuminate\Auth\Passwords\TokenRepositoryInterface;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Contracts\Hashing\Hasher as HasherContract;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use SensitiveParameter;

class CustomPasswordTokenRepository implements TokenRepositoryInterface
{
    protected ConnectionInterface $connection;
    protected HasherContract $hasher;
    protected string $table;
    protected string $hashKey;
    protected int $expires;
    protected int $throttle;

    public function __construct(
        ConnectionInterface $connection,
        HasherContract $hasher,
        string $table,
        string $hashKey,
        int $expires = 60,
        int $throttle = 60
    ) {
        $this->connection = $connection;
        $this->hasher = $hasher;
        $this->table = $table;
        $this->hashKey = $hashKey;
        $this->expires = $expires * 60;
        $this->throttle = $throttle;
    }

    public function create(CanResetPasswordContract $user): string
    {
        $identifier = $this->getUserIdentifier($user);
        $contactMethod = $this->getContactMethod($user);

        Log::info("identifier :" . $identifier);
        Log::info("method :" . $contactMethod);

        $tokenRaw = $this->contactMethodIsEmail($contactMethod) ? Str::random(64) : $this->generateOtp();
        $token =$this->getHmac($tokenRaw);

        Log::info("token :" . $token);
        Log::info("raw token :" . $tokenRaw);

        // if email return random string else return otp

        $this->deleteExisting($identifier);

        DB::table($this->table)->insert([
            'email' => $identifier,
            'token' => $token,
            'created_at' => now(),
            'is_otp' => !$this->contactMethodIsEmail($contactMethod),
        ]);

        return $tokenRaw;
    }

    public function exists(CanResetPasswordContract $user, #[SensitiveParameter] $token): bool
    {
        $identifier = $this->getUserIdentifier($user);
        $record = DB::table($this->table)->where('email', $identifier)->first();

        return $record && hash_equals($record->token, $token);
    }

    public function recentlyCreatedToken(CanResetPasswordContract $user): bool
    {
        $record = (array)$this->getTable()->where('email', $user->getEmailForPasswordReset())->first();
        return $record && $this->tokenRecentlyCreated($record['created_at']);
    }

    public function delete(CanResetPasswordContract $user): void
    {
        $identifier = $this->getUserIdentifier($user);
        DB::table($this->table)->where('email', $identifier)->delete();
    }

    public function deleteExpired(): void
    {
        $expiration = Carbon::now()->subSeconds($this->expires);
        DB::table($this->table)->where('created_at', '<', $expiration)->delete();
    }

    protected function deleteExisting(string $identifier): void
    {
        DB::table($this->table)->where('email', $identifier)->delete();
    }

    protected function getContactMethod(mixed $user): string
    {
        return filter_var($user->getEmailForPasswordReset(), FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
    }

    protected function getUserIdentifier(CanResetPasswordContract $user): string
    {
        return $this->contactMethodIsEmail($this->getContactMethod($user))
            ? $user->getEmailForPasswordReset()
            : $user->phone;
    }

    public function contactMethodIsEmail(string $contactMethod): bool
    {
        return $contactMethod === 'email';
    }

    public function getHmac(string $token): string
    {
        return hash_hmac('sha256', $token, $this->hashKey);
    }

    protected function getPayload($email, $token)
    {
        return ['email' => $email, 'token' => $this->hasher->make($token), 'created_at' => new Carbon];
    }

    private function generateOtp(): string
    {
        return (string) random_int(100000, 999999);
    }

    private function getTable(): Builder
    {
        return $this->connection->table($this->table);
    }

    private function tokenRecentlyCreated(mixed $createdAt): bool
    {
        return Carbon::parse($createdAt)->addSeconds($this->throttle)->isFuture();
    }
}
