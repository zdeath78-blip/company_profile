<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Dapur Nusantara</title>
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

  <div class="login-wrapper">

    {{-- Brand --}}
    <div class="login-brand">
      <span class="login-brand-logo">Dapur <span>Nusantara</span></span>
      <p class="login-brand-tagline">Cita Rasa Asli Indonesia</p>
    </div>

    {{-- Card --}}
    <div class="login-card" style="position: relative;">
      <div class="login-card-decor"></div>

      <h2>Selamat Datang</h2>
      <p class="login-subtitle">Masuk ke akun Anda untuk melanjutkan</p>

      <div class="login-divider"></div>

      {{-- Error message --}}
      @if($errors->any())
        <div class="login-error">
          {{ $errors->first() }}
        </div>
      @endif

      {{-- Form --}}
      <form method="POST" action="/login">
        @csrf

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
            placeholder="Masukkan password Anda"
            autocomplete="current-password"
            required
          >
        </div>

        <button type="submit">Masuk</button>
      </form>

      {{-- Footer --}}
      <div class="login-footer">
        <div class="separator">atau</div>
        Belum punya akun? <a href="/register">Daftar sekarang</a>
      </div>

    </div>

  </div>

</body>
</html>
