<?php
require "./../connection.php";

function createTransaction(array $data) {
  global $conn;

  $query = "INSERT INTO transactions (customer_id, products, total_price, total_qty, total_paid, change) 
            VALUES ({$data['customer_id']}, '{$data['items']}', {$data['total_price']}, {$data['total_qty']})";
  $result = $conn->query($query);
  if ($result) {
    return $conn->insert_id;
  } else {
    return false;
  }
}

function getTransactions() {
  global $conn;

  $query = "SELECT t.id, t.total_price, t.products, t.total_qty, t.created_at, t.total_paid, t.change, c.name AS customer_name
            FROM transactions t
            LEFT JOIN customers c
            ON t.customer_id = c.id";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC);
  } else {
    return false;
  }
}