<?php

namespace App\Http\Controllers;

use App\Support\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, EmailVerificationService $verificationService): View
    {
        $user = $request->user();
        $orders = $user->orders()->with('items')->latest()->limit(5)->get();
        $pendingOrders = $user->orders()
            ->where('status', 'pending_payment')
            ->with('items')
            ->latest()
            ->limit(5)
            ->get();

        return view('profile.show', [
            'user' => $user,
            'orders' => $orders,
            'pendingOrders' => $pendingOrders,
            'orderCount' => $user->orders()->count(),
            'completedOrderCount' => $user->orders()->where('status', 'completed')->count(),
            'emailVerificationCode' => $verificationService->pendingFor($user),
            'openEmailVerificationDialog' => $request->session()->get('email_verification_code_sent', false),
            'pendingVerificationEmail' => $request->session()->get('email_verification_email'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'sugar_preference' => ['required', 'in:normal,less'],
        ]);

        $request->user()->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}
