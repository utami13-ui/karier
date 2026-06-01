<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->title }} - SkensaCareer</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <nav>
        <div class="container nav-wrapper">
            <div class="logo">SKENSA<span>CAREER</span></div>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="{{ route('profile') }}">Profil</a>
                <a href="{{ route('survei.index') }}">Survei</a>
                <a href="/#lowongan">Lowongan Mitra</a>
                <div class="nav-auth">
                    @auth
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-login"
                            style="background:none; border:none; cursor:pointer;">Logout</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn-login">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-register">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="detail-container">
        <div class="container">
            <div class="detail-card">
                <div class="company-badge">{{ $job->company }}</div>
                <h1 class="job-title">{{ $job->title }}</h1>
                <div class="job-meta">
                    <span>Lokasi: {{ $job->location ?: 'Tidak disebutkan' }}</span>
                    <span>Kategori: {{ $job->category->nama_kategori ?? 'Umum' }}</span>
                </div>

                <div class="section-title-detail">Deskripsi Pekerjaan</div>
                <div class="job-description">
                    {!! nl2br(e($job->description)) !!}
                </div>

                @if($job->contact_info)
                <div class="section-title-detail">Informasi Kontak</div>
                <div class="job-description">
                    @php
                    $isPhone = preg_match('/^[\+\d\s\-\(\)]+$/', $job->contact_info);
                    if ($isPhone) {
                    $phoneNumber = preg_replace('/[^0-9+]/', '', $job->contact_info);
                    if (substr($phoneNumber, 0, 1) == '0') {
                    $phoneNumber = '62' . substr($phoneNumber, 1);
                    } elseif (substr($phoneNumber, 0, 1) == '+') {
                    $phoneNumber = substr($phoneNumber, 1);
                    }
                    $waLink = 'https://wa.me/' . $phoneNumber . '?text=Halo%20saya%20tertarik%20dengan%20lowongan%20' .
                    urlencode($job->title);
                    echo '<a href="' . $waLink . '" target="_blank" class="btn-contact-wa">Hubungi via WhatsApp</a>';
                    } else {
                    echo nl2br(e($job->contact_info));
                    }
                    @endphp
                </div>
                @endif

                <div style="text-align: center;">
                    <a href="/#lowongan" class="back-button">Kembali ke Daftar Lowongan</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3>SKENSA<span>CAREER</span></h3>
                    <p>Membantu siswa merancang masa depan sejak dini.</p>
                </div>
                <div class="footer-side-info">
                    <p><strong>Hubungi Kami</strong></p>
                    <p>SMK Negeri 1 Denpasar</p>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>