<?php

namespace App\Http\Controllers;

use App\Models\HasilSurvei;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
	/**
	 * Menampilkan halaman profil pengguna dengan riwayat survei
	 */
	public function index()
	{
		$user = Auth::user();
		$allSurveys = HasilSurvei::where('user_id', $user->id)
			->with('category')
			->orderBy('created_at', 'desc')
			->get();

		$surveyHistory = [];
		foreach ($allSurveys as $survey) {
			$key = $survey->created_at->format('Y-m-d H:i:s');
			if (!isset($surveyHistory[$key])) {
				$surveyHistory[$key] = [
					'id'       => $survey->id,
					'datetime' => $survey->created_at,
					'results'  => []
				];
			}
			$surveyHistory[$key]['results'][] = $survey;
		}

		foreach ($surveyHistory as &$session) {
			$topScore = 0;
			$topCategory = null;
			foreach ($session['results'] as $result) {
				if ($result->total_skor > $topScore) {
					$topScore = $result->total_skor;
					$topCategory = $result->category;
				}
			}
			$session['top_category'] = $topCategory;
		}

		$surveyHistory = array_values($surveyHistory);
		$latestSurvey = $surveyHistory[0] ?? null;

		return view('profile', compact('user', 'surveyHistory', 'latestSurvey'));
	}
}
