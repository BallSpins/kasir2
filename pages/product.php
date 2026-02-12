<?php 
  session_start();

  if (!isset($_SESSION['login'])) {
    header('Location: ./../login.php');
    exit();
  }

  require "./../services/product.php";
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
      if (createProduct($_POST)) {
        $_SESSION['alert'] = "Berhasil menambahkan produk";
      } else {
        $_SESSION['alert'] = "Gagal menambahkan produk";
      }
  
      header('Location: product.php');
      exit();
    }
  }

  if (isset($_GET['update'])) {
    // update post
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      if (updateProduct($_POST)) {
        $_SESSION['alert'] = "Berhasil memperbarui produk";
      } else {
        $_SESSION['alert'] = "Gagal memperbarui produk";
      }

      header('Location: product.php');
      exit();
    }

    // update get
    if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] == 'GET') {
      $product = getProductById($_GET['id']);
      if (!$product) {
        $_SESSION['alert'] = "Gagal mengambil data produk";

        header('Location: product.php');
        exit();
      }
    }
  }

  // delete
  if (isset($_GET['delete']) && isset($_GET['id'])) {
    if (deleteProduct($_GET['id'])) {
      $_SESSION['alert'] = "Berhasil menghapus produk";
    } else {
      $_SESSION['alert'] = "Gagal menghapus produk";
    }

    header('Location: product.php');
    exit();
  }

  if (isset($_GET['sku'])) {
    $products = getProducts($_GET['sku']);
  } else {
    $products = getProducts();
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
      <h1 class="mb-10 text-3xl font-bold">Produk</h1>

      <div class="flex flex-col gap-4 bg-gray-100 w-full rounded-md text-center">
        <?php 
          $title = "Buat Produk";
          $action = "create";

          if (isset($_GET['update'])) {
            $title = "Update Produk";
            $action = "update";
          }
        ?>

        <h2 class="font-bold text-xl"><?= $title ?></h2>

        <form action="product.php?<?= $action ?>" method="POST" class="mb-10 px-8 w-full flex flex-col gap-4 items-center">
          <?php if ($action == "update"): ?>
            <input type="hidden" name="id" value="<?= $product['id'] ?? "" ?>">
          <?php endif; ?>
          <div class="flex flex-row gap-16">
            <label class="flex flex-col gap-4">
              Nama Produk
              <input type="text" name="name" value="<?= $product['name'] ?? "" ?>" class="px-4 py-2 border-b border-gray-400" required>
            </label>
  
            <label class="flex flex-col gap-4">
              Harga Produk
              <input type="number" name="price" value="<?= $product['price'] ?? "" ?>" class="px-4 py-2 border-b border-gray-400" required>
            </label>
          </div>
  
          <div class="flex flex-row gap-16">
            <label class="flex flex-col gap-4">
              Stok Produk
              <input type="text" name="stock" value="<?= $product['stock'] ?? "" ?>" class="px-4 py-2 border-b border-gray-400" required>
            </label>
  
            <label class="flex flex-col gap-4">
              Kategori Produk
              <select name="category_id" class="px-4 py-2 border-b border-gray-400" required>
                <option value="" selected disabled>Pilih kategori produk</option>
                <?php foreach ($categories as $c): ?>
                  <?php 
                    $selected = "";
                    if ($c['name'] == $product['category_name']) {
                      $selected = "selected";
                    }  
                  ?>
                  <option value="<?= $c['id'] ?>" <?= $selected ?>><?= $c['name'] ?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>
  
          <button type="submit" class="px-4 py-2 bg-blue-500 rounded-lg text-white font-semibold">Simpan</button>
        </form>
      </div>

      <form class="w-full flex flex-row justify-end gap-4 my-8" method="GET">
        <input type="text" name="sku" class="px-4 py-2 border border-gray-400" placeholder="Search" value="<?= $_GET['sku'] ?? '' ?>">
        <a href="product.php"class="px-4 py-2 bg-red-500 text-white font-semibold">Clear</a>
        <button type="submit" class="px-4 py-2 bg-blue-500 text-white font-semibold">Search</button>
      </form>

      <div class="max-h-[700px] overflow-y-auto">
        <table class="w-full border">
          <tr class="bg-blue-400 text-white">
            <th class="px-4 py-2 border border-black">SKU</th>
            <th class="px-4 py-2 border border-black">Nama</th>
            <th class="px-4 py-2 border border-black">Harga</th>
            <th class="px-4 py-2 border border-black">Stok</th>
            <th class="px-4 py-2 border border-black">Kategori</th>
            <th class="px-4 py-2 border border-black">Aksi</th>
          </tr>
  
          <?php foreach ($products as $p): ?>
            <tr class="text-center">
              <td class="px-4 py-2 border border-black"><?= $p['sku'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $p['name'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $p['price'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $p['stock'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $p['category_name'] ?></td>
              <td class="px-4 py-2 border border-black flex flex-row gap-4">
                <a href="product.php?update&id=<?= $p['id'] ?>">Update</a>
                <a href="product.php?delete&id=<?= $p['id'] ?>">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </main>
</body>
</html>