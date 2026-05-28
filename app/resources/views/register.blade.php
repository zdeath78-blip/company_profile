<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar — Dapur Nusantara</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

  <div class="register-wrapper">

    {{-- Brand --}}
    <div class="register-brand">
      <span class="register-brand-logo">Dapur <span>Nusantara</span></span>
      <p class="register-brand-tagline">Cita Rasa Asli Indonesia</p>
    </div>

    {{-- Card --}}
    <div class="register-card">
      <div class="register-card-decor"></div>

      <h2>Buat Akun Baru</h2>
      <p class="register-subtitle">Daftar dan nikmati pengalaman memesan yang mudah</p>

      <div class="register-divider"></div>

      {{-- Error messages --}}
      @if($errors->any())
        <div class="register-error">
          {{ $errors->first() }}
        </div>
      @endif

      {{-- Form --}}
      <form method="POST" action="/register">
        @csrf

        <div class="form-group">
          <label class="form-label" for="name">Nama Lengkap</label>
          <input
            type="text"
            id="name"
            name="name"
            placeholder="Masukkan nama lengkap Anda"
            value="{{ old('name') }}"
            autocomplete="name"
            required
          >
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="contoh@email.com"
            value="{{ old('email') }}"
            autocomplete="email"
            required
          >
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Minimal 8 karakter"
            autocomplete="new-password"
            required
          >
        </div>

        <div class="form-group">
          <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
          <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Ulangi password Anda"
            autocomplete="new-password"
            required
          >
        </div>

        <button type="submit">Daftar Sekarang</button>
      </form>

      {{-- Footer --}}
      <div class="register-footer">
        <div class="separator">atau</div>
        Sudah punya akun? <a href="/login">Masuk di sini</a>
      </div>

    </div>

  </div>

</body>
</html>
