@extends('layouts/backend')
@section('title', 'Edit Survey')

@section('content-header')
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <h4 class="text-2xl font-bold text-white">Edit Survey</h4>
                <nav class="mt-2 md:mt-0">
                    <ol class="flex space-x-2 text-sm text-indigo-100">
                        <li><a href="{{ url('/survey') }}" class="hover:text-white">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Edit Survey</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Form Survey -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
            <div class="bg-indigo-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">Edit Survey</h3>
            </div>
            <div class="p-6">
                <form id="surveyForm" action="{{ route('survey.update', $survey->id_survey) }}" method="POST">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id_survey" value="{{ $survey->id_survey }}">

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Survey</label>
                            <input type="text" name="judul"
                                class="mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 text-base hover:border-gray-400"
                                value="{{ $survey->judul }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea name="deskripsi" rows="4"
                                class="mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 text-base hover:border-gray-400"
                                required>{{ $survey->deskripsi }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status"
                                class="mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 text-base hover:border-gray-400">
                                <option value="draft" {{ $survey->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="aktif" {{ $survey->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="selesai" {{ $survey->status == 'selesai' ? 'selected' : '' }}>Selesai
                                </option>
                            </select>
                        </div>

                        <div class="flex justify-between pt-4">
                            <a href="{{ url('/survey') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                <i class="fas fa-arrow-left mr-2"></i> Kembali
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Pertanyaan -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden" x-data="questionManager()" x-init="init()">
            <div class="bg-blue-600 px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Edit Pertanyaan</h3>
                <button type="button" @click="addQuestion"
                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md text-white bg-green-500 hover:bg-green-600">
                    <i class="fas fa-plus mr-2"></i> Tambah Pertanyaan
                </button>
            </div>

            <div class="p-6">
                @if (app()->environment('local'))
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h6 class="text-sm font-semibold text-gray-700">Debug Info:</h6>
                        <div class="text-sm text-gray-600">Jumlah Pertanyaan: {{ $pertanyaans->count() }}</div>
                        <pre class="mt-2 text-xs bg-white p-2 rounded">{{ json_encode($pertanyaans, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <template x-for="(question, index) in questions" :key="index">
                        <div
                            class="bg-white rounded-lg shadow-sm border border-gray-200 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                                <h5 class="text-sm font-medium text-gray-700" x-text="'Pertanyaan #' + (index + 1)"></h5>
                                <button type="button" @click="removeQuestion(index)"
                                    class="inline-flex items-center p-1.5 border border-transparent rounded-md text-red-600 hover:bg-red-50">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="p-4 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Teks Pertanyaan</label>
                                    <input type="text" x-model="question.text"
                                        class="w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-base hover:border-gray-400"
                                        placeholder="Masukkan pertanyaan" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tipe Pertanyaan</label>
                                    <select x-model="question.type" @change="handleTypeChange($event, index)"
                                        class="w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-base hover:border-gray-400">
                                        <option value="isian">Isian</option>
                                        <option value="pilihan_ganda">Pilihan Ganda</option>
                                    </select>
                                </div>

                                <div x-show="question.type === 'pilihan_ganda'" class="space-y-3">
                                    <label class="block text-sm font-medium text-gray-700">Pilihan Jawaban</label>
                                    <template x-for="(option, optionIndex) in question.options" :key="optionIndex">
                                        <div class="flex space-x-2">
                                            <input type="text" x-model="question.options[optionIndex]"
                                                class="flex-1 rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-base hover:border-gray-400"
                                                :placeholder="'Opsi ' + (optionIndex + 1)" required>
                                            <button type="button" @click="removeOption(index, optionIndex)"
                                                :disabled="question.options.length <= 2"
                                                class="inline-flex items-center p-2 border border-transparent rounded-md text-red-600 hover:bg-red-50 disabled:opacity-50">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </template>
                                    <button type="button" @click="addOption(index)"
                                        class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md text-blue-600 bg-blue-50 hover:bg-blue-100">
                                        <i class="fas fa-plus mr-2"></i> Tambah Pilihan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <button type="button" @click="updateQuestions"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan Pertanyaan
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Definisikan questionManager sebelum Alpine.js dijalankan
        window.questionManager = function() {
            return {
                questions: [],

                init() {
                    // Debug: Log data mentah
                    const rawData = @json($pertanyaans);
                    console.log('Raw data pertanyaan:', rawData);

                    // Pastikan data adalah array
                    if (Array.isArray(rawData)) {
                        this.questions = rawData.map(q => ({
                            id: q.id,
                            text: q.text,
                            type: q.type,
                            options: q.type === 'pilihan_ganda' ?
                                (Array.isArray(q.options) ? q.options : ['', '']) : []
                        }));
                    }

                    console.log('Initialized questions:', this.questions);

                    // Inisialisasi select2 setelah data dimuat
                    this.$nextTick(() => {
                        $('.select2').select2();
                    });
                },

                addQuestion() {
                    this.questions.push({
                        id: null,
                        text: '',
                        type: 'isian',
                        options: []
                    });
                },

                removeQuestion(index) {
                    const questionId = this.questions[index].id;
                    if (questionId) {
                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: "Pertanyaan ini akan dihapus permanen!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                axios.delete(`/pertanyaan-survey/${questionId}`)
                                    .then(() => {
                                        this.questions.splice(index, 1);
                                        Swal.fire(
                                            'Terhapus!',
                                            'Pertanyaan berhasil dihapus.',
                                            'success'
                                        );
                                    })
                                    .catch(() => {
                                        Swal.fire(
                                            'Error!',
                                            'Gagal menghapus pertanyaan.',
                                            'error'
                                        );
                                    });
                            }
                        });
                    } else {
                        this.questions.splice(index, 1);
                    }
                },

                handleTypeChange(event, index) {
                    const type = event.target.value;
                    if (type === 'pilihan_ganda' && !this.questions[index].options.length) {
                        this.questions[index].options = ['', ''];
                    }
                },

                addOption(index) {
                    this.questions[index].options.push('');
                },

                removeOption(questionIndex, optionIndex) {
                    if (this.questions[questionIndex].options.length > 2) {
                        this.questions[questionIndex].options.splice(optionIndex, 1);
                    }
                },

                updateQuestions() {
                    const formattedQuestions = this.questions.map(q => ({
                        id: q.id,
                        teks_pertanyaan: q.text,
                        tipe: q.type,
                        pilihan_ganda: q.type === 'pilihan_ganda' ? q.options : []
                    }));

                    axios.post('/pertanyaan-survey/update-batch', {
                            id_survey: {{ $survey->id_survey }},
                            questions: formattedQuestions
                        })
                        .then(() => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Pertanyaan berhasil diperbarui',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#28a745'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = '{{ route('survey.index') }}';
                                }
                            });
                        })
                        .catch(() => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Terjadi kesalahan saat menyimpan pertanyaan',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#dc3545'
                            });
                        });
                }
            };
        };

        // Event listener untuk form survey
        document.addEventListener('DOMContentLoaded', function() {
            const surveyForm = document.getElementById('surveyForm');
            if (surveyForm) {
                surveyForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);

                    axios.post(this.action, formData)
                        .then(() => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Survey berhasil diperbarui',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        })
                        .catch(() => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Terjadi kesalahan saat menyimpan survey'
                            });
                        });
                });
            }

            // Inisialisasi select2
            $('.select2').select2();
        });
    </script>
    <script src="//unpkg.com/alpinejs" defer></script>
@endpush
