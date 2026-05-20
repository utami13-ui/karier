<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveiController;
use App\Models\Category;
use App\Models\HasilSurvei;

Route::get('/', function () {
    $categories = Category::all();

    $surveys = HasilSurvei::orderBy('created_at')->get();

    $sessionMap = [];
    foreach ($surveys as $s) {
        $key = $s->user_id . '|' . $s->created_at->format('Y-m-d H:i:s');
        if (!isset($sessionMap[$key])) {
            $sessionMap[$key] = [];
        }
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
        if ($topCat) {
            $topCategoriesPerSession[] = $topCat;
        }
    }

    $totalSessions = count($topCategoriesPerSession) ?: 1;
    $stats = [];
    foreach ($categories as $cat) {
        $count = count(array_keys($topCategoriesPerSession, $cat->id));
        $stats[$cat->id] = round($count / $totalSessions * 100);
    }

    return view('home', compact('categories', 'stats'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/survei', [SurveiController::class, 'index'])->name('survei.index');
    Route::post('/survei', [SurveiController::class, 'store'])->name('survei.store');
    Route::get('/survei/hasil/{id?}', [SurveiController::class, 'result'])->name('survei.result');
});
