<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SkensaCareer</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <nav>
        <div class="container nav-wrapper">
            <div class="logo">SKENSA<span>CAREER</span></div>
            <div class="nav-links">
                <a href="{{ route('profile') }}" style="color:var(--primary);">Profil</a>
                <a href="{{ route('survei.index') }}">Survei</a>
                <a href="/#lowongan">Lowongan Mitra</a>
                <div class="nav-auth">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-login"
                            style="background:none; border:none; cursor:pointer;">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="profil-modern">
        <div class="profil-card">
            <div class="profil-sidebar">
                <div class="profil-name">{{ $user->name }}</div>
                <div class="profil-email">{{ $user->email }}</div>
                <a href="{{ route('survei.index') }}" class="btn-survey">Mulai Survei Baru</a>
                <div class="stat-mini">
                    <div class="stat-item">
                        <div class="stat-number">{{ count($surveyHistory) }}</div>
                        <div style="font-size:0.7rem;">Total Survei</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ $latestSurvey['top_category']->nama_kategori ?? '-' }}</div>
                        <div style="font-size:0.7rem;">Kategori Terbaru</div>
                    </div>
                </div>
            </div>
            <div class="profil-main">
                <div class="section-title">Riwayat Survei</div>
                <div class="history-list">
                    @forelse($surveyHistory as $history)
                    <div class="history-item">
                        <div>
                            <div class="history-date">{{ $history['datetime']->format('d M Y') }}</div>
                            <div class="history-time">{{ $history['datetime']->format('H:i') }} WITA</div>
                        </div>
                        <a href="{{ route('survei.result', $history['id']) }}" class="btn-detail">Lihat Detail</a>
                    </div>
                    @empty
                    <p style="color:#94a3b8;">Belum ada riwayat survei</p>
                    @endforelse
                </div>

                <div class="section-title">Hasil Survei Terbaru</div>
                @if($latestSurvey)
                <div class="latest-card">
                    <div class="latest-category">{{ $latestSurvey['top_category']->nama_kategori ?? '-' }}</div>
                    <p style="margin:8px 0;">{{ $latestSurvey['top_category']->deskripsi ?? '' }}</p>
                    <a href="{{ route('survei.result', $latestSurvey['id']) }}" class="btn-detail"
                        style="background:#2daa9e;">Lihat Detail</a>
                </div>
                @else
                <p style="color:#94a3b8;">Belum ada hasil survei</p>
                @endif
            </div>
        </div>
    </div>
</body>

</html>