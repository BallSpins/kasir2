<?php 
  require "./../services/transaction.php";

  session_start();

  if (!isset($_SESSION['login'])) {
    header('Location: ./../login.php');
    exit();
  }

  $transactions = getTransactions();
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
      <h1 class="mb-10 text-3xl font-bold">Histori Transaksi</h1>

      <form action="./../export.php" method="POST">
        <input type="hidden" name="data" value="<?= htmlspecialchars(json_encode($transactions)) ?>">
        <button type="submit">EXport</button>
      </form>

      <div class="max-h-[700px] overflow-y-auto">
        <table class="w-full border">
          <tr class="bg-blue-400 text-white">
            <th class="px-4 py-2 border border-black">ID</th>
            <th class="px-4 py-2 border border-black">Nama Pelanggan</th>
            <th class="px-4 py-2 border border-black">Total Harga</th>
            <th class="px-4 py-2 border border-black">Total Jumlah</th>
            <th class="px-4 py-2 border border-black">Tanggal pembelian</th>
          </tr>
  
          <?php foreach ($transactions as $c): ?>
            <tr class="text-center">
              <td class="px-4 py-2 border border-black"><?= $c['id'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $c['customer_name'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $c['total_price'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $c['total_qty'] ?></td>
              <td class="px-4 py-2 border border-black"><?= $c['created_at'] ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </main>
</body>
</html>