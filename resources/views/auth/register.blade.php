<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register - SkensaCareer</title>
	<link rel="stylesheet" href="{{ asset('css/style.css') }}">
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
		rel="stylesheet">
</head>

<body class="auth-page">
	<div class="auth-card">
		<div class="auth-header">
			<h2>Daftar <span>SkensaCareer</span></h2>
			<p>Buat akun baru untuk mulai survei</p>
		</div>

		@if ($errors->any())
		<div style="background:#ffe0e0; color:#e91e63; padding:12px; border-radius:12px; margin-bottom:20px;">
			@foreach ($errors->all() as $error)
			<p style="margin:0;">{{ $error }}</p>
			@endforeach
		</div>
		@endif

		<form method="POST" action="{{ route('register') }}">
			@csrf
			<div class="form-group">
				<label>Nama Lengkap</label>
				<input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" class="form-input" required>
			</div>
			<div class="form-group">
				<label>Password</label>
				<input type="password" name="password" class="form-input" required>
			</div>
			<div class="form-group">
				<label>Konfirmasi Password</label>
				<input type="password" name="password_confirmation" class="form-input" required>
			</div>
			<button type="submit" class="auth-btn">Daftar</button>
		</form>

		<div class="auth-footer">
			Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
		</div>
	</div>
</body>

</html>