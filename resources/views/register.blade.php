<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Register | Mecha Learn</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
  <style>
    body {
      min-height: 100vh;
      background: #b31217;
      background: linear-gradient(135deg, #b31217 0%, #e52d27 100%);
      margin: 0;
      padding: 0;
      font-family: Arial;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .register-form-box {
      background: rgba(255, 0, 0, 0.35);
      border: 2px solid #fff;
      border-radius: 18px;
      padding: 40px 36px 32px 36px;
      width: 450px;
      max-width: 95vw;
      display: flex;
      flex-direction: column;
      justify-content: center;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    }
    .register-form-box h2 {
      color: #fff;
      font-weight: bold;
      margin-bottom: 28px;
      text-align: center;
      letter-spacing: 1px;
      font-size: 1.5rem;
    }
    .form-label {
      color: #fff;
      font-weight: 500;
      margin-bottom: 4px;
    }
    .form-control, .form-select {
      background: transparent;
      border: 2px solid #fff;
      color: #fff;
      border-radius: 8px;
      margin-bottom: 18px;
      font-size: 1rem;
      padding: 10px 14px;
    }
    .form-control::placeholder {
      color: #fff;
      opacity: 0.8;
    }
    .form-select option {
      color: #222;
    }
    .form-check-label {
      color: #fff;
      font-size: 0.95rem;
      margin-left: 6px;
    }
    .btn-yellow {
      background: #ffe259;
      color: #222;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      padding: 10px 0;
      transition: background 0.2s;
      width: 48%;
      font-size: 1rem;
      text-align: center;
    }
    .btn-yellow:hover {
      background: #ffd600;
      color: #000;
    }
    .btn-outline-yellow {
      background: #ffe259;
      color: #222;
      border: none;
      font-weight: 600;
      border-radius: 8px;
      padding: 10px 0;
      transition: background 0.2s;
      width: 48%;
      font-size: 1rem;
      text-align: center;
      text-decoration: none;
      display: inline-block;
    }
    .btn-outline-yellow:hover {
      background: #ffe600;
      color: #000;
    }
    .btn-group-custom {
      display: flex;
      gap: 4%;
      margin-top: 10px;
      justify-content: center;
    }
    @media (max-width: 500px) {
      .register-form-box {
        padding: 24px 8px 20px 8px;
        width: 98vw;
      }
      .btn-group-custom {
        flex-direction: column;
        gap: 10px;
      }
      .btn-yellow, .btn-outline-yellow {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="register-form-box">
    <h2>Daftar Akun<br>Mecha Learn</h2>
    <form action="{{ route('register') }}" method="POST" autocomplete="off">
      @csrf
      <label for="name" class="form-label">Nama Lengkap</label> <br>
      <input type="text" class="form-control" id="name" name="name" placeholder="Masukan Nama Lengkap" required autofocus> <br>
      <label for="email" class="form-label">Email</label> <br>
      <input type="email" class="form-control" id="email" name="email" placeholder="Masukan Email" required> <br>
      <label for="class_id" class="form-label">Kelas</label> <br>
      <select class="form-select" id="class_id" name="class_id" required> <br>
        <option value="" disabled selected>Pilih Kelas</option> 
        <option value="10">Kelas 10</option>
        <option value="11">Kelas 11</option>
        <option value="12">Kelas 12</option>
      </select> <br>
      <label for="password" class="form-label">Password</label> <br>
      <input type="password" class="form-control" id="password" name="password" placeholder="Masukan Password" required>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="privacy" required>
        <label class="form-check-label" for="privacy">saya setuju dengan ketentuan layanan dan kebijakan privasi</label>
      </div>
      <div class="btn-group-custom">
        <button type="submit" class="btn btn-yellow">Daftar</button>
        <a href="{{ route('login') }}" class="btn btn-outline-yellow">Sudah Punya Akun?Masuk</a>
      </div>
    </form>
  </div>
</body>
</html>