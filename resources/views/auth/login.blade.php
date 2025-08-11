<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - ARZA_TRANS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #2b3e61;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-card {
      background: #fff;
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
      width: 100%;
      max-width: 420px;
    }
    .btn-primary {
      background-color: #2b3e61;
      border: none;
    }
    .btn-primary:hover {
      background-color: #1d2c45;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="text-center mb-4">
      <h3 class="fw-bold">Masuk ke ARZA_TRANS</h3>
      <p class="text-muted">Silakan login untuk melanjutkan</p>
    </div>

    @if(session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Kata Sandi</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3 form-check">
        <input type="checkbox" name="remember" id="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
        <label for="remember" class="form-check-label">Ingat saya</label>
      </div>

      <button type="submit" class="btn btn-primary w-100">Login</button>

      <div class="text-center mt-3">
        <small>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></small><br>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
        @endif
      </div>
    </form>
    <!-- Google Login -->
        <div class="text-center mt-3 mb-2">
        <span class="text-muted">atau</span>
        </div>

        <div class="d-grid mb-3">
        <a href="{{ url('auth/google') }}" class="btn btn-light border d-flex align-items-center justify-content-center gap-2 shadow-sm" style="border-radius: 0.5rem;">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" width="20" height="20">
            <span class="fw-semibold text-dark">Login dengan Google</span>
        </a>
        </div>
  </div>

</body>
</html>
