<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkensaCareer | Masa Depan Terukur</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>
    <nav>
        <div class="container nav-wrapper">
            <div class="logo">SKENSA<span>CAREER</span></div>
            <div class="nav-links">
                <a href="#home">Beranda</a>
                <a href="#stats">Statistik</a>
                <a href="#survey">Survei</a>
                <div class="nav-auth">
                    @auth
                    <a href="{{ url('/profile') }}" class="btn-register">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-login"
                            style="background: none; border: none; cursor: pointer;">Logout</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn-login">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-register">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="container hero-grid">
            <div class="hero-text">
                <span class="tagline">Tentukan Arah Masa Depanmu</span>
                <h1>Rancang Karirmu <br><span>Jauh Lebih Berwarna</span></h1>
                <p>Temukan potensimu melalui analisis data minat. Kami membantu siswa SMK memetakan karir impian di
                    industri modern.</p>
                <div class="hero-btns">
                    <a href="{{ route('survei.index') }}" class="btn-main">Mulai Survei</a>
                    <a href="#stats" class="btn-outline">Lihat Statistik</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="images/skensaori.jpeg">
            </div>
        </div>
    </section>

    <section id="stats" class="stats">
        <div class="container">
            <div class="section-title">
                <h2>Tren Minat Siswa 2026</h2>
                <p>Distribusi minat bakat berdasarkan ribuan partisipan aktif di seluruh kategori bidang.</p>
            </div>
            <div class="stats-container">
                @forelse($categories as $category)
                <div class="career-card">
                    <div class="card-image">
                        <img src="{{ asset('images/' . $category->image_url) }}" alt="{{ $category->nama_kategori }}">
                    </div>
                    <div class="card-content">
                        <div class="card-header">
                            <span class="category-name">{{ $category->nama_kategori }}</span>
                            <span class="percentage-text">{{ $stats[$category->id] ?? 0 }}%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="--w: {{ $stats[$category->id] ?? 0 }}%;"></div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state">Belum ada kategori jurusan yang tersedia di database.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="survey" class="survey">
        <div class="container">
            <div class="survey-card">
                <div class="survey-flex">
                    <div class="survey-img-box">
                        <img src="https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=800&q=80"
                            alt="Take Survey">
                    </div>
                    <div class="survey-content">
                        <h2>Siap Mengetahui Potensimu?</h2>
                        <p>Hanya butuh beberapa menit untuk mendapatkan gambaran karier yang paling relevan dengan
                            kepribadian dan keahlianmu.</p>
                        <a href="{{ route('survei.index') }}" class="btn-main">MULAI ISI SURVEI</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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