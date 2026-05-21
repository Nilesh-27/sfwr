@extends('layouts.app')

@section('title', 'User Profile')

@section('content')
<div class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold mb-8 text-gray-800">My Profile</h1>

            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Account Information</h2>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="mb-2">
                        <strong class="text-gray-700">Username:</strong>
                        <span class="text-gray-600">{{ Auth::user()->username_sfwr }}</span>
                    </p>
                    <p>
                        <strong class="text-gray-700">Email:</strong>
                        <span class="text-gray-600">{{ Auth::user()->email_sfwr }}</span>
                    </p>
                </div>
            </div>

            <div class="border-t pt-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Two-Factor Authentication</h2>
                
                @if(Auth::user()->isTwoFactorEnabled())
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                        <p class="text-green-800 font-medium">✓ 2FA is currently <strong>ENABLED</strong></p>
                    </div>

                    <form action="{{ route('2fa.disable') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="password" class="block text-gray-700 font-medium mb-2">
                                Password
                            </label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required
                            />
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-gray-700 font-medium mb-2">
                                6-Digit Code from Authenticator
                            </label>
                            <input 
                                type="text" 
                                id="code" 
                                name="code" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-center text-xl tracking-widest"
                                placeholder="000000"
                                maxlength="6"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                required
                            />
                            @error('code')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button 
                            type="submit" 
                            class="w-full bg-red-600 text-white font-medium py-2 rounded-lg hover:bg-red-700 transition"
                        >
                            Disable 2FA
                        </button>
                    </form>
                @else
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6">
                        <p class="text-yellow-800 font-medium">2FA is currently <strong>DISABLED</strong></p>
                    </div>

                    <p class="text-gray-600 mb-6">
                        Enhance your account security by enabling Two-Factor Authentication. You'll need to provide a code from your authenticator app when logging in.
                    </p>

                    <a href="{{ route('2fa.setup') }}" class="inline-block bg-blue-600 text-white font-medium px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        Enable 2FA
                    </a>
                @endif
            </div>

            <div class="mt-8 pt-8 border-t">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
