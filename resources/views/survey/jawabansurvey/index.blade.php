@extends('layouts/backend')
@section('title', 'Daftar Survey Tersedia')

@section('content-header')
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-6 relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center">
                <div class="md:w-2/3">
                    <h1 class="text-2xl font-bold text-white mb-3 flex items-center">
                        <i class="fas fa-poll-h mr-2"></i>Survey Aktif
                    </h1>
                    <p class="text-indigo-100 text-lg">Silakan pilih dan isi survey yang tersedia untuk memberikan feedback
                        Anda</p>
                </div>
                <div class="md:w-1/3 mt-4 md:mt-0">
                    <div
                        class="bg-white/95 backdrop-blur rounded-xl p-6 transform transition-all hover:-translate-y-1 hover:shadow-lg">
                        <i class="fas fa-clipboard-check text-4xl text-indigo-600 mb-3"></i>
                        <h3 class="text-3xl font-bold text-indigo-600 mb-1">
                            {{ $surveys->where('status', 'aktif')->count() }}
                        </h3>
                        <p class="text-gray-600 font-medium">Survey Tersedia</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if ($surveys->isEmpty())
                <div class="col-span-full">
                    <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                        <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Semua Survey Sudah Diisi</h3>
                        <p class="text-gray-600 mb-6">Anda sudah mengisi semua survey yang tersedia saat ini.</p>
                        <a href="{{ route('jawaban.riwayat') }}"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-history mr-2"></i>Lihat Riwayat Survey
                        </a>
                    </div>
                </div>
            @else
                @foreach ($surveys as $survey)
                    <div class="transform transition-all duration-300 hover:-translate-y-2">
                        <div class="bg-white rounded-xl shadow-sm h-full border border-gray-100">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h5 class="text-lg font-semibold text-indigo-600">{{ $survey->judul }}</h5>
                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                                        Belum Diisi
                                    </span>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ asset('uploads/' . $survey->user->gambar) }}"
                                            class="w-8 h-8 rounded-full object-cover" alt="{{ $survey->user->name }}">
                                        <div>
                                            <span class="text-gray-700 font-medium">{{ $survey->user->name }}</span>
                                            <div class="text-gray-500 text-sm">
                                                <i class="fas fa-calendar-alt mr-2"></i>
                                                {{ $survey->created_at->format('d M Y') }}
                                            </div>
                                        </div>
                                    </div>

                                    <p class="text-gray-600">{{ Str::limit($survey->deskripsi, 100) }}</p>

                                    <div class="flex justify-between items-center pt-4">
                                        <div class="flex items-center text-gray-600">
                                            <i class="fas fa-question-circle text-indigo-500 mr-2"></i>
                                            <span class="font-semibold">{{ $survey->pertanyaan->count() }}</span>
                                            <span class="ml-1">Pertanyaan</span>
                                        </div>

                                        <a href="{{ route('jawaban.create', $survey->id_survey) }}"
                                            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                                            <i class="fas fa-pencil-alt mr-2"></i>Isi Survey
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Pagination -->
        @if ($surveys->hasPages())
            <div class="mt-6">
                {{ $surveys->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
