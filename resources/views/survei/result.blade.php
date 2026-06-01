<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Survei - SkensaCareer</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <nav>
        <div class="container nav-wrapper">
            <div class="logo">SKENSA<span>CAREER</span></div>
            <div class="nav-links">
                <a href="{{ route('profile') }}">Profil</a>
                <a href="{{ route('survei.index') }}" style="color:var(--primary);">Survei</a>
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

    <div class="result-modern">
        <div class="result-card">
            @if(isset($allHighInterest) && $allHighInterest)
            <div class="high-interest-card">
                <h2 class="high-interest-title">Anda Cocok dengan Semua Bidang</h2>
                <p class="high-interest-message">
                    Berdasarkan jawaban Anda, Anda memiliki minat yang tinggi di semua kategori. Ini menunjukkan bahwa
                    Anda memiliki potensi besar di berbagai bidang.
                    Jangan ragu untuk mengeksplorasi lebih lanjut bidang yang paling Anda sukai.
                </p>
                <div class="high-interest-tips">
                    <p><strong>Saran untuk Anda</strong></p>
                    <ul>
                        <li>Eksplorasi berbagai bidang melalui kursus online atau kegiatan ekstrakurikuler.</li>
                        <li>Konsultasikan dengan guru BK untuk menentukan prioritas karir.</li>
                        <li>Ikuti survei ini lagi untuk melihat perubahan minat Anda dari waktu ke waktu.</li>
                    </ul>
                </div>
                <div class="high-interest-actions">
                    <a href="{{ route('survei.index') }}" class="btn-primary">Survei Baru</a>
                    <a href="{{ route('profile') }}" class="btn-secondary">Ke Profil</a>
                </div>
            </div>
            @elseif(isset($isLowInterest) && $isLowInterest)
            <div class="low-interest-card">
                <h2 class="low-interest-title">Belum Ada Minat yang Jelas</h2>
                <p class="low-interest-message">
                    Berdasarkan jawaban Anda, sepertinya Anda belum memiliki ketertarikan yang spesifik
                    pada bidang tertentu. Jangan khawatir, ini adalah awal yang baik untuk mulai
                    mengeksplorasi berbagai kemungkinan.
                </p>
                <div class="low-interest-tips">
                    <p><strong>Saran untuk Anda</strong></p>
                    <ul>
                        <li>Coba renungkan kegiatan atau mata pelajaran apa yang paling Anda sukai.</li>
                        <li>Diskusikan dengan guru BK atau orang tua tentang potensi diri Anda.</li>
                        <li>Ikuti survei ini lagi dengan menjawab lebih jujur dan antusias.</li>
                        <li>Eksplorasi berbagai bidang melalui bacaan atau video inspiratif.</li>
                    </ul>
                </div>
                <div class="low-interest-actions">
                    <a href="{{ route('survei.index') }}" class="btn-retry">Ulangi Survei</a>
                    <a href="{{ route('profile') }}" class="btn-back">Ke Profil</a>
                </div>
            </div>
            @else
            <div class="badge">REKOMENDASI KARIR</div>
            <div class="category">{{ $topCategory->nama_kategori ?? 'Belum Ada Data' }}</div>
            <div class="desc">{{ $topCategory->deskripsi ?? 'Ikuti survei untuk mengetahui rekomendasi karirmu.' }}
            </div>

            <div class="tags">
                @forelse($rekomendasiKarir as $karir)
                <span class="tag">{{ $karir->nama_karir }}</span>
                @empty
                <span class="tag">-</span>
                @endforelse
            </div>

            @if(isset($surveyDate))
            <div class="date">Survei: {{ $surveyDate->format('d F Y H:i') }} WITA</div>
            @endif

            @if(!empty($jobListings) && count($jobListings) > 0)
            <div class="jobs-section">
                <div class="jobs-header">Lowongan Pekerjaan Terkait</div>
                @foreach($jobListings as $job)
                <div class="job-card">
                    <div class="job-title">{{ $job['title'] ?? 'Judul tidak tersedia' }}</div>
                    <div class="job-company">{{ $job['company']['display_name'] ?? 'Perusahaan tidak terdaftar' }}</div>
                    <div class="job-location">{{ $job['location']['display_name'] ?? 'Lokasi tidak disebutkan' }}</div>
                    <a href="{{ $job['redirect_url'] ?? '#' }}" target="_blank" class="job-link">Lamar Pekerjaan</a>
                </div>
                @endforeach
                <div class="jobs-footer">
                    Data lowongan disediakan oleh <a href="https://adzuna.com" target="_blank">Adzuna UK</a>
                </div>
            </div>
            @else
            <div class="empty-jobs">
                <p>Belum ada lowongan yang cocok untuk kategori "{{ $topCategory->nama_kategori ?? '' }}" saat ini.</p>
                <a href="https://www.adzuna.co.uk/search?q={{ urlencode($topCategory->nama_kategori ?? '') }}"
                    target="_blank">Cari langsung di Adzuna</a>
            </div>
            @endif

            <div class="actions">
                <a href="{{ route('survei.index') }}" class="btn-primary">Survei Baru</a>
                <a href="{{ route('profile') }}" class="btn-secondary">Kembali ke Profil</a>
            </div>
            @endif
        </div>
    </div>
</body>

</html>