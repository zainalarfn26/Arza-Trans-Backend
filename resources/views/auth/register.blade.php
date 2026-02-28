<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar - ARZA_TRANS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 2rem 1rem;
    }
    .register-wrapper {
      width: 100%;
      max-width: 500px;
    }
    .register-card {
      background: white;
      padding: 3rem 2.5rem;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
    }
    .logo-section {
      text-align: center;
      margin-bottom: 2rem;
    }
    .logo-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }
    .logo-icon .material-symbols-rounded {
      font-size: 2.5rem;
      color: white;
    }
    .register-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #1a202c;
      margin-bottom: 0.5rem;
    }
    .register-subtitle {
      color: #718096;
      font-size: 0.95rem;
    }
    .form-label {
      font-weight: 600;
      color: #4a5568;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .form-label .material-symbols-rounded {
      font-size: 1.1rem;
      color: #667eea;
    }
    .form-control {
      border: 2px solid #e2e8f0;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
    }
    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .btn-register {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      padding: 0.875rem;
      border-radius: 10px;
      font-weight: 600;
      font-size: 1.05rem;
      transition: all 0.3s ease;
      margin-top: 1rem;
    }
    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    .footer-links {
      text-align: center;
      margin-top: 1.5rem;
    }
    .footer-links a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    .footer-links a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    .alert {
      border-radius: 10px;
      border: none;
    }
  </style>
</head>
<body>

  <div class="register-wrapper">
    <div class="register-card">
      <div class="logo-section">
        <div class="logo-icon">
          <span class="material-symbols-rounded">person_add</span>
        </div>
        <h3 class="register-title">Daftar Akun</h3>
        <p class="register-subtitle">Buat akun untuk menggunakan ARZA_TRANS</p>
      </div>

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
      @csrf

      <div class="mb-3">
        <label for="name" class="form-label">
          <span class="material-symbols-rounded">person</span>
          Nama Lengkap
        </label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama lengkap" required autofocus>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">
          <span class="material-symbols-rounded">mail</span>
          Email
        </label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">
          <span class="material-symbols-rounded">lock</span>
          Kata Sandi
        </label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
      </div>

      <div class="mb-3">
        <label for="password_confirmation" class="form-label">
          <span class="material-symbols-rounded">lock_reset</span>
          Konfirmasi Sandi
        </label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
      </div>

      <button type="submit" class="btn btn-register btn-primary w-100">
        <span class="material-symbols-rounded" style="vertical-align: middle; margin-right: 0.5rem;">how_to_reg</span>
        Daftar Sekarang
      </button>

      <div class="footer-links">
        <small>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></small>
      </div>
    </form>
  </div>
  </div>

</body>
</html>
