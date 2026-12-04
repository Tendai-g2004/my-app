<?php

namespace App\Http\Controllers;

use App\Models\PasswordResetCode;
use App\Models\User;
use App\Mail\PasswordResetCodeMail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->must_change_password) {
                return redirect()->route('password.change');
            }
            if (!$user->hasAcceptedCurrentTerms()) {
                return redirect()->route('terms.accept.show');
            }
            return redirect()->route('dashboard');
        }

        // Ensure default administrative user exists when database has no users
        $this->ensureDefaultAdminExists();

        return view('auth.login');
    }

    /**
     * Process login attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Disable permanent remember-me authentication by default to strictly enforce 15-minute inactivity session expiration
        if (Auth::attempt($credentials, false)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Check database first-login password reset flag
            if ($user->must_change_password) {
                return redirect()->route('password.change')
                    ->with('warning', 'Security Requirement: On first login, you must configure a new secure password before accessing the system.');
            }

            // Check database Terms & Conditions acceptance for current version
            if (!$user->hasAcceptedCurrentTerms()) {
                $isUpdate = !is_null($user->terms_accepted_at);
                $message = $isUpdate
                    ? 'The SmartGate Terms and Conditions have been updated (Version ' . config('terms.version', '1.0') . '). Please review and accept them to continue.'
                    : 'Please review and accept the SmartGate Terms and Conditions before accessing the dashboard.';

                return redirect()->route('terms.accept.show')
                    ->with('info', $message);
            }

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Welcome back, ' . $user->name . '. SmartGate Control active.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Invalid credentials. Please verify your administrative email and password.']);
    }

    /**
     * Display the Set New Password interface for first-login password changes.
     */
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    /**
     * Update the administrator's password and permanently record first-login completion.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Please enter a new password.',
            'password.min' => 'The new password must be at least 8 characters in length.',
            'password.confirmed' => 'The password confirmation does not match the new password.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->must_change_password = false;
        $user->password_changed_at = now();
        $user->save();

        if (!$user->hasAcceptedCurrentTerms()) {
            return redirect()->route('terms.accept.show')
                ->with('success', 'Your password has been updated. Please review and accept the Terms and Conditions to continue.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Your password has been successfully updated. Welcome to the SmartGate Control Centre.');
    }

    /**
     * Log user out.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'You have been successfully logged out of SmartGate. Your session has ended.')
            ->withCookie(\Illuminate\Support\Facades\Cookie::forget('remember_web'));
    }

    /**
     * Show forgot password form.
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send email verification code for password recovery.
     */
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No administrative account found with this email address.'])->withInput();
        }

        // Generate 6-digit verification code
        $code = strval(random_int(100000, 999999));
        $expiresAt = Carbon::now()->addMinutes(15);

        // Remove previous unused codes for this email
        PasswordResetCode::where('email', $email)->delete();

        // Save new code
        PasswordResetCode::create([
            'email' => $email,
            'code' => $code,
            'expires_at' => $expiresAt,
        ]);

        // Attempt to send email
        try {
            Mail::to($email)->send(new PasswordResetCodeMail($code, $email));
        } catch (\Throwable $e) {
            Log::warning("Could not dispatch password reset email: " . $e->getMessage());
        }

        Log::info("SmartGate Password Reset Code for {$email}: {$code}");

        // In local/test environment, flash code to session so operator can easily test without SMTP
        $devNotice = app()->environment('local') ? " (Dev code: {$code})" : "";

        return redirect()->route('password.reset.form', ['email' => $email])
            ->with('success', "A 6-digit verification code has been dispatched to {$email}.{$devNotice}");
    }

    /**
     * Show reset password form.
     */
    public function showResetPassword(Request $request)
    {
        $email = $request->query('email', '');
        return view('auth.reset-password', compact('email'));
    }

    /**
     * Process password reset with verification code.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $email = strtolower(trim($request->email));
        $code = trim($request->code);

        $resetRecord = PasswordResetCode::where('email', $email)
            ->where('code', $code)
            ->first();

        if (!$resetRecord || !$resetRecord->isValid()) {
            return back()->withInput()->withErrors([
                'code' => 'Invalid or expired verification code. Please request a new code.',
            ]);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'User account not found.']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);

        // Clean up reset code
        PasswordResetCode::where('email', $email)->delete();

        return redirect()->route('login')
            ->with('success', 'Your password has been successfully reset. Please log in with your new credentials.');
    }

    /**
     * Ensure a default administrator user exists ONLY when no users are present.
     * Never reactivates must_change_password for an existing user who already changed their password.
     */
    protected function ensureDefaultAdminExists(): void
    {
        try {
            if (User::count() === 0) {
                User::create([
                    'name' => 'Tendai Admin',
                    'email' => 'admin@smartgate.test',
                    'password' => Hash::make('password123'),
                    'must_change_password' => true,
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning("Could not auto-seed admin user: " . $e->getMessage());
        }
    }
}
