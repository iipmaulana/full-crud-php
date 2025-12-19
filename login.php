<?php
session_start();
include 'config/app.php';

// check apakah tombol login ditekan
if (isset($_POST['login'])) {

  $username = mysqli_real_escape_string($db, $_POST['username']);
   $password = mysqli_real_escape_string($db, $_POST['password']);

   // check username
   $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");

   //jika ada usernya
   if (mysqli_num_rows($result) == 1) {

    //check passwordnya
    $hasil = mysqli_fetch_assoc($result);
    if (password_verify($password, $hasil['password'])) {

      # set session
      $_SESSION['login']  = true;
      $_SESSION['ide_akun']  = $hasil['ide_akun'];
      $_SESSION['nama']  = $hasil['nama'];
      $_SESSION['username']  = $hasil['username'];
      $_SESSION['email']  = $hasil['email'];
      $_SESSION['level']  = $hasil['level'];
    //jika login benar arahkan ke file index.php
      header("Location: index.php");
      exit;
      
    }
   }
   //jika tidak ada usernya/login salah
   $error = true;
}

?>

<!doctype html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.104.2">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
      /* Tambah untuk memutuskan form */
      body {

        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;

      }

      </style>
    <!-- Custom styles for this template -->
    <link href="assets/css/signin.css" rel="stylesheet">
  </head>
  <body class="text-center">
<main class="form-signin">
  <form action="" method="POST">
    <img class="mb-4" src="assets/img/bootstrap-logo.svg" alt="" width="72" height="57">
    <h1 class="h3 mb-3 fw-normal">Admin Login</h1>

    <?php if (isset($error)) : ?>
    <div class="alert alert-danger text-center">
      <b>Username/Password SALAH</b>
    </div>
    <?php endif; ?>
    <div class="form-floating">
      <input type="text" name="username" class="form-control" ide="floatingInput"
      placeholder="Username..." required>
      <label for="floatingInput">Username</label>
    </div>
    <div class="form-floating">
      <input type="password" name="password" class="form-control" ide="floatingPassword"
      placeholder="Password..." required>
      <label for="floatingPassword">Password</label>
    </div>

    <button class="w-100 btn btn-lg btn-primary" type="submit" name="login">Login</button>
    <p class="mt-5 mb-3 text-muted">&copy; Muba Teknologi <?= date('Y') ?></p>
  </form>
</main>

  </body>
</html>
