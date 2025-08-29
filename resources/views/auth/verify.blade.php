@extends('layouts.app')
@section('title', 'Verifikasi Email')
@section('content')

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <!-- Card Verifikasi -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-blue-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">
                        <i class="fas fa-envelope-open-text mr-2"></i>
                        {{ __('Verifikasi Email') }}
                    </h2>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-6">
                    @if (session('resent'))
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-500"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">
                                        {{ __('Link verifikasi baru telah dikirim ke alamat email Anda.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Pesan Informasi -->
                    <div class="text-gray-600 space-y-4">
                        <p class="text-sm leading-relaxed">
                            {{ __('Untuk melanjutkan ke sistem, Anda perlu memverifikasi email Anda terlebih dahulu. Silakan cek inbox email Anda untuk link verifikasi.') }}
                        </p>

                        <div class="flex items-center space-x-2 text-sm">
                            <span>{{ __('Belum menerima email?') }}</span>
                            <form class="inline" method="POST" action="{{ route('verification.resend') }}">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    {{ __('Kirim Ulang') }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Tips -->
                    <div class="bg-gray-50 rounded-lg p-4 mt-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-500 mt-1"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-gray-800">Tips:</h3>
                                <ul class="mt-2 text-sm text-gray-600 list-disc list-inside space-y-1">
                                    <li>Periksa folder spam jika email tidak ditemukan di inbox</li>
                                    <li>Pastikan alamat email yang Anda daftarkan sudah benar</li>
                                    <li>Tunggu beberapa menit sebelum meminta pengiriman ulang</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        {{ __('Kembali ke Beranda') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection
