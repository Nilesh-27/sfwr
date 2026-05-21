@extends('layouts.app')

@section('title', '2FA Verification')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Two-Factor Authentication</h1>
        
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-300">
                @foreach($errors->all() as $error)
                    <p><i class="fas fa-exclamation-circle"></i> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-300">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-4 p-4 bg-blue-100 text-blue-700 rounded-lg border border-blue-300">
                <i class="fas fa-info-circle"></i> {{ session('info') }}
            </div>
        @endif

        <p class="text-gray-600 mb-6">
            Enter the 6-digit code from your Google Authenticator app:
        </p>

        <form action="{{ route('2fa.verify.submit') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="code" class="block text-gray-700 font-medium mb-2">
                    Verification Code
                </label>
                <input 
                    type="text" 
                    id="code" 
                    name="code" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-center text-2xl tracking-widest"
                    placeholder="000000"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    required
                    autofocus
                />
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white font-medium py-2 rounded-lg hover:bg-blue-700 transition"
            >
                Verify
            </button>
        </form>

        <p class="text-center text-gray-600 text-sm mt-6">
            Lost access to your authenticator? 
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Back to Login</a>
        </p>
    </div>
</div>
@endsection
