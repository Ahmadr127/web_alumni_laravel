@extends('layouts/backend')
@section('title', 'Isi Survey - ' . $survey->judul)

@push('styles')
    <style>
        .survey-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .survey-header {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .progress-container {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 0.5rem;
            margin-top: 1rem;
        }

        .question-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .question-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .question-number {
            background: #4f46e5;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: bold;
        }

        .radio-option {
            display: block;
            padding: 0.75rem 1rem;
            margin: 0.5rem 0;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .radio-option:hover {
            border-color: #4f46e5;
            background: #f8fafc;
        }

        .radio-option input[type="radio"]:checked+label {
            color: #4f46e5;
            font-weight: 600;
        }

        .text-answer {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 1rem;
            width: 100%;
            margin-top: 0.5rem;
            transition: all 0.2s ease;
        }

        .text-answer:focus {
            border-color: #4f46e5;
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .submit-container {
            position: sticky;
            bottom: 0;
            background: white;
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
@endpush

@section('content-header')
    <div class="content-header">
        <div class="container-fluid">
            <div class="survey-container">
                <!-- Survey Header -->
                <div class="survey-header">
                    <h1 class="h3 mb-2">{{ $survey->judul }}</h1>
                    <p class="mb-3">{{ $survey->deskripsi }}</p>
                    <div class="d-flex align-items-center text-sm">
                        <i class="fas fa-user-circle mr-2"></i>
                        <span>Dibuat oleh: {{ $survey->user->name }}</span>
                        <i class="fas fa-calendar-alt ml-4 mr-2"></i>
                        <span>{{ $survey->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="progress-container">
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-white" role="progressbar" style="width: 0%" id="surveyProgress">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Survey Form -->
                <form id="surveyForm" x-data="surveyForm" @submit.prevent="submitSurvey"
                    action="{{ route('jawaban.store', $survey->id_survey) }}" method="POST">
                    @csrf
                    <input type="hidden" name="survey_id" value="{{ $survey->id_survey }}">

                    @foreach ($survey->pertanyaan as $index => $pertanyaan)
                        <div class="question-card" id="question-{{ $index + 1 }}">
                            <div class="d-flex align-items-center mb-4">
                                <div class="question-number">{{ $index + 1 }}</div>
                                <h5 class="mb-0">{{ $pertanyaan->teks_pertanyaan }}</h5>
                            </div>

                            @if ($pertanyaan->tipe === 'pilihan_ganda')
                                <div class="options-container">
                                    @foreach ($pertanyaan->pilihan_ganda as $option)
                                        <div class="radio-option">
                                            <input type="radio" name="jawaban[{{ $pertanyaan->id_pertanyaan }}]"
                                                id="option-{{ $pertanyaan->id_pertanyaan }}-{{ $loop->index }}"
                                                value="{{ $option }}" class="question-input"
                                                x-model="answers[{{ $pertanyaan->id_pertanyaan }}]">
                                            <label for="option-{{ $pertanyaan->id_pertanyaan }}-{{ $loop->index }}"
                                                class="ml-2 mb-0">{{ $option }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <textarea name="jawaban[{{ $pertanyaan->id_pertanyaan }}]" class="text-answer question-input" rows="4"
                                    x-model="answers[{{ $pertanyaan->id_pertanyaan }}]" placeholder="Tulis jawaban Anda di sini..."></textarea>
                            @endif
                        </div>
                    @endforeach

                    <!-- Submit Button Container -->
                    <div class="submit-container text-center">
                        <button type="submit" class="btn btn-primary btn-lg px-5" :disabled="isSubmitting">
                            <template x-if="!isSubmitting">
                                <span><i class="fas fa-paper-plane mr-2"></i>Kirim Jawaban</span>
                            </template>
                            <template x-if="isSubmitting">
                                <span><i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...</span>
                            </template>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('surveyForm', () => ({
                answers: {},
                isSubmitting: false,
                unansweredQuestions: [],

                init() {
                    // Inisialisasi progress bar
                    this.$watch('answers', () => this.updateProgress());
                },

                updateProgress() {
                    const totalQuestions = document.querySelectorAll('.question-card').length;
                    const answeredQuestions = Object.values(this.answers).filter(answer => answer &&
                        answer.trim() !== '').length;
                    const progress = (answeredQuestions / totalQuestions) * 100;
                    document.getElementById('surveyProgress').style.width = progress + '%';
                },

                validateAnswers() {
                    this.unansweredQuestions = [];
                    const questions = document.querySelectorAll('.question-card');

                    questions.forEach((question, index) => {
                        const questionId = question.querySelector('.question-input').name.match(
                            /\d+/)[0];
                        if (!this.answers[questionId] || this.answers[questionId].trim() ===
                            '') {
                            this.unansweredQuestions.push(index + 1);
                        }
                    });

                    return this.unansweredQuestions.length === 0;
                },

                async submitSurvey() {
                    if (!this.validateAnswers()) {
                        await Swal.fire({
                            title: 'Peringatan!',
                            html: `Pertanyaan nomor ${this.unansweredQuestions.join(', ')} belum dijawab`,
                            icon: 'warning',
                            confirmButtonColor: '#4f46e5'
                        });
                        return;
                    }

                    const result = await Swal.fire({
                        title: 'Kirim Jawaban?',
                        text: "Pastikan semua pertanyaan telah dijawab dengan benar",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#4f46e5',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Kirim',
                        cancelButtonText: 'Batal'
                    });

                    if (!result.isConfirmed) return;

                    this.isSubmitting = true;

                    try {
                        const response = await fetch(this.$el.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                survey_id: {{ $survey->id_survey }},
                                jawaban: this.answers
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            await Swal.fire({
                                title: 'Berhasil!',
                                text: data.message || 'Jawaban berhasil dikirim',
                                icon: 'success',
                                confirmButtonColor: '#4f46e5'
                            });
                            window.location.href = '{{ route('survey.isi') }}';
                        } else {
                            throw new Error(data.message || 'Terjadi kesalahan');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        await Swal.fire({
                            title: 'Error!',
                            text: error.message ||
                                'Terjadi kesalahan saat mengirim jawaban',
                            icon: 'error',
                            confirmButtonColor: '#4f46e5'
                        });
                    } finally {
                        this.isSubmitting = false;
                    }
                }
            }));
        });
    </script>
@endpush
