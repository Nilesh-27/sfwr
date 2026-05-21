@extends('layouts.app')

@section('title', 'Setup Two-Factor Authentication')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center py-12">
    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Setup Two-Factor Authentication</h1>
        
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="mb-6">
            <p class="text-gray-600 mb-4">
                Follow these steps to enable 2FA:
            </p>
            <ol class="list-decimal list-inside text-gray-600 text-sm space-y-2 mb-6">
                <li>Download and install Google Authenticator on your phone</li>
                <li>Scan the QR code below with the authenticator app</li>
                <li>Enter the 6-digit code shown in the app</li>
            </ol>
        </div>

        <div class="border-2 border-gray-300 p-4 rounded-lg mb-6 flex justify-center bg-white">
            <img src="{{ $qrCodeUrl }}" alt="Scan QR Code" class="mx-auto" />
        </div>

        <div class="mb-6">
            <p class="text-gray-600 text-sm mb-2">
                <strong>Or enter this code manually:</strong>
            </p>
            <div class="bg-gray-100 p-4 rounded-lg font-mono text-center break-all text-sm">
                {{ $secret }}
            </div>
        </div>

        <p class="text-gray-700 font-medium mb-4">
            Enter the 6-digit code from your authenticator:
        </p>

        <form action="{{ route('2fa.enable') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <input 
                    type="text" 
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
                class="w-full bg-green-600 text-white font-medium py-2 rounded-lg hover:bg-green-700 transition mb-3"
            >
                Enable 2FA
            </button>

            <button type="button" onclick="window.history.back();" class="w-full block text-center bg-gray-300 text-gray-800 font-medium py-2 rounded-lg hover:bg-gray-400 transition">
                Cancel
            </button>
        </form>

        <p class="text-gray-600 text-xs text-center mt-6">
            Make sure to save your backup codes in a safe place after enabling 2FA.
        </p>
    </div>
</div>
@endsection
