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
                        <i class="fas fa-key mr-2"></i>
                        {{ __('Reset Password') }}
                    </h2>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-6">
                    @if (session('status'))
                        <div class="bg-green-50 border-l-4 border-green-500 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-500"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">
                                        {{ session('status') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Form Reset -->
                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                        @csrf

                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">
                                {{ __('Alamat Email') }}
                            </label>
                            <div>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                    autocomplete="email" autofocus
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm
                                   @error('email') border-red-500 @enderror"
                                    placeholder="Masukkan email anda">

                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Info Text -->
                        <div class="text-sm text-gray-600 bg-gray-50 p-4 rounded-lg">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            Link reset password akan dikirim ke email Anda. Pastikan untuk memeriksa folder spam jika email
                            tidak ditemukan di inbox.
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit"
                                class="w-full flex justify-center items-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                <i class="fas fa-paper-plane mr-2"></i>
                                {{ __('Kirim Link Reset Password') }}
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
