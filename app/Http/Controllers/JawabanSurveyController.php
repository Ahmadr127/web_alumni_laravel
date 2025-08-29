<?php

namespace App\Http\Controllers;

use App\JawabanSurvey;
use App\Survey;
use App\PertanyaanSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JawabanSurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jawaban = JawabanSurvey::with(['survey', 'user'])
            ->where('kode_user', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('id_survey');

        return view('survey.jawabansurvey.index', compact('jawaban'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        try {
            $survey = Survey::with(['pertanyaan' => function($query) {
                $query->whereNull('deleted_at');
            }, 'user'])->findOrFail($id);

            // Debug log
            \Log::info('Loading survey form:', [
                'survey_id' => $id,
                'questions_count' => $survey->pertanyaan->count()
            ]);

            // Cek status survey
            if ($survey->status !== 'aktif') {
                toastr()->warning('Survey ini tidak dapat diakses karena tidak aktif');
                return redirect()->route('survey.isi');
            }

            // Cek apakah sudah pernah mengisi
            $hasAnswered = JawabanSurvey::where([
                'kode_user' => auth()->id(),
                'id_survey' => $id
            ])->exists();

            if ($hasAnswered) {
                toastr()->info('Anda sudah mengisi survey ini');
                return redirect()->route('survey.isi');
            }

            return view('survey.jawabansurvey.create', compact('survey'));

        } catch (\Exception $e) {
            \Log::error('Error loading survey form:', [
                'survey_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            toastr()->error('Terjadi kesalahan saat memuat survey');
            return redirect()->route('survey.isi');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id_survey)
    {
        \Log::info('Received survey answers:', $request->all());
        
        try {
            // Validasi input
            $request->validate([
                'jawaban' => 'required|array',
                'jawaban.*' => 'required'
            ]);

            DB::beginTransaction();
            
            foreach ($request->jawaban as $id_pertanyaan => $jawaban) {
                JawabanSurvey::create([
                    'kode_user' => auth()->id(),
                    'id_survey' => $id_survey,
                    'id_pertanyaan' => $id_pertanyaan,
                    'jawaban_text' => $jawaban
                ]);
            }

            DB::commit();
            
            \Log::info('Survey answers saved successfully', [
                'user_id' => auth()->id(),
                'survey_id' => $id_survey
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jawaban survey berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error saving survey answers:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id_survey)
    {
        try {
            $jawaban = JawabanSurvey::with(['survey', 'pertanyaan'])
                ->where([
                    'id_survey' => $id_survey,
                    'kode_user' => auth()->id()
                ])
                ->get();

            return view('survey.jawabansurvey.show', compact('jawaban'));
        } catch (\Exception $e) {
            Log::error('Error showing survey answers:', [
                'error' => $e->getMessage(),
                'survey_id' => $id_survey
            ]);

            toastr()->error('Terjadi kesalahan saat menampilkan jawaban');
            return redirect()->route('survey.isi');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JawabanSurvey $jawabanSurvey)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JawabanSurvey $jawabanSurvey)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JawabanSurvey $jawabanSurvey)
    {
        //
    }

    public function riwayat()
    {
        $riwayat = JawabanSurvey::with(['survey.user', 'pertanyaan'])
            ->where('kode_user', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('id_survey');

        return view('survey.jawabansurvey.riwayat', compact('riwayat'));
    }
}
