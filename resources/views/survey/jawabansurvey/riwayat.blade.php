@extends('layouts/backend')
@section('title', 'Riwayat Pengisian Survey')

@section('content-header')
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-6 relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center">
                <div class="md:w-2/3">
                    <h1 class="text-2xl font-bold text-white mb-3 flex items-center">
                        <i class="fas fa-history mr-2"></i>Riwayat Pengisian Survey
                    </h1>
                    <p class="text-indigo-100 text-lg">Berikut adalah daftar survey yang telah Anda isi</p>
                </div>
                <div class="md:w-1/3 mt-4 md:mt-0">
                    <div
                        class="bg-white/95 backdrop-blur rounded-xl p-6 transform transition-all hover:-translate-y-1 hover:shadow-lg border-l-4 border-indigo-600">
                        <i class="fas fa-chart-bar text-4xl text-indigo-600 mb-3"></i>
                        <h3 class="text-3xl font-bold text-indigo-600 mb-1">{{ $riwayat->count() }}</h3>
                        <p class="text-gray-600 font-medium">Total Survey Diisi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Section -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex justify-end">
                <div class="w-full md:w-1/3">
                    <div class="relative">
                        <input type="text" id="searchSurvey"
                            class="w-full pl-10 pr-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Cari survey...">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        @if ($riwayat->isEmpty())
            <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                <i class="fas fa-clipboard text-5xl text-gray-400 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Riwayat</h3>
                <p class="text-gray-600 mb-6">Anda belum mengisi survey apapun.</p>
                <a href="{{ route('survey.isi') }}"
                    class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Isi Survey Sekarang
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($riwayat as $survey_id => $jawaban)
                    <div
                        class="bg-white rounded-xl shadow-sm overflow-hidden transform transition-all hover:-translate-y-1 hover:shadow-md">
                        <div class="p-6">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-poll text-indigo-600 text-xl"></i>
                                    <h5 class="text-lg font-semibold text-gray-800">
                                        {{ $jawaban->first()->survey->judul }}
                                    </h5>
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full flex items-center">
                                        <i class="fas fa-check-circle mr-1"></i>Selesai
                                    </span>
                                </div>
                                <div class="flex items-center mt-4 md:mt-0">
                                    <span
                                        class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg text-sm font-medium mr-4">
                                        <i class="fas fa-clock mr-2"></i>
                                        {{ $jawaban->first()->created_at->format('d M Y, H:i') }}
                                    </span>
                                    <button class="toggle-answers p-2 hover:bg-gray-100 rounded-lg transition-colors"
                                        data-survey="{{ $survey_id }}">
                                        <i class="fas fa-chevron-down text-gray-600"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="hidden mt-6 pl-8 border-l-2 border-indigo-200" id="answers-{{ $survey_id }}">
                                @foreach ($jawaban as $item)
                                    <div class="mb-6 relative">
                                        <div
                                            class="absolute -left-10 top-0 w-4 h-4 bg-indigo-600 rounded-full border-2 border-white">
                                        </div>
                                        <h6 class="text-base font-semibold text-gray-800 mb-2">
                                            {{ $loop->iteration }}. {{ $item->pertanyaan->teks_pertanyaan }}
                                        </h6>
                                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-indigo-500">
                                            <p class="text-gray-700 flex items-center">
                                                @if ($item->pertanyaan->tipe === 'pilihan_ganda')
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                @else
                                                    <i class="fas fa-pen text-indigo-500 mr-2"></i>
                                                @endif
                                                {{ $item->jawaban_text }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <div class="flex items-center text-gray-600 space-x-6">
                                <div class="flex items-center">
                                    <i class="fas fa-user-circle mr-2 text-gray-500"></i>
                                    <span>Dibuat oleh: {{ $jawaban->first()->survey->user->name }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-question-circle mr-2 text-gray-500"></i>
                                    <span>{{ $jawaban->count() }} Pertanyaan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.toggle-answers').click(function(e) {
                e.preventDefault();
                const surveyId = $(this).data('survey');
                const container = $(`#answers-${surveyId}`);
                const icon = $(this).find('i');

                container.slideToggle(300);
                icon.toggleClass('fa-chevron-down fa-chevron-up');
            });

            $('#searchSurvey').on('keyup', function() {
                const search = $(this).val().toLowerCase();
                $('.history-card').each(function() {
                    const title = $(this).find('h5').text().toLowerCase();
                    $(this).toggle(title.includes(search));
                });
            });
        });
    </script>
@endpush
