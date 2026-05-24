<?php

namespace App\Http\Controllers;

use App\Services\AdzunaService;
use Illuminate\Http\Request;
use App\Models\Pertanyaan;
use App\Models\HasilSurvei;
use App\Models\PetunjukKarir;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SurveiController extends Controller
{
    public function index()
    {
        $pertanyaan = Pertanyaan::with('category')->inRandomOrder()->get();
        return view('survei.index', compact('pertanyaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|array|size:32',
            'jawaban.*' => 'integer|min:1|max:3'
        ]);

        $jawaban = $request->jawaban;
        $pertanyaanList = Pertanyaan::all();
        $scores = [];

        foreach ($pertanyaanList as $q) {
            $catId = $q->category_id;
            $scores[$catId] = ($scores[$catId] ?? 0) + $jawaban[$q->id];
        }

        $userId = Auth::id();
        $savedIds = [];
        foreach ($scores as $catId => $skor) {
            $hasil = HasilSurvei::create([
                'user_id' => $userId,
                'category_id' => $catId,
                'total_skor' => $skor
            ]);
            $savedIds[] = $hasil->id;
        }

        return redirect()->route('survei.result', $savedIds[0] ?? null);
    }

    public function result($id = null, AdzunaService $adzunaService)
    {
        if (!$id) {
            $latest = HasilSurvei::where('user_id', Auth::id())->latest()->first();
            if ($latest) {
                $id = $latest->id;
            } else {
                return redirect()->route('survei.index')->with('error', 'Belum ada survei.');
            }
        }

        $sample = HasilSurvei::find($id);
        if (!$sample) {
            return redirect()->route('profile')->with('error', 'Data tidak ditemukan.');
        }

        $sessionTime = $sample->created_at;
        $sessionSurveys = HasilSurvei::where('user_id', Auth::id())
            ->whereBetween('created_at', [
                $sessionTime->copy()->subSeconds(5),
                $sessionTime->copy()->addSeconds(5)
            ])
            ->with('category')
            ->get();

        $topCategory = null;
        $topScore = 0;
        foreach ($sessionSurveys as $s) {
            if ($s->total_skor > $topScore) {
                $topScore = $s->total_skor;
                $topCategory = $s->category;
            }
        }

        // Deteksi skor rendah (minat tidak jelas)
        $minInterestThreshold = 7;
        $isLowInterest = ($topScore < $minInterestThreshold);

        $rekomendasiKarir = $topCategory ? PetunjukKarir::where('category_id', $topCategory->id)->get() : collect();
        $surveyDate = $sample->created_at;

        $jobListings = [];
        if ($topCategory && !$isLowInterest) {
            try {
                $jobListings = $adzunaService->searchJobsWide($topCategory, 5);
                Log::info('Adzuna job listings retrieved', [
                    'category' => $topCategory->nama_kategori,
                    'count' => count($jobListings)
                ]);
            } catch (\Exception $e) {
                Log::error('Adzuna error: ' . $e->getMessage());
            }
        }

        return view('survei.result', compact('topCategory', 'rekomendasiKarir', 'surveyDate', 'jobListings', 'isLowInterest', 'topScore'));
    }
}
