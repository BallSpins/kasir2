<?php

$conn = mysqli_connect('localhost', 'root', '', 'kasirlsp3');
$conn->query("SET time_zone = '+07:00'");

if (mysqli_connect_errno()) {
  echo mysqli_connect_error();
  exit;
}
