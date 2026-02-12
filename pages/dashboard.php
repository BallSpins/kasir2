<?php 
  require "./../services/dashboard.php";

  session_start();
  if (!isset($_SESSION['login'])) {
    header('Location: ./../login.php');
    exit();
  }

  $allTimeCustomer = getAllTimeCustomers();
  $thisMonthRevenue = getThisMonthRevenue();
  $todayRevenue = getTodayRevenue();
  $allStock = getAllStock();
  $thisMonthSoldStock = getThisMonthSoldStock();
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
      <h1 class="mb-10 text-3xl font-bold">Dashboard</h1>

      <div class="w-full flex flex-row flex-wrap gap-16 justify-center">
        
        <div class="w-[25rem] h-[200px] bg-white shadow-lg p-8 border-l-5 border-green-400 rounded-md flex flex-col">
          <h1 class="text-xl font-bold">Total Seluruh Pelanggan</h1>
          <span class="text-7xl font-bold text-gray-400"><?= $allTimeCustomer ?></span>
        </div>

        <div class="w-[25rem] h-[200px] bg-white shadow-lg p-8 border-l-5 border-green-400 rounded-md flex flex-col">
          <h1 class="text-xl font-bold">Pendapatan Hari Ini</h1>
          <span class="text-xl font-bold">
            Rp
            <span class="text-5xl font-bold text-gray-400"><?= $thisMonthRevenue ?></span>
          </span>
        </div>
        
        <div class="w-[25rem] h-[200px] bg-white shadow-lg p-8 border-l-5 border-green-400 rounded-md flex flex-col">
          <h1 class="text-xl font-bold">Pendapatan Hari Ini</h1>
          <span class="text-xl font-bold">
            Rp
            <span class="text-5xl font-bold text-gray-400"><?= $todayRevenue ?></span>
          </span>
        </div>

        <div class="w-[25rem] h-[200px] bg-white shadow-lg p-8 border-l-5 border-green-400 rounded-md flex flex-col">
          <h1 class="text-xl font-bold">Total Stock Siap Dijual</h1>
          <span class="text-7xl font-bold text-gray-400"><?= $allStock ?></span>
        </div>

        <div class="w-[25rem] h-[200px] bg-white shadow-lg p-8 border-l-5 border-green-400 rounded-md flex flex-col">
          <h1 class="text-xl font-bold">Stok Terjual Bulan Ini</h1>
          <span class="text-7xl font-bold text-gray-400"><?= $thisMonthSoldStock ?></span>
        </div>
      </div>
    </div>
  </main>
</body>
</html>