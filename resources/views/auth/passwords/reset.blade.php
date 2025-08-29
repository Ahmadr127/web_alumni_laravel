@extends('layouts.app')
@section('title', 'Reset Password - Panel Admin')
@section('content')

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Card Reset Password -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-blue-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white text-center">
                        <i class="fas fa-lock mr-2"></i>
                        {{ __('Reset Password') }}
                    </h2>
                </div>

                <!-- Form Section -->
                <div class="p-6 space-y-6">
                    <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <!-- Email Field -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">
                                {{ __('Alamat Email') }}
                            </label>
                            <div>
                                <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}"
                                    required autocomplete="email" autofocus
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm
                                   @error('email') border-red-500 @enderror"
                                    placeholder="nama@email.com">

                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                {{ __('Password Baru') }}
                            </label>
                            <div>
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm
                                   @error('password') border-red-500 @enderror"
                                    placeholder="Masukkan password baru">

                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="space-y-2">
                            <label for="password-confirm" class="block text-sm font-medium text-gray-700">
                                {{ __('Konfirmasi Password') }}
                            </label>
                            <div>
                                <input id="password-confirm" type="password" name="password_confirmation" required
                                    autocomplete="new-password"
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    placeholder="Konfirmasi password baru">
                            </div>
                        </div>

                        <!-- Password Requirements -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                Password harus memenuhi kriteria berikut:
                            </p>
                            <ul class="mt-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                <li>Minimal 8 karakter</li>
                                <li>Mengandung huruf besar dan kecil</li>
                                <li>Mengandung angka</li>
                                <li>Mengandung karakter spesial</li>
                            </ul>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit"
                                class="w-full flex justify-center items-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                <i class="fas fa-key mr-2"></i>
                                {{ __('Reset Password') }}
                            </button>
                        </div>
                    </form>

                    <!-- Back Link -->
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}"
                            class="text-sm text-gray-600 hover:text-gray-900 transition-colors duration-200">
                            <i class="fas fa-arrow-left mr-1"></i>
                            {{ __('Kembali ke halaman login') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
