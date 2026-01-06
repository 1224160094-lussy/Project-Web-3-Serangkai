<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Daftar | 3 Serangkai Catering</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-header text-center bg-success text-white">
          <h4>Daftar Akun</h4>
          <small>3 Serangkai Catering</small>
        </div>

        <div class="card-body">
          <form action="proses_register.php" method="POST">

            <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text" name="nama_lengkap" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success btn-block">
              Daftar
            </button>

            <div class="text-center mt-3">
              Sudah punya akun?  
              <a href="login.php">Login</a>
            </div>

          </form>
        </div>

      </div>
    </div>
  </div>
</div>

</body>
</html>
