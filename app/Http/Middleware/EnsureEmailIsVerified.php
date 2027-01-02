<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && $user->email_verified_at === null) {
            $request->session()->put([
                'email_verification_user_id' => $user->getAuthIdentifier(),
                'email_verification_purpose' => 'registration',
                'email_verification_source' => 'login',
            ]);

            return redirect()->route('email.verification.show');
        }

        return $next($request);
    }
}
