<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveiController;
use App\Http\Controllers\PartnershipJobController;
use App\Models\Category;
use App\Models\HasilSurvei;
use App\Models\PartnershipJob;

// Halaman Home dengan filter lowongan
Route::get('/', function (Request $request) {
    $categories = Category::all();

    // Statistik (tidak berubah)
    $surveys = HasilSurvei::orderBy('created_at')->get();
    $sessionMap = [];
    foreach ($surveys as $s) {
        $key = $s->user_id . '|' . $s->created_at->format('Y-m-d H:i:s');
        if (!isset($sessionMap[$key])) $sessionMap[$key] = [];
        $sessionMap[$key][] = $s;
    }
    $topCategoriesPerSession = [];
    foreach ($sessionMap as $session) {
        $topCat = null;
        $topScore = 0;
        foreach ($session as $item) {
            if ($item->total_skor > $topScore) {
                $topScore = $item->total_skor;
                $topCat = $item->category_id;
            }
        }
        if ($topCat) $topCategoriesPerSession[] = $topCat;
    }
    $totalSessions = count($topCategoriesPerSession) ?: 1;
    $stats = [];
    foreach ($categories as $cat) {
        $count = count(array_keys($topCategoriesPerSession, $cat->id));
        $stats[$cat->id] = round($count / $totalSessions * 100);
    }

    // Filter lowongan mitra (PERBAIKAN: gunakan $query yang sudah difilter)
    $query = PartnershipJob::where('is_active', true)->with('category');
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }
    if ($request->filled('location')) {
        $query->where('location', 'like', '%' . $request->location . '%');
    }
    $jobs = $query->latest()->get(); // ← ambil semua hasil filter

    return view('home', compact('categories', 'stats', 'jobs'));
})->name('home');

// Rute Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute yang membutuhkan login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/survei', [SurveiController::class, 'index'])->name('survei.index');
    Route::post('/survei', [SurveiController::class, 'store'])->name('survei.store');
    Route::get('/survei/hasil/{id?}', [SurveiController::class, 'result'])->name('survei.result');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Rute untuk detail lowongan mitra
Route::get('/jobs/{id}', [PartnershipJobController::class, 'show'])->name('jobs.show');
