<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function passwordAgePreview(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::with(['role', 'branch'])
            ->where('email', $validated['email'])
            ->first();

        if (!$user) {
            return response()->json([
                'found' => false,
                'status' => 'not_found',
                'message' => 'No user account was found for that email address.',
            ]);
        }

        if ($user->isPasswordExpiryExempt()) {
            return response()->json([
                'found' => true,
                'status' => 'exempt',
                'message' => 'Super Admin password age countdown does not apply to this account.',
                'role' => optional($user->role)->name,
                'branch' => optional($user->branch)->branch_name ?? 'Central Office',
            ]);
        }

        $daysRemaining = $user->passwordDaysRemaining();
        $passwordAgeDays = $user->passwordAgeDays();
        $expired = $user->hasPasswordExpired();

        return response()->json([
            'found' => true,
            'status' => $expired ? 'expired' : (($daysRemaining !== null && $daysRemaining <= 10) ? 'warning' : 'active'),
            'message' => $expired
                ? 'This password has expired and must be changed after login.'
                : '',
            'role' => optional($user->role)->name,
            'branch' => optional($user->branch)->branch_name ?? 'Central Office',
            'password_age_days' => $passwordAgeDays,
            'days_remaining' => $daysRemaining,
            'expires_in_label' => $daysRemaining === 1 ? '1 day left' : $daysRemaining . ' days left',
        ]);
    }

    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $user->update(['last_login' => now()]);

            if ($user->hasPasswordExpired()) {
                return redirect()
                    ->route('password.manager')
                    ->with('warning', 'Your password has expired. Please change it before continuing.');
            }

            $redirect = redirect()->intended(route('dashboard'));
            $daysRemaining = $user->passwordDaysRemaining();

            if ($daysRemaining !== null && $daysRemaining <= 10) {
                $dayLabel = $daysRemaining === 1 ? '1 day' : $daysRemaining . ' days';

                return $redirect
                    ->with('warning', 'Password expiry warning: you have ' . $dayLabel . ' left before your password must be changed.')
                    ->with('password_expiry_popup', [
                        'title' => 'Password Expiry Warning',
                        'message' => 'Your password will expire in ' . $dayLabel . '. Please change it soon to avoid interruption.',
                        'days_remaining' => $daysRemaining,
                        'button_label' => 'Open Password Manager',
                    ]);
            }

            return $redirect;
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function editPassword()
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
            'password_changed_at' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Password changed successfully. Your 60-day countdown has been restarted.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

