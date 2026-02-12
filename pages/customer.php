<?php 
  require "./../services/customer.php";

  session_start();

  if (!isset($_SESSION['login'])) {
    header('Location: ./../login.php');
    exit();
  }

  $customers = getCustomers();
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
    <div class="bg-gray-50 w-full h-[700px] rounded-md shadow-md p-8 flex flex-col">
      <h1 class="mb-10 text-3xl font-bold">Pelanggan</h1>

      <table class="w-full border">
        <tr class="bg-blue-400 text-white">
          <th class="px-4 py-2 border border-black">Nama</th>
          <th class="px-4 py-2 border border-black">No HP</th>
        </tr>

        <?php foreach ($customers as $c): ?>
          <tr class="text-center">
            <td class="px-4 py-2 border border-black"><?= $c['name'] ?></td>
            <td class="px-4 py-2 border border-black"><?= $c['phone_number'] ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </main>
</body>
</html>