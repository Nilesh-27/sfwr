<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Show registration form
     */
    public function showForm()
    {
        return view('user.register');
    }

    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:Users_sfwr,email_sfwr',
            'password' => 'required|string|min:8|max:120|confirmed',
        ], [
            'email.unique' => 'This email is already registered.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not exceed 120 characters.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create new user
            $user = new User();
            $user->username_sfwr = $request->name;
            $user->email_sfwr = $request->email;
            $user->password_sfwr = Hash::make($request->password);
            $user->save();

            return redirect()->route('login')
                ->with('success', 'Registration successful! Please login with your credentials.');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput();
        }
    }
}
