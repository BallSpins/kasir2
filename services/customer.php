<?php
require "./../connection.php";

function createCustomer(array $data) {
  global $conn;

  $query = "INSERT INTO customers (name, phone_number) 
            VALUES ('{$data['cus_name']}', '{$data['cus_phone']}')";
  $result = $conn->query($query);
  if ($result) {
    return $conn->insert_id;
  } else {
    return false;
  }
}

function getCustomers() {
  global $conn;

  $query = "SELECT name, phone_number FROM customers";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC);
  } else {
    return false;
  }
}