<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserTwoFactor;
use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Show 2FA verification page
     */
    public function show()
    {
        $userId = session('2fa_user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        return view('auth.2fa-verify');
    }

    /**
     * Verify 2FA code
     */
    public function verify(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|numeric|digits:6',
        ]);

        $userId = session('2fa_user_id');
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $user = User::find($userId);
        $twofa = UserTwoFactor::where('user_id_sfwr', $userId)->first();

        if (!$twofa || !$twofa->secret_base32_sfwr) {
            return back()->with('error', '2FA not configured.');
        }

        // Verify the TOTP code
        $isValid = $this->google2fa->verifyKey($twofa->secret_base32_sfwr, $validated['code']);

        if ($isValid) {
            Auth::login($user);
            session()->forget(['2fa_user_id', '2fa_attempts']);
            return redirect()->route('dashboard')->with('success', 'Login successful!');
        }

        $attempts = session('2fa_attempts', 0) + 1;
        session(['2fa_attempts' => $attempts]);

        if ($attempts >= 3) {
            session()->forget(['2fa_user_id', '2fa_attempts']);
            return redirect()->route('login')
                ->with('error', 'Invalid attempt. Please login again.')
                ->with('popup', 'Invalid attempt. Returning to login page.');
        }

        return back()->with('error', 'Incorrect Code try again.');
    }

    /**
     * Show 2FA setup page
     */
    public function setup()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $twofa = UserTwoFactor::where('user_id_sfwr', $user->id_user_sfwr)->first();

        if ($twofa && $twofa->enabled_sfwr) {
            return redirect()->route('dashboard')->with('info', '2FA is already enabled.');
        }

        // Generate new secret
        $secret = $this->google2fa->generateSecretKey();
        
        // Store temporarily in session
        session(['2fa_temp_secret' => $secret]);

        // Generate QR code
        $qrCode = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email_sfwr,
            $secret
        );

        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrCode);

        return view('auth.2fa-setup', [
            'qrCodeUrl' => $qrCodeUrl,
            'secret' => $secret,
            'user' => $user,
        ]);
    }

    /**
     * Enable 2FA
     */
    public function enable(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'code' => 'required|numeric|digits:6',
        ]);

        $user = Auth::user();
        $secret = session('2fa_temp_secret');

        if (!$secret) {
            return back()->with('error', 'Session expired. Please try again.');
        }

        // Verify the code with the temporary secret
        $isValid = $this->google2fa->verifyKey($secret, $validated['code']);

        if (!$isValid) {
            return back()->with('error', 'Invalid verification code. Please try again.');
        }

        // Find or create 2FA record
        $twofa = UserTwoFactor::where('user_id_sfwr', $user->id_user_sfwr)->first();
        
        if (!$twofa) {
            $twofa = new UserTwoFactor();
            $twofa->user_id_sfwr = $user->id_user_sfwr;
        }

        $twofa->secret_base32_sfwr = $secret;
        $twofa->enabled_sfwr = true;
        $twofa->save();

        session()->forget('2fa_temp_secret');

        return redirect()->route('dashboard')->with('success', '2FA has been successfully enabled!');
    }

    /**
     * Disable 2FA
     */
    public function disable(Request $request)
    {
        if (!Auth::check()) {
            session()->forget(['2fa_user_id', '2fa_attempts', '2fa_temp_secret']);
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'password' => 'required|string',
            'code' => 'required|numeric|digits:6',
        ]);

        $user = Auth::user();
        $twofa = UserTwoFactor::where('user_id_sfwr', $user->id_user_sfwr)->first();

        if (!$twofa || !$twofa->enabled_sfwr) {
            return back()->with('error', '2FA is not enabled.');
        }

        // Verify password
        if (!\Illuminate\Support\Facades\Hash::check($validated['password'], $user->password_sfwr)) {
            return back()->with('error', 'Invalid password.');
        }

        // Verify the code
        $isValid = $this->google2fa->verifyKey($twofa->secret_base32_sfwr, $validated['code']);

        if (!$isValid) {
            return back()->with('error', 'Invalid verification code.');
        }

        // Disable 2FA
        $twofa->enabled_sfwr = false;
        $twofa->secret_base32_sfwr = null;
        $twofa->save();

        return redirect()->route('profile')->with('success', '2FA has been disabled.');
    }
}
