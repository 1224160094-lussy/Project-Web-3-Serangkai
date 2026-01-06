<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login | 3 Serangkai Catering</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    body {
      background: #f4f4f4;
    }
    .login-box {
      max-width: 400px;
      margin: 80px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .btn-login {
      background: #5cb85c;
      color: white;
    }
  </style>
</head>

<body>

<div class="login-box">
  <h4 class="text-center font-weight-bold mb-4">LOGIN</h4>

  <form method="post" action="cek_login.php">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-login btn-block">Masuk</button>
  </form>

  <div class="text-center mt-3">
    Belum punya akun? <a href="register.php">Daftar</a>
  </div>
</div>

</body>
</html>
