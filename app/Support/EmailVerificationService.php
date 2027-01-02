<?php

namespace App\Support;

use App\Mail\EmailVerificationCode as EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailVerificationService
{
    public function issue(User $user, string $email, string $purpose): void
    {
        $previousCode = DB::table('email_verification_codes')
            ->where('user_id', $user->getKey())
            ->value('code_hash');

        do {
            $code = (string) random_int(100000, 999999);
        } while ($previousCode !== null && Hash::check($code, $previousCode));

        $now = now();
        $expiresAt = $now->copy()->addMinutes(5);

        DB::table('email_verification_codes')->updateOrInsert(
            ['user_id' => $user->getKey()],
            [
                'email' => $email,
                'purpose' => $purpose,
                'code_hash' => Hash::make($code),
                'expires_at' => $expiresAt,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        Mail::to($email)->send(new EmailVerificationCodeMail(
            $user->name,
            $email,
            (int) $user->getKey(),
            $expiresAt,
            $code,
        ));
    }

    public function pendingFor(User $user): ?object
    {
        return DB::table('email_verification_codes')
            ->where('user_id', $user->getKey())
            ->first();
    }

    public function verify(User $user, string $code): ?string
    {
        return DB::transaction(function () use ($user, $code): ?string {
            $verification = DB::table('email_verification_codes')
                ->where('user_id', $user->getKey())
                ->lockForUpdate()
                ->first();

            if ($verification === null) {
                return null;
            }

            if (now()->greaterThanOrEqualTo(Carbon::parse($verification->expires_at))) {
                DB::table('email_verification_codes')
                    ->where('user_id', $user->getKey())
                    ->delete();

                return null;
            }

            if (! Hash::check($code, $verification->code_hash)) {
                return null;
            }

            $emailIsAlreadyUsed = DB::table('users')
                ->where('email', $verification->email)
                ->where('id', '!=', $user->getKey())
                ->exists();

            if ($emailIsAlreadyUsed) {
                DB::table('email_verification_codes')
                    ->where('user_id', $user->getKey())
                    ->delete();

                return null;
            }

            $user->forceFill([
                'email' => $verification->email,
                'email_verified_at' => now(),
            ])->save();

            DB::table('email_verification_codes')
                ->where('user_id', $user->getKey())
                ->delete();

            return $verification->purpose;
        });
    }
}
