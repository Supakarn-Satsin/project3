<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Responsive Login Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" 
        crossorigin="anonymous">
  <style>
    body {
      background: linear-gradient(to right, #fcd4dd, #fbc2eb); /* ชมพูอ่อน -> ชมพูอมม่วง */
      color: #333;
    }

    .login-card {
      background-color: #ffffff;
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .login-card h3 {
      color: #d63384; /* ชมพูบานเย็น */
    }

    .btn-primary {
      background: linear-gradient(to right, #f78fb3, #fbc2eb); /* ไล่เฉดชมพู */
      border: none;
      color: white;
    }

    .btn-primary:hover {
      background: linear-gradient(to right, #fbc2eb, #f78fb3); /* กลับด้าน gradient ตอน hover */
    }

    .form-control:focus {
      border-color: #f78fb3;
      box-shadow: 0 0 0 0.25rem rgba(247, 143, 179, 0.25);
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="row justify-content-center align-items-center vh-100">
      <div class="col-md-6 col-lg-5 col-xl-4">
        <div class="login-card">
          <h3 class="text-center mb-4">Login</h3>
          <form action="check_login.php" method="POST">
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="floatingInput" name="username" placeholder="username" required>
              <label for="floatingInput">Username</label>
            </div>
            <div class="form-floating mb-4">
              <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password" required>
              <label for="floatingPassword">Password</label>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Login</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" 
          integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" 
          crossorigin="anonymous">
  </script>
</body>

</html>
