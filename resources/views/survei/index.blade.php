<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Survei Minat - SkensaCareer</title>
	<link rel="stylesheet" href="{{ asset('css/style.css') }}">
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
		rel="stylesheet">
	<script src="{{ asset('js/script.js') }}" defer></script>
</head>

<body>
	<nav>
		<div class="container nav-wrapper">
			<div class="logo">SKENSA<span>CAREER</span></div>
			<div class="nav-links">
				<a href="/">Beranda</a>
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

	<div class="survei-container">
		<div class="container">
			<div class="survei-header">
				<h2>Temukan Potensi Dirimu</h2>
				<p>Jawab pertanyaan berikut dengan jujur untuk mengetahui rekomendasi karir yang tepat untukmu.</p>
				<div class="progress-survei">
					<div class="progress-bar-survei">
						<div class="progress-fill-survei" id="progressFill"></div>
					</div>
					<div class="progress-text" id="progressText">0 dari 32 pertanyaan terjawab</div>
				</div>
			</div>

			<form method="POST" action="{{ route('survei.store') }}" id="surveiForm">
				@csrf
				@foreach($pertanyaan as $index => $q)
				<div class="question-card" data-id="{{ $q->id }}">
					<div class="question-number">Pertanyaan {{ $loop->iteration }} dari 32</div>
					<div class="question-text">{{ $q->teks_pertanyaan }}</div>
					<div class="question-options">
						<label class="option-btn" data-value="1">
							<input type="radio" name="jawaban[{{ $q->id }}]" value="1" required> Tidak
						</label>
						<label class="option-btn" data-value="2">
							<input type="radio" name="jawaban[{{ $q->id }}]" value="2"> Ragu
						</label>
						<label class="option-btn" data-value="3">
							<input type="radio" name="jawaban[{{ $q->id }}]" value="3"> Ya
						</label>
					</div>
				</div>
				@endforeach
				<div class="submit-wrapper">
					<button type="submit" class="submit-survei" id="submitBtn" disabled>Lihat Hasil Rekomendasi</button>
				</div>
			</form>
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