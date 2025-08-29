@extends('layouts/backend')
@section('title', 'Form Survey')

@section('content-header')
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h4 class="text-2xl font-bold text-white">Tambah Survey</h4>
                    <nav class="mt-2">
                        <ol class="flex space-x-2 text-sm text-indigo-100">
                            <li><a href="{{ url('/survey') }}" class="hover:text-white">Home</a></li>
                            <li><span class="mx-2">/</span></li>
                            <li class="text-white">Tambah Survey</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Form Survey -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
            <div class="bg-indigo-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">Form Survey</h3>
            </div>
            <div class="p-6">
                <form id="surveyForm" action="{{ url('/survey') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kode_user" value="{{ auth()->user()->id }}">

                    @if (session('id_survey'))
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        ID Survey: <strong>{{ session('id_survey') }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Survey</label>
                            <input type="text" name="judul"
                                class="mt-1 block w-full rounded-lg border-2 border-gray-300 px-4 py-3 text-base focus:border-indigo-500 focus:ring-indigo-500 hover:border-gray-400"
                                value="{{ session('survey_data.judul') }}" required
                                {{ session('survey_created') ? 'readonly' : '' }}>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea name="deskripsi" rows="4"
                                class="mt-1 block w-full rounded-lg border-2 border-gray-300 px-4 py-3 text-base focus:border-indigo-500 focus:ring-indigo-500 hover:border-gray-400"
                                required {{ session('survey_created') ? 'readonly' : '' }}>{{ session('survey_data.deskripsi') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status"
                                class="mt-1 block w-full rounded-lg border-2 border-gray-300 px-4 py-3 text-base focus:border-indigo-500 focus:ring-indigo-500 hover:border-gray-400"
                                {{ session('survey_created') ? 'disabled' : '' }}>
                                <option value="draft" {{ session('survey_data.status') == 'draft' ? 'selected' : '' }}>
                                    Draft</option>
                                <option value="aktif" {{ session('survey_data.status') == 'aktif' ? 'selected' : '' }}>
                                    Aktif</option>
                                <option value="selesai" {{ session('survey_data.status') == 'selesai' ? 'selected' : '' }}>
                                    Selesai</option>
                            </select>
                        </div>

                        <div class="flex justify-between pt-4">
                            <a href="{{ url('/survey') }}"
                                class="inline-flex items-center px-4 py-2 border-2 border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i> Kembali
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                                {{ session('survey_created') ? 'disabled' : '' }}>
                                <i class="fas fa-save mr-2"></i> Simpan Survey
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Form Pertanyaan -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden" x-data="questionManager()">
            <div class="bg-blue-600 px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Form Pertanyaan</h3>
                <button type="button" @click="addQuestion"
                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md text-white bg-blue-700 hover:bg-blue-800">
                    <i class="fas fa-plus mr-2"></i> Tambah Pertanyaan
                </button>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <template x-for="(question, index) in questions" :key="index">
                        <div
                            class="bg-white rounded-lg shadow-sm border border-gray-200 transition-all duration-300 hover:shadow-md">
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                                <h5 class="text-sm font-medium text-gray-700" x-text="'Pertanyaan #' + (index + 1)"></h5>
                                <button type="button" @click="removeQuestion(index)"
                                    class="inline-flex items-center p-1.5 border border-transparent rounded-md text-red-600 hover:bg-red-50">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                            <div class="p-4 space-y-4">
                                <!-- Teks Pertanyaan -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Teks Pertanyaan</label>
                                    <input type="text" x-model="question.text"
                                        class="w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-base hover:border-gray-400"
                                        placeholder="Masukkan pertanyaan" required>
                                </div>

                                <!-- Tipe Pertanyaan -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Pertanyaan</label>
                                    <select x-model="question.type" @change="handleTypeChange($event, index)"
                                        class="w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-base hover:border-gray-400">
                                        <option value="isian">Isian</option>
                                        <option value="pilihan_ganda">Pilihan Ganda</option>
                                    </select>
                                </div>

                                <!-- Pilihan Ganda Container -->
                                <div x-show="question.type === 'pilihan_ganda'" class="space-y-3">
                                    <label class="block text-sm font-medium text-gray-700">Pilihan Jawaban</label>
                                    <div class="space-y-2">
                                        <template x-for="(option, optionIndex) in question.options" :key="optionIndex">
                                            <div class="flex space-x-2">
                                                <input type="text" x-model="question.options[optionIndex]"
                                                    class="flex-1 rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 text-base hover:border-gray-400"
                                                    :placeholder="'Opsi ' + (optionIndex + 1)" required>
                                                <button type="button" @click="removeOption(index, optionIndex)"
                                                    :disabled="question.options.length <= 2"
                                                    class="inline-flex items-center p-2 border border-transparent rounded-md text-red-600 hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                    <button type="button" @click="addOption(index)"
                                        class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-md text-blue-600 bg-blue-50 hover:bg-blue-100">
                                        <i class="fas fa-plus mr-2"></i> Tambah Pilihan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <button type="button" @click="saveSurveyQuestions"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <i class="fas fa-save mr-2"></i> Simpan Semua Pertanyaan
                </button>
            </div>
        </div>
    </div>
@endsection


<script src="//unpkg.com/alpinejs" defer></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function questionManager() {
        return {
            questions: [{
                text: '',
                type: 'isian',
                options: []
            }],

            addQuestion() {
                this.questions.push({
                    text: '',
                    type: 'isian',
                    options: []
                });
            },

            removeQuestion(index) {
                if (confirm('Yakin ingin menghapus pertanyaan ini?')) {
                    this.questions.splice(index, 1);
                }
            },

            handleTypeChange(event, index) {
                const type = event.target.value;
                if (type === 'pilihan_ganda') {
                    if (!this.questions[index].options.length) {
                        this.questions[index].options = ['', '']; // Tambah 2 opsi default
                    }
                } else {
                    this.questions[index].options = [];
                }
            },

            addOption(questionIndex) {
                this.questions[questionIndex].options.push('');
            },

            removeOption(questionIndex, optionIndex) {
                const options = this.questions[questionIndex].options;
                if (options.length > 2) {
                    options.splice(optionIndex, 1);
                } else {
                    alert('Minimal harus ada 2 pilihan jawaban!');
                }
            },

            saveSurveyQuestions() {
                const formattedQuestions = this.questions.map(q => ({
                    teks_pertanyaan: q.text,
                    tipe: q.type,
                    pilihan_ganda: q.type === 'pilihan_ganda' ? q.options : []
                }));

                axios.post('{{ route('pertanyaan-survey.store') }}', {
                        questions: formattedQuestions
                    }, {
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (response.data.success) {
                            toastr.success('Pertanyaan survey berhasil disimpan!');
                            setTimeout(() => {
                                window.location.href = '{{ route('survey.index') }}';
                            }, 1500);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        toastr.error('Terjadi kesalahan saat menyimpan pertanyaan survey.');
                    });
            }
        }
    }

    // Cek apakah survey sudah dibuat saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('survey_created'))
            Swal.fire({
                title: 'Survey Berhasil Dibuat!',
                text: 'Silahkan isi pertanyaan survey dengan ID: {{ session('id_survey') }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif
    });

    // Modifikasi event listener form survey
    document.getElementById('surveyForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        axios.post(this.action, formData, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.data.success) {
                    // Tampilkan Sweet Alert
                    Swal.fire({
                        title: 'Survey Berhasil Dibuat!',
                        text: 'Silahkan isi pertanyaan survey dengan ID: ' + response.data
                            .id_survey,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });

                    // Disable form inputs dan button
                    this.querySelector('[name="judul"]').readOnly = true;
                    this.querySelector('[name="deskripsi"]').readOnly = true;
                    this.querySelector('[name="status"]').disabled = true;
                    this.querySelector('button[type="submit"]').disabled = true;

                    // Tambahkan alert untuk ID Survey
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-info';
                    alertDiv.innerHTML =
                        `<i class="fas fa-info-circle"></i> ID Survey: <strong>${response.data.id_survey}</strong>`;
                    this.insertBefore(alertDiv, this.firstChild);

                    // Aktifkan bagian pertanyaan
                    const questionForm = document.querySelector('.card[x-data="questionManager()"]');
                    questionForm.style.display = 'block';

                    // Tambahkan id_survey ke hidden input
                    let hiddenInput = this.querySelector('input[name="id_survey"]');
                    if (!hiddenInput) {
                        hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'id_survey';
                        this.appendChild(hiddenInput);
                    }
                    hiddenInput.value = response.data.id_survey;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat menyimpan survey.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
    });
</script>
