<?php
require "./../connection.php";

function getProducts($sku = "") {
  global $conn;
  $like = "";

  if ($sku) {
    $like = "WHERE sku LIKE '%{$sku}%'";
  }

  $query = "SELECT p.id, p.sku, p.name, p.price, p.stock, c.name AS category_name
            FROM products p
            LEFT JOIN categories c
            ON p.category_id = c.id
            $like";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC);
  } else {
    return false;
  }
}
 
function getProductById($id) {
  global $conn;

  $query = "SELECT p.id, p.name, p.price, p.stock, c.name AS category_name
            FROM products p
            LEFT JOIN categories c
            ON p.category_id = c.id
            WHERE p.id = {$id}";
  $result = $conn->query($query);
  if ($result) {
    return $result->fetch_all(MYSQLI_ASSOC)[0];
  } else {
    return false;
  }
}

function generateSKU($name) {
  $prefix = strtoupper(substr($name, 0, 3));
  $uniq = strtoupper(substr(uniqid(), -3));

  return $prefix . $uniq;
}

function createProduct(array $data) {
  global $conn;

  $data['category_id'] = $data['category_id'] ?? 1;
  $result = $conn->query("SELECT name FROM categories WHERE id = {$data['category_id']}");
  $name = $result->fetch_all(MYSQLI_ASSOC)[0]['name'];

  if ($name) {
    $data['sku'] = generateSKU($name);
  } else {
    $data['sku'] = generateSKU('GEN');
  }

  $query = "INSERT INTO products (name, price, stock, category_id, sku)
            VALUES (?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($query);
  $stmt->bind_param(
    'siiis',
    ...array_values($data)
  );

  if ($stmt->execute()) {
    $inserted_id = $stmt->insert_id;
    $stmt->close();
    return $inserted_id;
  } 

  return false;
}

function updateProduct(array $data) {
  global $conn;

  $query = "UPDATE products 
            SET name = ?, price = ?, stock = ?, category_id = ?
            WHERE id = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param(
    'siiii',
    $data['name'],
    $data['price'],
    $data['stock'],
    $data['category_id'],
    $data['id'],
  );

  if ($stmt->execute()) {
    $stmt->close();
    return true;
  } 

  return false;
}

function deleteProduct($id) {
  global $conn;

  $query = "DELETE FROM products WHERE id = {$id}";
  $result = $conn->query($query);
  if ($result) {
    return $conn->affected_rows;
  }

  return false;
}

function getStock($id) {
  global $conn;

  $query = "SELECT stock FROM products WHERE id = {$id}";
  $result = $conn->query($query);
  if ($result) {
    $stock = $result->fetch_all(MYSQLI_ASSOC)[0]['stock'];
    return $stock;
  }
}

function updateStock($id, $stock) {
  global $conn;

  $query = "UPDATE products SET stock = {$stock}
            WHERE id = {$id}";
  $result = $conn->query($query);
  if ($result) {
    return $conn->affected_rows;
  } else {
    return false;
  }
}