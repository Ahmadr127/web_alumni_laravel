<?php

namespace App\Http\Controllers;

use App\PertanyaanSurvey;
use Illuminate\Http\Request;

class PertanyaanSurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id_survey)
    {
        session(['id_survey' => $id_survey]);
        return view('survey.create-question');
    }

    /**
     * Store a newly created question and its options in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validasi data
            $validatedData = $request->validate([
                'questions' => 'required|array',
                'questions.*.teks_pertanyaan' => 'required|string',
                'questions.*.tipe' => 'required|in:pilihan_ganda,isian',
                'questions.*.pilihan_ganda' => 'nullable|array',
            ]);

            // Ambil id_survey dari sesi
            $id_survey = session('id_survey');

            foreach ($validatedData['questions'] as $questionData) {
                // Buat instance baru dari PertanyaanSurvey
                $pertanyaanSurvey = new PertanyaanSurvey();
                $pertanyaanSurvey->id_survey = $id_survey; // Gunakan id_survey dari sesi
                $pertanyaanSurvey->teks_pertanyaan = $questionData['teks_pertanyaan'];
                $pertanyaanSurvey->tipe = $questionData['tipe'];

                // Convert pilihan_ganda to JSON if it's an array
                if (isset($questionData['pilihan_ganda'])) {
                    $pertanyaanSurvey->pilihan_ganda = json_encode($questionData['pilihan_ganda']);
                }

                // Simpan ke database
                $pertanyaanSurvey->save();
                
            }

            // Simpan data survey ke session setelah berhasil menyimpan
            session(['survey_data' => [
                'judul' => $request->input('judul'),
                'deskripsi' => $request->input('deskripsi'),
                'status' => $request->input('status')
            ]]);

            toastr()->success('Berhasil di Tambah', 'Sukses', ['timeOut' => 1500]);
            // Hapus sesi tertentu setelah data berhasil disimpan
            
            // Hapus sesi setelah data pertanyaan survey berhasil disimpan
            session()->forget(['survey_created', 'id_survey', 'survey_data']);
            

            return response()->json(['success' => true, 'message' => 'Survey berhasil disimpan!']);
        } catch (\Exception $e) {
            // Log kesalahan
            \Log::error('Kesalahan saat menyimpan survey:', ['error' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan pertanyaan.'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PertanyaanSurvey $pertanyaanSurvey)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PertanyaanSurvey $pertanyaanSurvey)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $pertanyaan = PertanyaanSurvey::findOrFail($id);
            
            $validatedData = $request->validate([
                'teks_pertanyaan' => 'required|string',
                'tipe' => 'required|in:pilihan_ganda,isian',
                'pilihan_ganda' => 'nullable|array',
            ]);

            $pertanyaan->teks_pertanyaan = $validatedData['teks_pertanyaan'];
            $pertanyaan->tipe = $validatedData['tipe'];
            
            if ($validatedData['tipe'] === 'pilihan_ganda') {
                $pertanyaan->pilihan_ganda = json_encode($validatedData['pilihan_ganda']);
            } else {
                $pertanyaan->pilihan_ganda = null;
            }

            $pertanyaan->save();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $pertanyaan = PertanyaanSurvey::findOrFail($id);
            $pertanyaan->delete();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateBatch(Request $request)
    {
        try {
            $idSurvey = $request->id_survey;
            $questions = $request->questions;

            foreach ($questions as $question) {
                if (isset($question['id'])) {
                    // Update existing question
                    $pertanyaan = PertanyaanSurvey::find($question['id']);
                    if ($pertanyaan) {
                        $pertanyaan->update([
                            'teks_pertanyaan' => $question['teks_pertanyaan'],
                            'tipe' => $question['tipe'],
                            'pilihan_ganda' => $question['tipe'] === 'pilihan_ganda' ? 
                                json_encode($question['pilihan_ganda']) : null
                        ]);
                    }
                } else {
                    // Create new question
                    PertanyaanSurvey::create([
                        'id_survey' => $idSurvey,
                        'teks_pertanyaan' => $question['teks_pertanyaan'],
                        'tipe' => $question['tipe'],
                        'pilihan_ganda' => $question['tipe'] === 'pilihan_ganda' ? 
                            json_encode($question['pilihan_ganda']) : null
                    ]);
                }
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function detailJson($id)
    {
        try {
            // Debug log untuk melihat ID yang diterima
            \Log::info('Accessing detailJson with ID:', ['id' => $id]);

            // Ambil survey dengan eager loading yang diperlukan
            $survey = Survey::with([
                'user',
                'pertanyaan',
                'jawaban',
                'jawaban.user',
                'jawaban.pertanyaan'
            ])->findOrFail($id);

            // Debug log untuk data survey
            \Log::info('Survey data:', ['survey' => $survey->toArray()]);

            // Siapkan data jawaban
            $jawaban = $survey->jawaban->map(function($jawaban) {
                return [
                    'user' => [
                        'name' => optional($jawaban->user)->name ?? 'User tidak ditemukan',
                        'email' => optional($jawaban->user)->email ?? '-'
                    ],
                    'created_at' => $jawaban->created_at,
                    'pertanyaan' => collect($jawaban->pertanyaan)->map(function($pertanyaan) use ($jawaban) {
                        return [
                            'id' => $pertanyaan->id_pertanyaan ?? '',
                            'teks_pertanyaan' => $pertanyaan->teks_pertanyaan ?? 'Pertanyaan tidak ditemukan',
                            'jawaban' => $jawaban->jawaban_text ?? '-'
                        ];
                    })->toArray()
                ];
            });

            // Siapkan response
            $response = [
                'survey' => [
                    'id_survey' => $survey->id_survey,
                    'judul' => $survey->judul ?? 'Tidak ada judul',
                    'status' => ucfirst($survey->status ?? 'tidak diketahui'),
                    'deskripsi' => $survey->deskripsi ?? 'Tidak ada deskripsi',
                    'created_at' => $survey->created_at,
                    'user' => [
                        'name' => optional($survey->user)->name ?? 'Admin'
                    ]
                ],
                'total_responden' => $jawaban->count(),
                'jawaban' => $jawaban->toArray()
            ];

            // Debug log untuk response
            \Log::info('Sending response:', $response);

            return response()->json($response);

        } catch (\Exception $e) {
            // Log error detail
            \Log::error('Error in detailJson:', [
                'survey_id' => $id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
