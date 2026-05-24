<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdzunaService
{
	protected ?string $appId = null;
	protected ?string $apiKey = null;
	protected array $countryCodes = [];
	protected array $countryNames = [];

	public function __construct()
	{
		$this->appId = config('services.adzuna.app_id') ? (string) config('services.adzuna.app_id') : null;
		$this->apiKey = config('services.adzuna.api_key') ? (string) config('services.adzuna.api_key') : null;

		$this->countryCodes = ['gb', 'us'];
		$this->countryNames = [
			'gb' => 'UK',
			'us' => 'US'
		];
	}

	public function searchJobsWide(Category $category, int $resultsPerPage = 5): array
	{
		if (empty($this->appId) || empty($this->apiKey)) {
			Log::warning('Adzuna credentials missing - Skipping job search safely.');
			return [];
		}

		$simpleKeywordMap = [
			'Teknologi' => 'tech',
			'Seni & Kreatif' => 'design',
			'Bisnis & Manajemen' => 'business',
			'Kesehatan & Sosial' => 'healthcare',
			'Pariwisata & Kuliner' => 'hospitality',
			'Otomotif & Mesin' => 'automotive',
			'Energi & Pertambangan' => 'energy',
			'Kemaritiman' => 'maritime',
		];

		$keyword = $simpleKeywordMap[$category->nama_kategori] ?? 'job';

		foreach ($this->countryCodes as $countryCode) {
			$jobs = $this->searchInCountry($countryCode, $keyword, $resultsPerPage);
			if (!empty($jobs)) {
				Log::info('Jobs found in ' . $this->countryNames[$countryCode], [
					'category' => $category->nama_kategori,
					'count' => count($jobs)
				]);
				return $jobs;
			}
		}

		Log::warning('No jobs found for category', ['category' => $category->nama_kategori]);
		return [];
	}

	protected function searchInCountry(string $countryCode, string $keyword, int $resultsPerPage): array
	{
		$baseUrl = "https://api.adzuna.com/v1/api/jobs/{$countryCode}/search/1";

		try {
			$response = Http::timeout(15)->get($baseUrl, [
				'app_id' => $this->appId,
				'app_key' => $this->apiKey,
				'what' => $keyword,
				'results_per_page' => $resultsPerPage,
				'content-type' => 'application/json'
			]);

			if ($response->successful()) {
				$data = $response->json();
				$jobs = $data['results'] ?? [];
				Log::info("Adzuna search in {$countryCode}", ['count' => count($jobs)]);
				return $jobs;
			}

			Log::warning("Adzuna API error in {$countryCode}", ['status' => $response->status()]);
			return [];
		} catch (\Exception $e) {
			Log::error("Adzuna exception in {$countryCode}", ['message' => $e->getMessage()]);
			return [];
		}
	}
}