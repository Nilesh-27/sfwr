<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\UserTwoFactor;

class AuthController extends Controller
{
    /**
     * Handle user login with database verification
     */
    public function login(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if user exists in database
        $user = User::where('username_sfwr', $request->username)->first();

        if (!$user) {
            return back()
                ->with('error', 'No account found with this username.')
                ->withInput();
        }

        // Attempt authentication
        $credentials = [
            'username_sfwr' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if 2FA is enabled
            $twofa = UserTwoFactor::where('user_id_sfwr', $user->id_user_sfwr)
                        ->where('enabled_sfwr', 1)
                        ->first();

            if ($twofa) {
                // Store user ID in session for 2FA verification
                session(['2fa_user_id' => $user->id_user_sfwr]);
                Auth::logout();
                
                return redirect()->route('2fa.verify')
                    ->with('info', 'Please enter your 2FA code to complete login.');
            }

            // Require first-time 2FA setup after successful login
            return redirect()->route('2fa.setup')
                ->with('info', 'Please set up Two-Factor Authentication to secure your account.');
        }

        // Invalid password
        return back()
            ->with('error', 'Invalid username or password.')
            ->withInput();
    }

    /**
     * Handle user logout
     */
    public function logout()
    {
        session()->forget(['2fa_user_id', '2fa_attempts', '2fa_temp_secret']);
        Auth::logout();
        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}