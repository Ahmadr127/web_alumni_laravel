<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Survey;
use App\PertanyaanSurvey;
use App\OpsiJawabanSurvey;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\JawabanSurvey;
use App\Setup;
use App\Menu;

class SurveyController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $menus = Menu::where('parent_id', '=', 0)->get();
            view()->share('menu', $menus);
            return $next($request);
        });
    }

    public function index()
    {
        $surveys = Survey::with('user')->get();
        return view('survey.index', compact('surveys'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'min:4', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,aktif,selesai'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $survey = Survey::findOrFail($id);
            $survey->update([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'status' => $request->status,
            ]);

            toastr()->success('Survey berhasil diperbarui', 'Sukses');
            return redirect()->route('survey.index');
        } catch (\Exception $e) {
            toastr()->error('Terjadi kesalahan saat memperbarui survey');
            return back()->withInput();
        }
    }

    public function destroy($id)
    {
        \DB::beginTransaction();
        
        try {
        $survey = Survey::findOrFail($id);
            
            // Log untuk debugging
            \Log::info('Attempting to delete survey:', ['id' => $id]);
            
            // Hapus jawaban survey
            $deletedJawaban = \DB::table('tbl_jawaban_survey')
                ->where('id_survey', $id)
                ->delete();
            \Log::info('Deleted jawaban:', ['count' => $deletedJawaban]);
            
            // Hapus pertanyaan survey
            $deletedPertanyaan = PertanyaanSurvey::where('id_survey', $id)->delete();
            \Log::info('Deleted pertanyaan:', ['count' => $deletedPertanyaan]);
            
            // Hapus survey
        $survey->delete();
            \Log::info('Survey deleted successfully');
            
            \DB::commit();
            
            if (request()->ajax()) {
                return response()->json(['success' => true]);
            }
            
            toastr()->success('Survey berhasil dihapus');
            return redirect()->route('survey.index');
            
        } catch (\Exception $e) {
            \DB::rollback();
            \Log::error('Error deleting survey:', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus survey'
                ], 500);
            }
            
            toastr()->error('Gagal menghapus survey');
        return redirect()->route('survey.index');
        }
    }

    public function create()
    {
        return view('survey.create');
    }

    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,aktif,selesai',
        ]);

        try {
            $survey = Survey::create([
                'kode_user' => auth()->user()->id,
                'judul' => $validatedData['judul'],
                'deskripsi' => $validatedData['deskripsi'],
                'status' => $validatedData['status'],
            ]);

            // Set session untuk menampilkan form pertanyaan
            session([
                'survey_created' => true,
                'id_survey' => $survey->id_survey,
                'survey_data' => $validatedData
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Survey berhasil ditambahkan.',
                    'id_survey' => $survey->id_survey
                ]);
            }

            toastr()->success('Survey berhasil ditambahkan');
            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error('Error saat menyimpan survey: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan survey.'
                ], 500);
            }
            toastr()->error('Terjadi kesalahan saat menyimpan survey.');
            return redirect()->back()->withInput();
        } 
    }

    public function edit($id)
    {
        try {
        $survey = Survey::findOrFail($id);
            $pertanyaans = PertanyaanSurvey::where('id_survey', $id)
                ->active()
                ->get()
                ->map(function($pertanyaan) {
                    // Debug log untuk melihat data mentah
                    \Log::info('Processing pertanyaan:', [
                        'id' => $pertanyaan->id_pertanyaan,
                        'raw_pilihan_ganda' => $pertanyaan->getRawOriginal('pilihan_ganda'),
                        'processed_pilihan_ganda' => $pertanyaan->pilihan_ganda
                    ]);

                    return [
                        'id' => $pertanyaan->id_pertanyaan,
                        'text' => $pertanyaan->teks_pertanyaan,
                        'type' => $pertanyaan->tipe,
                        'options' => $pertanyaan->tipe === 'pilihan_ganda' ? 
                            (is_array($pertanyaan->pilihan_ganda) ? $pertanyaan->pilihan_ganda : []) : []
                    ];
                });

            return view('survey.edit', compact('survey', 'pertanyaans'));
        } catch (\Exception $e) {
            \Log::error('Error in edit survey:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data');
        }
    }

    public function getQuestions($id)
    {
        try {
            $pertanyaans = PertanyaanSurvey::where('id_survey', $id)
                ->whereNull('deleted_at')
                ->get()
                ->map(function($pertanyaan) {
                    return [
                        'id_pertanyaan' => $pertanyaan->id_pertanyaan,
                        'teks_pertanyaan' => $pertanyaan->teks_pertanyaan,
                        'tipe' => $pertanyaan->tipe,
                        'pilihan_ganda' => $pertanyaan->getPilihanGandaAttribute($pertanyaan->pilihan_ganda)
                    ];
                });

            \Log::info('Fetched questions:', ['data' => $pertanyaans->toArray()]);
            
            return response()->json($pertanyaans);
        } catch (\Exception $e) {
            \Log::error('Error getting questions:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Failed to load questions'], 500);
        }
    }

    public function isiSurvey()
    {
        // Ambil ID survey yang sudah dijawab oleh user
        $answeredSurveyIds = JawabanSurvey::where('kode_user', auth()->id())
            ->pluck('id_survey')
            ->toArray();

        // Ambil survey yang aktif dan belum dijawab
        $surveys = Survey::with(['user', 'pertanyaan'])
            ->where('status', 'aktif')
            ->whereNotIn('id_survey', $answeredSurveyIds)
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('survey.jawabansurvey.index', compact('surveys'));
    }

    public function showIsiSurvey($id)
    {
        try {
            $survey = Survey::with(['pertanyaan' => function($query) {
                $query->whereNull('deleted_at');
            }, 'user'])->findOrFail($id);

            \Log::info('Loading survey:', [
                'id' => $id,
                'questions_count' => $survey->pertanyaan->count(),
                'survey_status' => $survey->status
            ]);

            if ($survey->status !== 'aktif') {
                toastr()->warning('Survey ini tidak dapat diakses karena tidak aktif');
                return redirect()->route('survey.isi');
            }

            return view('survey.jawabansurvey.isi', compact('survey'));
            
        } catch (\Exception $e) {
            \Log::error('Error loading survey:', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            toastr()->error('Terjadi kesalahan saat memuat survey');
            return redirect()->route('survey.isi');
        }
    }

    public function submitJawaban(Request $request, $id)
    {
        // Validasi dan simpan jawaban
    }

    public function riwayatSurvey()
    {
        $riwayat = JawabanSurvey::with('survey')
            ->where('kode_user', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('id_survey');
        
        return view('survey.jawabansurvey.riwayat', compact('riwayat'));
    }

    public function hasilSurvey()
    {
        $surveys = Survey::withCount('jawaban')->get();
        return view('survey.hasil', compact('surveys'));
    }

    public function detailHasilSurvey($id)
    {
        $survey = Survey::with(['pertanyaan', 'jawaban'])->findOrFail($id);
        return view('survey.hasil.detail', compact('survey'));
    }

    public function exportHasilSurvey($id)
    {
        // Logic untuk export hasil survey
    }

    public function detailJson($id)
    {
        try {
            $survey = Survey::with(['user', 'pertanyaan', 'jawaban.user', 'jawaban.pertanyaan'])
                ->findOrFail($id);

            $jawaban = $survey->jawaban->groupBy('kode_user')->map(function($userJawaban) {
                $firstJawaban = $userJawaban->first();
                return [
                    'id' => $firstJawaban->id_jawaban,
                    'user' => [
                        'name' => optional($firstJawaban->user)->name ?? 'User tidak ditemukan',
                        'email' => optional($firstJawaban->user)->email ?? '-'
                    ],
                    'created_at' => $firstJawaban->created_at,
                    'pertanyaan' => $userJawaban->map(function($jawaban) {
                        return [
                            'id' => $jawaban->id_pertanyaan,
                            'teks_pertanyaan' => optional($jawaban->pertanyaan)->teks_pertanyaan ?? 'Pertanyaan tidak ditemukan',
                            'jawaban' => $jawaban->jawaban_text ?? '-'
                        ];
                    })->values()
                ];
            })->values();

            return response()->json([
                'survey' => [
                    'id_survey' => $survey->id_survey,
                    'judul' => $survey->judul,
                    'deskripsi' => $survey->deskripsi ?? 'Tidak ada deskripsi',
                    'status' => ucfirst($survey->status),
                    'created_at' => $survey->created_at,
                    'user' => [
                        'name' => optional($survey->user)->name ?? 'Admin'
                    ]
                ],
                'total_responden' => $jawaban->count(),
                'jawaban' => $jawaban
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in detailJson:', [
                'survey_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showPublicSurveys()
    {
        $surveys = Survey::where('status', 'aktif')
            ->with(['jawaban'])
            ->orderBy('created_at', 'desc')
            ->get();

        $setup = Setup::first(); // Pastikan model Setup sudah ada

        return view('publik.survei', compact('surveys', 'setup'));
    }
}
