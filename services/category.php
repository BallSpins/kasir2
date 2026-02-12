<?php
require "./../connection.php";

function getCategories() {
  global $conn;

  $query = "SELECT id, name FROM categories WHERE id > 1";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC);
  }

  return false;
}

function getCategoryById($id) {
  global $conn;

  $query = "SELECT id, name FROM categories WHERE id > 1 AND id = {$id}";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC)[0];
  }

  return false;
}

function createCategory(array $data) {
  global $conn;

  $query = "INSERT INTO categories (name) VALUES (?)";
  $stmt = $conn->prepare($query);
  $stmt->bind_param(
    's',
    $data['name'],
  );

  if($stmt->execute()) {
    $inserted_id = $stmt->insert_id;
    $stmt->close();
    return $inserted_id;
  }

  return false;
}

function updateCategory(array $data) {
  global $conn;

  $query = "UPDATE categories SET name = ? WHERE id = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param(
    'si',
    $data['name'],
    $data['id'],
  );

  if($stmt->execute()) {
    $stmt->close();
    return true;
  }

  return false;
}

function deleteCategory(array $data) {
  global $conn;

  $query = "DELETE FROM categories WHERE id = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param(
    'i',
    $data['id'],
  );

  if($stmt->execute()) {
    $stmt->close();
    return true;
  }

  return false;
}