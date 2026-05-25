<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilSurvei;
use App\Models\Category;
use App\Models\PetunjukKarir;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
	/**
	 * Menampilkan dashboard: kategori dominan (akumulasi skor) dan rekomendasi karir
	 */
	public function index()
	{
		$userId = Auth::id();

		// Ambil semua baris hasil survei user
		$data = HasilSurvei::where('user_id', $userId)->get();
		$totalSurvei = $data->count();

		$topCategory = null;
		$topCategoryName = null;
		$topCategoryDesc = null;
		$topKarir = [];

		if ($totalSurvei > 0) {
			// Hitung total skor per kategori (menjumlahkan semua skor dari setiap baris)
			$categoryScores = [];
			foreach ($data as $item) {
				$catId = $item->category_id;
				if (!isset($categoryScores[$catId])) {
					$categoryScores[$catId] = 0;
				}
				$categoryScores[$catId] += $item->total_skor;
			}

			if (!empty($categoryScores)) {
				// Cari kategori dengan total skor tertinggi
				$topCategoryId = array_keys($categoryScores, max($categoryScores))[0];
				$topCategory = Category::find($topCategoryId);
				$topCategoryName = $topCategory->nama_kategori ?? null;
				$topCategoryDesc = $topCategory->deskripsi ?? null;
				$topKarir = PetunjukKarir::where('category_id', $topCategoryId)->get();
			}
		}

		// Bagi rekomendasi karir menjadi 3 kiri dan 3 kanan untuk tampilan dua kolom
		$leftKarir = $topKarir->slice(0, 3);
		$rightKarir = $topKarir->slice(3, 3);

		if ($leftKarir->count() < 3 && $topKarir->count() > 0) {
			$leftKarir = $topKarir;
		}
		if ($rightKarir->count() < 3 && $topKarir->count() > 3) {
			$rightKarir = $topKarir->slice(3);
		}

		// Waktu survei terbaru
		$latestSurvey = HasilSurvei::where('user_id', $userId)
			->orderBy('created_at', 'desc')
			->first();

		return view('auth.dashboard', compact(
			'topCategoryName',
			'topCategoryDesc',
			'topKarir',
			'leftKarir',
			'rightKarir',
			'latestSurvey'
		));
	}

	/**
	 * Menampilkan profil: riwayat semua sesi survei dan kategori favorit (frekuensi tertinggi)
	 */
	public function profile()
	{
		$userId = Auth::id();
		$user = Auth::user();

		// Ambil semua data hasil survei + kategori (eager loading), urut terbaru ke lama
		$allSurveys = HasilSurvei::where('user_id', $userId)
			->with('category')
			->orderBy('created_at', 'desc')
			->get();

		// Kelompokkan per sesi berdasarkan timestamp (satu sesi = 8 baris dengan created_at sama)
		$surveyGroups = [];
		foreach ($allSurveys as $survey) {
			$dateKey = $survey->created_at->format('Y-m-d H:i:s');
			if (!isset($surveyGroups[$dateKey])) {
				$surveyGroups[$dateKey] = [
					'date' => $survey->created_at,
					'results' => []
				];
			}
			$surveyGroups[$dateKey]['results'][] = $survey;
		}

		$totalSurveys = count($surveyGroups); // Jumlah sesi survei

		// Hitung frekuensi kemunculan kategori sebagai skor tertinggi per sesi
		$categoryFrequency = [];
		foreach ($surveyGroups as $group) {
			$topScore = 0;
			$topCategoryId = null;
			foreach ($group['results'] as $result) {
				if ($result->total_skor > $topScore) {
					$topScore = $result->total_skor;
					$topCategoryId = $result->category_id;
				}
			}
			if ($topCategoryId) {
				if (!isset($categoryFrequency[$topCategoryId])) {
					$categoryFrequency[$topCategoryId] = 0;
				}
				$categoryFrequency[$topCategoryId]++;
			}
		}

		// Kategori favorit = yang frekuensinya paling tinggi
		$favoriteCategoryId = !empty($categoryFrequency) ? array_keys($categoryFrequency, max($categoryFrequency))[0] : null;
		$favoriteCategory = $favoriteCategoryId ? Category::find($favoriteCategoryId) : null;

		return view('auth.profile', compact('user', 'surveyGroups', 'totalSurveys', 'favoriteCategory'));
	}
}
