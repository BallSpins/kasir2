<?php 
  session_start();

  if (!isset($_SESSION['login'])) {
    header('Location: ./../login.php');
    exit();
  }

  require "./../services/category.php";

  $product = [];

  // alerting
  if (isset($_SESSION['alert'])) {
    echo '<script>';
    echo "alert('{$_SESSION['alert']}')";
    echo '</script>';
    unset($_SESSION['alert']);
  }

  // create
  if (isset($_GET['create'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      if (createCategory($_POST)) {
        $_SESSION['alert'] = "Berhasil menambahkan Kategori";
      } else {
        $_SESSION['alert'] = "Gagal menambahkan Kategori";
      }
  
      header('Location: category.php');
      exit();
    }
  }

  if (isset($_GET['update'])) {
    // update post
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      if (updateProduct($_POST)) {
        $_SESSION['alert'] = "Berhasil memperbarui Kategori";
      } else {
        $_SESSION['alert'] = "Gagal memperbarui Kategori";
      }

      header('Location: category.php');
      exit();
    }

    // update get
    if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] == 'GET') {
      $product = getProductById($_GET['id']);
      if (!$product) {
        $_SESSION['alert'] = "Gagal mengambil data Kategori";

        header('Location: category.php');
        exit();
      }
    }
  }

  // delete
  if (isset($_GET['delete']) && isset($_GET['id'])) {
    if (deleteProduct($_GET['id'])) {
      $_SESSION['alert'] = "Berhasil menghapus Kategori";
    } else {
      $_SESSION['alert'] = "Gagal menghapus Kategori";
    }

    header('Location: category.php');
    exit();
  }

  $categories = getCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./../css/style.css">
</head>
<body class="flex flex-row h-screen w-full bg-gray-200">
  <?php include "./../components/aside.php" ?>
  
  <main class="ml-64 w-full p-16">
    <div class="bg-gray-50 w-full rounded-md shadow-md p-8 flex flex-col">
      <h1 class="mb-10 text-3xl font-bold">Kategori</h1>

      <div class="flex flex-col gap-4 bg-gray-100 w-full rounded-md text-center">
        <?php 
          $title = "Buat Kategori";
          $action = "create";

          if (isset($_GET['update'])) {
            $title = "Update Kategori";
            $action = "update";
          }
        ?>

        <h2 class="font-bold text-xl"><?= $title ?></h2>

        <form action="category.php?<?= $action ?>" method="POST" class="mb-10 px-8 w-full flex flex-col gap-4 items-center">
          <?php if ($action == "update"): ?>
            <input type="hidden" name="id" value="<?= $product['id'] ?? "" ?>">
          <?php endif; ?>
          <label class="flex flex-col gap-4">
            Nama Kategori
            <input type="text" name="name" value="<?= $product['name'] ?? "" ?>" class="px-4 py-2 border-b border-gray-400" required>
          </label>
  
          <button type="submit" class="px-4 py-2 bg-blue-500 rounded-lg text-white font-semibold">Simpan</button>
        </form>
      </div>

      <div class="max-h-[700px] overflow-y-auto">
        <table class="w-full border">
          <tr class="bg-blue-400 text-white">
            <th class="px-4 py-2 border border-black">ID</th>
            <th class="px-4 py-2 border border-black">Nama</th>
            <th class="px-4 py-2 border border-black">Aksi</th>
          </tr>
  
          <?php foreach ($categories as $c): ?>
            <tr class="text-center">
              <td class="px-4 py-2 border border-black"><?= $c['id'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $c['name'] ?></td>
              <td class="px-4 py-2 border border-black flex flex-row gap-4">
                <a href="category.php?update&id=<?= $c['id'] ?>">Update</a>
                <a href="category.php?delete&id=<?= $c['id'] ?>">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </main>
</body>
</html>