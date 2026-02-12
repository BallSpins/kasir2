<?php 
  session_start();

  if (!isset($_SESSION['login'])) {
    header('Location: ./../login.php');
    exit();
  }

  if (isset($_SESSION['alert'])) {
    echo '<script>';
    echo "alert('{$_SESSION['alert']}')";
    echo '</script>';

    unset($_SESSION['alert']);
  }

  require "./../services/transaction.php";
  require "./../services/customer.php";
  require "./../services/product.php";

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cus_id = createCustomer($_POST);

    if (!$cus_id) {
      $_SESSION['alert'] = "Gagal membuat data pelanggan!";
    }

    $items = json_decode($_POST['items'], true);
    $total_price = 0;
    $total_qty = 0;

    foreach ($items as $i) {
      $total_price += $i['subtotal'];
      $total_qty += $i['qty'];

      $productStock = getStock($i['id']);

      if (!$productStock) {
        $_SESSION['alert'] = "Gagal mengambil stok produk!";
      }

      $newStock = $productStock - $i['qty'];

      if (!updateStock($i['id'], $newStock)) {
        $_SESSION['alert'] = "Gagal merubah stock!";
      }
    }

    $transactionData = [
      'customer_id' => $cus_id,
      'items' => $_POST['items'],
      'total_price' => $total_price,
      'total_qty' => $total_qty,
    ];

    if(createTransaction($transactionData)) {
      $_SESSION['alert'] = 'Transaksi berhasil!';
    } else {
      $_SESSION['alert'] = 'Transaksi gagal!';
    }

    header("Location: transaction.php");
    exit;
  }

  $data = getProducts();

  // $data = [
  //   [
  //     "id" => 1,
  //     "name" => "pisang",
  //     "price" => 2000,
  //     "stock" => 20,
  //   ],
  // ]
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./../css/style.css">
  <style>
    @media print {
      .no-print, aside, button, input, label, select {
        display: none !important;
      }

      main {
        margin-left: 0 !important;
        padding: 0 !important;
        width: 100% !important;
      }
    }
  </style>
</head>
<body class="flex flex-row h-screen w-full bg-gray-200">
  <?php include "./../components/aside.php" ?>

  <main class="ml-64 w-full p-16">
    <div class="bg-gray-50 w-full h-fit rounded-md shadow-md p-8 flex flex-col">
      <h1 class="mb-10 text-3xl font-bold">Transaksi</h1>

      <form action="" id="form" method="POST" class="flex flex-col w-full gap-8">
        <input type="hidden" id="items" name="items">
        <div class="flex flex-row gap-8 w-full no-print">
          <label class="flex flex-col gap-4">
            Nama Pelanggan
            <input type="text" name="cus_name" id="cus_name" class="px-4 py-2 border-b border-gray-400">
          </label>
          
          <label class="flex flex-col gap-4">
            Nomor Pelanggan
            <input type="text" name="cus_phone" id="cus_phone" class="px-4 py-2 border-b border-gray-400">
          </label>
        </div>

        <div class="flex flex-row gap-8 w-full no-print">
          <select id="select" class="w-full border border-gray-400">
            <option value="" selected disabled>Pilih Barang</option>

            <?php foreach ($data as $p): ?>
              <?php 
                $disabled = '';
                if ($p['stock'] == 0) {
                  $disabled = 'disabled';
                }
              ?>

              <option 
                value="<?= $p['id'] ?>"
                data-price="<?= $p['price'] ?>" 
                data-name="<?= $p['name'] ?>" 
                data-stock="<?= $p['stock'] ?>" 
                <?= $disabled ?>
              >
                <?= $p['name'] ?> - Stock: <?= $p['stock'] ?>
              </option>
            <?php endforeach; ?>
          </select>

          <input type="number" id="itemQty" value="1" min="1" class="w-16 rounded text-center font-bold border border-gray-400">

          <button onclick="tambah()" type="button" class="bg-blue-500 rounded-md text-white px-4 py-2">Tambah</button>
        </div>

        <table class="w-full" id="table">
          <tr class="border-b border-black">
            <th>Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th class="no-print">Aksi</th>
          </tr>
        </table>

        <p class="text-2xl font-semibold">
          TOTAL: <span id="total" class="text-2xl font-bold"></span>
        </p>

        <input type="number" min="0" oninput="hitung_paid()" id="total_paid" name="total_paid" class="px-4 py-2 border-b border-gray-400">

        <p class="text-2xl font-semibold">
          KEMBALIAN: <span id="change" class="text-2xl font-bold"></span>
        </p>

        <button onclick="konfirmasi()" type="button" class="px-4 py-2 bg-green-500 rounded-md shadow-mw text-white font-semibold">Konfirmasi</button>
      </form>
    </div>
  </main>

  <script>
    let total = 0;
    let items= [];

    function toIDR(x) {
      return 'Rp ' + Number(x).toLocaleString('id-ID');
    }

    function hitung_paid() {
      let total_paid = document.getElementById('total_paid').value;
      document.getElementById('change').innerHTML = toIDR(total_paid - total);
    }

    function hitung() {
      items.forEach(i => {
        total += i.subtotal
      });

      document.getElementById('total').innerText = toIDR(total);
    }

    function tambah() {
      const table = document.getElementById('table');
      const select = document.getElementById('select');
      const opt = select.options[select.selectedIndex];
      const qty = document.getElementById('itemQty');

      if (!select.value) return alert("Pilih Barang!");

      let qtyInCart = 0;
      items.forEach(i => {
        if (i.id == select.value) {
          qtyInCart += parseInt(i.qty);
        }
      });

      if (parseInt(qty.value) + qtyInCart > opt.dataset.stock) {
        console.log(qty.value);
        console.log(qtyInCart);
        console.log(opt.dataset.stock);
        alert('Jumlah produk yang dibeli melebihi jumlah stock!');
        return;
      }

      const subtotal = opt.dataset.price * qty.value;

      const row = `
      <tr class="border-b border-black">
        <td class="px-4 py-6 font-semibold text-center">${opt.dataset.name}</td>
        <td class="px-4 py-6 font-semibold text-center">${toIDR(opt.dataset.price)}</td>
        <td class="px-4 py-6 font-semibold text-center">${qty.value}x</td>
        <td class="px-4 py-6 font-semibold text-center">${toIDR(subtotal)}</td>
        <td class="px-4 py-6 font-semibold text-center no-print">
          <button type="button" onclick="this.closest('tr').remove(); hitung();" class="text-red-400 no-print">x</button>
        </td>
      </tr>
      `;

      table.insertAdjacentHTML('beforeend', row);
      items.push({
        id: parseInt(select.value),
        name: opt.dataset.name,
        qty: parseInt(qty.value),
        price: parseInt(opt.dataset.price),
        subtotal: parseInt(subtotal),
      });
      select.value = "";
      qty.value = 1;
      hitung();

      console.log(items);
    }

    function konfirmasi() {
      const form = document.getElementById('form');
      const table = document.getElementById('table');
      const name = document.getElementById('cus_name').value;
      const phone = document.getElementById('cus_phone').value;

      if (isNaN(phone)) return alert("No HP harus angka!");

      if (!name) return alert("Nama pelanggan harus diisi!");
      if (table.children.length === 1) return alert("Belum ada barang yang ditambah!");

      document.getElementById('items').value = JSON.stringify(items);

      form.submit();
      window.print();
    }
  </script>
</body>
</html>