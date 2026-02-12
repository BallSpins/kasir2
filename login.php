<?php 
  require "./services/admin.php";

  session_start();

  if (isset($_SESSION['alert'])) {
    echo '<script>';
    echo "alert('{$_SESSION['alert']}')";
    echo '</script>';

    unset($_SESSION['alert']);
  }

  if (isset($_SESSION['login'])) {
    header('Location: ./pages/dashboard.php');
    exit();
  }

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (login($_POST)) {
      $_SESSION['alert'] = "Berhasil login";
      $_SESSION['login'] = true;
      header('Location: ./pages/dashboard.php');
      exit();
    } else {
      $_SESSION['alert'] = "Gagal login, username atau password salah";
      header('Location: login.php');
      exit();
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./css/style.css">
</head>
<body class="w-full flex justify-center items-center">
  <form action="" method="POST" class="w-64 flex flex-col rounded-md shadow-lg px-8 py-4 gapy-10">
    <h1 class="text-4xl font-bold text-center">Login</h1>
    <label class="flex flex-col gap-4">
      username
      <input type="text" name="username" class="px-4 py-2 border-b border-gray-400">
    </label>

    <label class="flex flex-col gap-4">
      password
      <input type="password" name="password" class="px-4 py-2 border-b border-gray-400">
    </label>

    <button type="submit" class="px-4 py-2 bg-blue-500 text-white font-bold">Login</button>
  </form>
</body>
</html>