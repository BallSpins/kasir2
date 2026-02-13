<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['data'])) {
  $filename = "data_export_" . date('Ymd') . ".xls";
  
  header("Content-Type: application/vnd.ms-excel");
  header("Content-Disposition: attachment; filename=\"$filename\"");

  $data = json_decode($_POST['data'], true);
  $columns = array_keys($data[0]);
  
  echo "<table border='1'>";
  echo "<tr>";
  foreach ($columns as $cell) {
    if ($cell == 'products') {
      continue;
    }
    echo "<td>" . htmlspecialchars($cell) . "</td>";
  }
  echo "</tr>";
  
  foreach ($data as $row) {
      echo "<tr>";
      foreach ($row as $key => $cell) {
        if ($key == 'products') {
          continue;
        }
        echo "<td>";
        // if ($key == 'products') {
        //   $products = json_decode($row, true);
        //   if (is_array($products)) {
        //     foreach ($products as $item) {
        //       echo 'Rp. ' + $item['price'] + ' - ' + $item['name'] + '<br>';
        //     }
        //   }
        // } else {
        //   }
        echo htmlspecialchars($cell);
        "</td>";
      }
      echo "</tr>";
  }
  echo "</table>";

  exit();
}

header('Location: ./pages/history.php');
exit();
