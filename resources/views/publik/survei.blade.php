@extends('layouts.publik')
@section('title', "SURVEI - {$setup->nama}")

@section('content')
    <!-- Hero Section -->
    <section class="relative pt-40 pb-32 bg-cover bg-center bg-fixed"
        style="background-image: url('{{ asset('wp-upload/okdeh.png') }}')">
        <div class="absolute inset-0 bg-gradient-to-br from-black/20 to-black/10"></div>
        <div class="container relative mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex flex-col items-center text-white">
                <div class="w-24 h-1 bg-orange-500 mb-8 animate-pulse"></div>
                <h1 class="text-4xl md:text-5xl font-bold text-center animate-fade-in">Survey Alumni</h1>
                <p class="mt-4 text-lg text-gray-300 text-center max-w-2xl">
                    Pilih dan isi survey di bawah ini untuk memberikan kontribusi Anda
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="bg-gray-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            @guest
                <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg mb-8">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-blue-700">Silakan login terlebih dahulu untuk dapat mengisi survey</p>
                            <a href="{{ route('login') }}"
                                class="mt-3 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-300">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @endguest

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($surveys as $survey)
                    <div
                        class="bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <div class="flex flex-col min-h-[280px] max-h-[280px] p-4">
                            <div class="flex justify-between items-start gap-2 h-[60px]">
                                <h3 class="text-lg font-bold text-gray-800 line-clamp-2">{{ $survey->judul }}</h3>
                                @auth
                                    @if ($survey->jawaban->where('kode_user', auth()->id())->count() > 0)
                                        <span
                                            class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium flex items-center flex-shrink-0">
                                            <i class="fas fa-check mr-1"></i>
                                            Sudah Diisi
                                        </span>
                                    @endif
                                @endauth
                            </div>

                            <div class="h-[80px] mt-2">
                                <p class="text-sm text-gray-600 line-clamp-3">
                                    {{ Str::limit($survey->deskripsi, 100) }}
                                </p>
                            </div>

                            <div class="mt-auto pt-2">
                                <div
                                    class="flex justify-between items-center text-xs text-gray-500 mb-3 border-t border-gray-100 pt-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-file-alt mr-1"></i>
                                        {{ $survey->pertanyaan_count ?? 0 }} Pertanyaan
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ $survey->created_at->format('d M Y') }}
                                    </span>
                                </div>

                                @auth
                                    @if ($survey->jawaban->where('kode_user', auth()->id())->count() > 0)
                                        <button disabled
                                            class="w-full px-4 py-2 bg-gray-100 text-gray-500 rounded-lg font-medium cursor-not-allowed text-sm">
                                            <i class="fas fa-check mr-1"></i>
                                            Tidak Dapat Diisi Kembali
                                        </button>
                                    @else
                                        <a href="{{ route('jawaban.create', $survey->id_survey) }}"
                                            class="block w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium text-center transition-colors duration-300 text-sm">
                                            <i class="fas fa-pencil-alt mr-1"></i>
                                            Isi Survey
                                        </a>
                                    @endif
                                @else
                                    <button onclick="showLoginAlert()"
                                        class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-300 text-sm">
                                        <i class="fas fa-pencil-alt mr-1"></i>
                                        Isi Survey
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="text-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                            <i class="fas fa-clipboard-list text-6xl text-gray-400 mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Survey</h3>
                            <p class="text-gray-500">Saat ini belum ada survey yang tersedia</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script>
            $(document).ready(function() {
                // Animasi fade in untuk survey cards
                $('.survey-card').each(function(i) {
                    $(this).css('opacity', '0').css('transform', 'translateY(20px)');
                    $(this).delay(100 * i).animate({
                        'opacity': 1,
                        'transform': 'translateY(0)'
                    }, 500);
                });

                // Konfigurasi toastr
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "timeOut": "3000"
                };
            });

            function showLoginAlert() {
                toastr.warning('Silakan login terlebih dahulu untuk mengisi survey', 'Login Diperlukan');
                setTimeout(function() {
                    window.location.href = "{{ route('login') }}";
                }, 3000);
            }
        </script>
    @endpush

    @push('styles')
        <style>
            @keyframes fade-in {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in {
                animation: fade-in 0.6s ease-out;
            }

            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                max-height: 2.5em;
            }

            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
                max-height: 4.5em;
            }
        </style>
    @endpush

@endsection
