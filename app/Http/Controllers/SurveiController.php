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
    // Menampilkan halaman survei dengan 32 pertanyaan yang diacak urutannya
    public function index()
    {
        $pertanyaan = Pertanyaan::with('category')->inRandomOrder()->get();
        return view('survei.index', compact('pertanyaan'));
    }

    // Menyimpan jawaban survei, menghitung skor per kategori, dan menyimpan ke database
    public function store(Request $request)
    {
        // Validasi: harus ada 32 jawaban, masing-masing nilai 1-3
        $request->validate([
            'jawaban' => 'required|array|size:32',
            'jawaban.*' => 'integer|min:1|max:3'
        ]);

        $jawaban = $request->jawaban;
        $pertanyaanList = Pertanyaan::all();
        $scores = [];

        // Akumulasi skor per kategori berdasarkan jawaban
        foreach ($pertanyaanList as $q) {
            $catId = $q->category_id;
            $scores[$catId] = ($scores[$catId] ?? 0) + $jawaban[$q->id];
        }

        $userId = Auth::id();
        $savedIds = [];

        // Simpan skor untuk setiap kategori (8 baris)
        foreach ($scores as $catId => $skor) {
            $hasil = HasilSurvei::create([
                'user_id' => $userId,
                'category_id' => $catId,
                'total_skor' => $skor
            ]);
            $savedIds[] = $hasil->id;
        }

        // Redirect ke halaman hasil dengan membawa ID salah satu hasil (cukup satu)
        return redirect()->route('survei.result', $savedIds[0] ?? null);
    }

    // Menampilkan hasil rekomendasi survei
    public function result($id = null, AdzunaService $adzunaService)
    {
        // Jika tidak ada ID, ambil survei terbaru user
        if (!$id) {
            $latest = HasilSurvei::where('user_id', Auth::id())->latest()->first();
            if ($latest) {
                $id = $latest->id;
            } else {
                return redirect()->route('survei.index')->with('error', 'Belum ada survei.');
            }
        }

        // Ambil data survei berdasarkan ID
        $sample = HasilSurvei::find($id);
        if (!$sample) {
            return redirect()->route('profile')->with('error', 'Data tidak ditemukan.');
        }

        // Ambil semua baris dalam satu sesi (rentang waktu 5 detik)
        $sessionTime = $sample->created_at;
        $sessionSurveys = HasilSurvei::where('user_id', Auth::id())
            ->whereBetween('created_at', [
                $sessionTime->copy()->subSeconds(5),
                $sessionTime->copy()->addSeconds(5)
            ])
            ->with('category')
            ->get();

        // Cari kategori dengan skor tertinggi dalam sesi tersebut
        $topCategory = null;
        $topScore = 0;
        foreach ($sessionSurveys as $s) {
            if ($s->total_skor > $topScore) {
                $topScore = $s->total_skor;
                $topCategory = $s->category;
            }
        }

        // Deteksi apakah semua skor sama (tie)
        $allScores = $sessionSurveys->pluck('total_skor')->toArray();
        $isAllSame = count(array_unique($allScores)) === 1;
        $isLowInterest = false;
        $allHighInterest = false;

        if ($isAllSame) {
            // Jika semua skor rendah (≤6) -> minat rendah, jika tinggi (≥10) -> semua bidang cocok
            if ($topScore <= 6) {
                $isLowInterest = true;
            } elseif ($topScore >= 10) {
                $allHighInterest = true;
            }
        } else {
            // Jika tidak semua sama, deteksi minat rendah dengan threshold 7
            $minInterestThreshold = 7;
            $isLowInterest = ($topScore < $minInterestThreshold);
        }

        // Ambil rekomendasi karir (hanya jika tidak dalam kondisi semua tinggi)
        $rekomendasiKarir = $topCategory && !$allHighInterest ? PetunjukKarir::where('category_id', $topCategory->id)->get() : collect();
        $surveyDate = $sample->created_at;

        // Cari lowongan pekerjaan (hanya jika minat jelas dan tidak semua tinggi)
        $jobListings = [];
        if ($topCategory && !$isLowInterest && !$allHighInterest) {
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

        // Kirim data ke view
        return view('survei.result', compact(
            'topCategory',
            'rekomendasiKarir',
            'surveyDate',
            'jobListings',
            'isLowInterest',
            'allHighInterest',
            'topScore'
        ));
    }
}
