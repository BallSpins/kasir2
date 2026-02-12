<?php
require "./../connection.php";

function getAllTimeCustomers() {
  global $conn;

  $query = "SELECT COUNT(*) AS count FROM customers";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC)[0]['count'];
  } else {
    return false;
  }
}

function getThisMonthRevenue() {
  global $conn;

  $query = "SELECT SUM(total_price) AS sum FROM transactions
            WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
            AND YEAR(created_at) = YEAR(CURRENT_DATE())";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC)[0]['sum'];
  } else {
    return false;
  }
}

function getTodayRevenue() {
  global $conn;

  $query = "SELECT sum(total_price) AS sum FROM transactions
            WHERE DATE(created_at) = CURRENT_DATE()";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC)[0]['sum'];
  } else {
    return false;
  }
}

function getAllStock() {
  global $conn;

  $query = "SELECT SUM(stock) as sum FROM products";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC)[0]['sum'];
  } else {
    return false;
  }
}

function getThisMonthSoldStock() {
  global $conn;

  $query = "SELECT SUM(total_qty) AS sum FROM transactions
            WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
            AND YEAR(created_at) = YEAR(CURRENT_DATE())";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC)[0]['sum'];
  } else {
    return false;
  }
}