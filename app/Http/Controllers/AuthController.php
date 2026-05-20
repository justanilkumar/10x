<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyEmailOtp;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Generate 6-digit OTP
        $otp = sprintf("%06d", mt_rand(1, 999999));

        // Store registration data and OTP in session
        $request->session()->put('registration_data', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'otp' => $otp,
            'expires_at' => now()->addMinutes(5),
        ]);

        // Send OTP email (using Log for local dev, Mail::to for production)
        try {
            Mail::to($validated['email'])->send(new VerifyEmailOtp($otp));
        } catch (\Exception $e) {
            // Fallback for local testing without mail server configured
            Log::info("OTP for {$validated['email']} is: {$otp}");
        }

        return redirect()->route('register.verify');
    }

    public function showOtpVerification(Request $request)
    {
        if (!$request->session()->has('registration_data')) {
            return redirect()->route('register')->withErrors(['email' => 'Session expired. Please register again.']);
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $data = $request->session()->get('registration_data');

        if (!$data || now()->greaterThan($data['expires_at'])) {
            $request->session()->forget('registration_data');
            return redirect()->route('register')->withErrors(['email' => 'OTP expired. Please register again.']);
        }

        if ($request->otp !== $data['otp']) {
            return back()->withErrors(['otp' => 'Invalid OTP code.']);
        }

        // OTP is correct, create the user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'email_verified_at' => now(),
        ]);

        // Clear session data
        $request->session()->forget('registration_data');

        // Log the user in
        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        $userId = auth()->id();
        $progressStats = [];

        foreach (ProgressController::LANGUAGE_SECTIONS as $lang => $sections) {
            $completedCount = \App\Models\UserProgress::where('user_id', $userId)
                ->where('language', $lang)
                ->count();
            $totalCount = count($sections);
            $percentage = round(($completedCount / $totalCount) * 100);
            
            $progressStats[$lang] = [
                'completed' => $completedCount,
                'total' => $totalCount,
                'percentage' => $percentage,
                'is_certified' => ($completedCount === $totalCount)
            ];
        }

        return view('dashboard', compact('progressStats'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
