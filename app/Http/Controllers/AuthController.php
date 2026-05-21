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
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if user exists in database
        $user = User::where('email_sfwr', $request->email)->first();

        if (!$user) {
            return back()
                ->with('error', 'No account found with this email address.')
                ->withInput();
        }

        // Attempt authentication
        $credentials = [
            'email_sfwr' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if 2FA is enabled
            $twofa = UserTwoFactor::where('user_id', $user->id_user_sfwr)
                        ->where('enabled', 1)
                        ->first();

            if ($twofa) {
                // Store user ID in session for 2FA verification
                session(['2fa_user_id' => $user->id_user_sfwr]);
                Auth::logout();
                
                return redirect()->route('2fa.verify')
                    ->with('info', 'Please enter your 2FA code to complete login.');
            }

            // Login successful without 2FA
            return redirect()->route('dashboard')
                ->with('success', 'Login successful!');
        }

        // Invalid password
        return back()
            ->with('error', 'Invalid email or password.')
            ->withInput();
    }

    /**
     * Handle user logout
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}