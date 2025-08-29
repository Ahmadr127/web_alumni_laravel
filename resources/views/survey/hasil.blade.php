@extends('layouts/backend')
@section('title', 'Hasil Survey')

@push('styles')
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .survey-header {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #4f46e5;
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 0.5rem;
        }

        .result-card {
            background: white;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .result-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .result-body {
            padding: 1.5rem;
        }

        .answer-stat {
            background: #f8fafc;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .progress {
            height: 10px;
            border-radius: 5px;
            margin-top: 0.5rem;
        }

        .badge-status {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-completed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-draft {
            background: #f3f4f6;
            color: #4b5563;
        }

        /* Tambahan style untuk modal */
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            transition: all 0.3s ease;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 900px;
            width: 95%;
            margin: 2rem auto;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transform: translateY(0);
            transition: all 0.3s ease;
            position: relative;
        }

        .modal-header {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 20px 20px 0 0;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .modal-close-btn {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .modal-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .info-card {
            background: #f8fafc;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .answer-item {
            border-left: 4px solid #4f46e5;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .answer-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .user-info {
            background: linear-gradient(to right, #f3f4f6, #ffffff);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e5e7eb;
        }

        .question-answer {
            background: #ffffff;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.5rem;
            border: 1px solid #e5e7eb;
        }

        /* Animasi loading */
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-radius: 50%;
            border-top: 5px solid #4f46e5;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Scrollbar styling */
        .modal-content::-webkit-scrollbar {
            width: 8px;
        }

        .modal-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .modal-content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .modal-content::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .answer-box {
            background-color: #f8f9fa;
            border-left: 3px solid #4f46e5;
            transition: all 0.3s ease;
        }

        .answer-box:hover {
            background-color: #f0f1f2;
            transform: translateX(5px);
        }

        .question-number .badge {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(79, 70, 229, 0.1);
            border-radius: 50%;
        }

        .answer-item {
            margin-bottom: 2rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .answer-item:last-child {
            margin-bottom: 0;
        }

        .user-info {
            padding: 1rem;
            background: linear-gradient(to right, #f8f9fa, #ffffff);
            border-bottom: 1px solid #e5e7eb;
        }

        .question-answer {
            padding: 1rem;
        }

        /* Stats Card Styling */
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.8rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, #4f46e5, #6366f1);
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        /* Stats Icon */
        .stats-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(79, 70, 229, 0.1);
            transition: all 0.3s ease;
        }

        .stats-card:hover .stats-icon {
            transform: scale(1.1);
        }

        /* Icon Colors */
        .stats-card:nth-child(1) .stats-icon {
            background: rgba(79, 70, 229, 0.1);
        }

        .stats-card:nth-child(2) .stats-icon {
            background: rgba(245, 158, 11, 0.1);
        }

        .stats-card:nth-child(3) .stats-icon {
            background: rgba(16, 185, 129, 0.1);
        }

        /* Stats Info */
        .stats-info {
            flex: 1;
        }

        .stats-label {
            font-size: 0.95rem;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stats-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: #1f2937;
            line-height: 1;
            margin: 0;
            animation: countUp 0.5s ease-out forwards;
        }

        /* Animation */
        @keyframes countUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .stats-card {
                margin-bottom: 1rem;
                padding: 1.5rem;
            }

            .stats-icon {
                width: 50px;
                height: 50px;
            }

            .stats-number {
                font-size: 1.8rem;
            }
        }
    </style>
@endpush

@section('content-header')
    <div class="py-6 px-4 sm:px-6 lg:px-8" x-data="surveyDetail()">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-white flex items-center">
                        <i class="fa fa-bar-chart mr-3"></i>Hasil Survey
                    </h1>
                    <p class="mt-2 text-indigo-100">Analisis dan ringkasan hasil pengisian survey</p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Total Responden -->
            <div
                class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-indigo-500 hover:shadow-md transition-all duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3">
                        <i class="fa fa-users text-2xl text-indigo-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Responden</p>
                        <p class="text-2xl font-bold text-gray-900">
                            @php
                                $totalResponden = $surveys->sum(function ($survey) {
                                    return $survey->jawaban->count();
                                });
                            @endphp
                            {{ $totalResponden }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Survey Aktif -->
            <div
                class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition-all duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                        <i class="fa fa-clock text-2xl text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Survey Aktif</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $surveys->where('status', 'aktif')->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Survey Selesai -->
            <div
                class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition-all duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                        <i class="fa fa-check-circle text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Survey Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $surveys->where('status', 'selesai')->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Survey Results -->
        @if ($surveys->isEmpty())
            <div class="text-center py-12">
                <i class="fa fa-clipboard-list text-5xl text-gray-400 mb-4"></i>
                <h3 class="text-xl font-medium text-gray-900">Belum Ada Hasil Survey</h3>
                <p class="text-gray-500 mt-2">Belum ada survey yang telah diisi oleh responden.</p>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Judul Survey</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal Dibuat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($surveys as $index => $survey)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $survey->judul }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($survey->deskripsi, 50) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ $survey->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                            <i
                                                class="fa {{ $survey->status == 'aktif' ? 'fa-circle' : 'fa-check-circle' }} mr-1"></i>
                                            {{ ucfirst($survey->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $survey->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <button @click="showDetail({{ $survey->id_survey }})"
                                            class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                            <i class="fa fa-eye mr-2"></i>Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal Detail -->
            <div x-show="isModalOpen" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="closeModal()">

                <div class="fixed inset-0 flex items-center justify-center p-4" @click.stop>
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                        <!-- Loading State -->
                        <div x-show="isLoading" class="p-8 text-center">
                            <div
                                class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-indigo-500 border-t-transparent">
                            </div>
                            <p class="mt-4 text-lg text-gray-600">Memuat data survey...</p>
                        </div>

                        <!-- Content -->
                        <div x-show="!isLoading">
                            <!-- Modal Header -->
                            <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4 rounded-t-2xl relative">
                                <h4 class="text-xl font-bold text-white" x-text="detail.judul"></h4>
                                <button @click="closeModal()"
                                    class="absolute top-4 right-4 text-white hover:text-gray-200 transition-colors">
                                    <i class="fa fa-times text-xl"></i>
                                </button>
                            </div>

                            <div class="p-6 space-y-6">
                                <!-- Survey Info -->
                                <div class="bg-gray-50 rounded-xl p-6 space-y-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="space-y-3">
                                            <div class="flex items-center">
                                                <i class="fa fa-info-circle text-indigo-500 mr-2"></i>
                                                <span class="font-medium">Status:</span>
                                                <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full"
                                                    :class="detail.status === 'Aktif' ? 'bg-green-100 text-green-800' :
                                                        'bg-gray-100 text-gray-800'"
                                                    x-text="detail.status">
                                                </span>
                                            </div>
                                            <div class="flex items-center">
                                                <i class="fa fa-calendar text-indigo-500 mr-2"></i>
                                                <span class="font-medium">Dibuat pada:</span>
                                                <span class="ml-2" x-text="detail.created_at"></span>
                                            </div>
                                        </div>
                                        <div class="space-y-3">
                                            <div class="flex items-center">
                                                <i class="fa fa-users text-indigo-500 mr-2"></i>
                                                <span class="font-medium">Total Responden:</span>
                                                <span
                                                    class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800"
                                                    x-text="detail.total_responden">
                                                </span>
                                            </div>
                                            <div class="flex items-center">
                                                <i class="fa fa-user text-indigo-500 mr-2"></i>
                                                <span class="font-medium">Pembuat:</span>
                                                <span class="ml-2" x-text="detail.pembuat"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pt-4 border-t border-gray-200">
                                        <i class="fa fa-file-text text-indigo-500 mr-2"></i>
                                        <span class="font-medium">Deskripsi:</span>
                                        <p class="mt-2 text-gray-600" x-text="detail.deskripsi"></p>
                                    </div>
                                </div>

                                <!-- Jawaban Survey -->
                                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                                    <div class="px-6 py-4 border-b border-gray-200">
                                        <h5 class="text-lg font-medium text-gray-900 flex items-center">
                                            <i class="fa fa-comments text-indigo-500 mr-2"></i>
                                            Jawaban Responden
                                            <span
                                                class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800"
                                                x-text="detail.total_responden + ' Responden'">
                                            </span>
                                        </h5>
                                    </div>

                                    <div class="p-6">
                                        <!-- Template untuk tidak ada jawaban -->
                                        <template x-if="!detail.jawaban || detail.jawaban.length === 0">
                                            <div class="text-center py-8">
                                                <i class="fa fa-inbox text-5xl text-gray-400 mb-4"></i>
                                                <p class="text-gray-500">Belum ada jawaban untuk survey ini</p>
                                            </div>
                                        </template>

                                        <!-- Template untuk daftar jawaban -->
                                        <template x-if="detail.jawaban && detail.jawaban.length > 0">
                                            <div class="space-y-6">
                                                <template x-for="(jawaban, index) in detail.jawaban"
                                                    :key="index">
                                                    <div
                                                        class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                                                        <!-- Info Responden -->
                                                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                                                            <div class="flex justify-between items-center">
                                                                <div class="flex items-center">
                                                                    <div
                                                                        class="w-10 h-10 flex items-center justify-center bg-indigo-100 rounded-full">
                                                                        <i
                                                                            class="fa fa-user-circle text-xl text-indigo-500"></i>
                                                                    </div>
                                                                    <div class="ml-3">
                                                                        <h6 class="text-sm font-medium text-gray-900"
                                                                            x-text="jawaban.user.name"></h6>
                                                                        <p class="text-sm text-gray-500">
                                                                            <i class="fa fa-envelope text-xs mr-1"></i>
                                                                            <span x-text="jawaban.user.email"></span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <span class="text-sm text-gray-500">
                                                                    <i class="fa fa-clock-o mr-1"></i>
                                                                    <span x-text="jawaban.created_at"></span>
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Daftar Pertanyaan dan Jawaban -->
                                                        <div class="p-6 space-y-4">
                                                            <template x-for="(pertanyaan, pIndex) in jawaban.pertanyaan"
                                                                :key="pIndex">
                                                                <div class="bg-gray-50 rounded-lg p-4">
                                                                    <div class="flex items-start">
                                                                        <div
                                                                            class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-indigo-100 rounded-full mr-3">
                                                                            <span
                                                                                class="text-sm font-medium text-indigo-600"
                                                                                x-text="pIndex + 1"></span>
                                                                        </div>
                                                                        <div class="flex-1">
                                                                            <p class="text-sm font-medium text-gray-900 mb-2"
                                                                                x-text="pertanyaan.teks_pertanyaan"></p>
                                                                            <div
                                                                                class="bg-white p-3 rounded-md border border-gray-200">
                                                                                <i
                                                                                    class="fa fa-comment-o text-indigo-500 mr-2"></i>
                                                                                <span class="text-gray-600"
                                                                                    x-text="pertanyaan.jawaban || '-'"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('surveyDetail', () => ({
                isModalOpen: false,
                isLoading: false,
                detail: {},
                async showDetail(surveyId) {
                    this.isModalOpen = true;
                    this.isLoading = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content');

                        console.log('Fetching survey detail for ID:', surveyId); // Debug log

                        const response = await fetch(`/survey/hasil/${surveyId}/detail-json`, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token
                            }
                        });

                        if (!response.ok) {
                            const errorText = await response.text();
                            console.error('Server response:', errorText); // Debug log
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        const data = await response.json();
                        console.log('Response data:', data); // Debug log

                        if (data.error) {
                            throw new Error(data.message);
                        }

                        this.detail = {
                            judul: data.survey?.judul || 'Tidak ada judul',
                            status: data.survey?.status || 'Tidak ada status',
                            created_at: data.survey?.created_at ? new Date(data.survey
                                .created_at).toLocaleDateString('id-ID') : '-',
                            total_responden: data.total_responden || 0,
                            pembuat: data.survey?.user?.name || 'Admin',
                            deskripsi: data.survey?.deskripsi || 'Tidak ada deskripsi',
                            jawaban: Array.isArray(data.jawaban) ? data.jawaban.map(j => ({
                                user: {
                                    name: j.user?.name || 'User tidak ditemukan',
                                    email: j.user?.email || '-'
                                },
                                created_at: j.created_at ? new Date(j.created_at)
                                    .toLocaleString('id-ID') : '-',
                                pertanyaan: Array.isArray(j.pertanyaan) ? j
                                    .pertanyaan.map(p => ({
                                        id: p.id || '',
                                        teks_pertanyaan: p
                                            .teks_pertanyaan ||
                                            'Pertanyaan tidak ditemukan',
                                        jawaban: p.jawaban || '-'
                                    })) : []
                            })) : []
                        };

                        // Debug log untuk memeriksa data
                        console.log('Processed detail:', this.detail);
                        console.log('Jawaban count:', this.detail.jawaban.length);
                        if (this.detail.jawaban.length > 0) {
                            console.log('First answer pertanyaan:', this.detail.jawaban[0]
                                .pertanyaan);
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        toastr.error(error.message || 'Terjadi kesalahan saat memuat data');
                        this.closeModal();
                    } finally {
                        this.isLoading = false;
                    }
                },
                closeModal() {
                    this.isModalOpen = false;
                    this.detail = {};
                }
            }));
        });
    </script>
@endpush
