<?php
require "./connection.php";

function login(array $data) {
  global $conn;

  $query = "SELECT username, password FROM admin WHERE username = '{$data['username']}'";
  $result = $conn->query($query);
  if ($result) {
    $user = $result->fetch_all(MYSQLI_ASSOC)[0];

    if (!$user) return false;

    if ($data['password'] == $user['password']) {
      return true;
    }
  } else {
    return false;
  }
}