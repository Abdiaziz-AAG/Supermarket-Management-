<?php
require_once __DIR__ . '/../config.php';

// GET list or one
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([intval($_GET['id'])]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC)); exit;
  }
  $q = trim($_GET['q'] ?? '');
  $cat = trim($_GET['cat'] ?? '');
  $stock = trim($_GET['stock'] ?? '');

  $sql = "SELECT * FROM products WHERE 1 ";
  $params = [];
  if ($q !== '') {
    $sql .= "AND (name LIKE ? OR sku LIKE ?) ";
    $params[] = "%$q%"; $params[] = "%$q%";
  }
  if ($cat !== '') { $sql .= "AND category LIKE ? "; $params[] = "%$cat%"; }
  if ($stock === 'in') { $sql .= "AND stock > 0 "; }
  if ($stock === 'out') { $sql .= "AND stock <= 0 "; }
  $sql .= "ORDER BY id DESC LIMIT 200";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); exit;
}

// POST create/update/delete
if (isset($_POST['delete'])) {
  $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
  $stmt->execute([intval($_POST['delete'])]);
  echo 'OK'; exit;
}

$id = intval($_POST['id'] ?? 0);
$data = [
  'sku'=> $_POST['sku'] ?? '',
  'name'=> $_POST['name'] ?? '',
  'category'=> $_POST['category'] ?? null,
  'price'=> $_POST['price'] ?? 0,
  'cost'=> $_POST['cost'] ?? 0,
  'stock'=> $_POST['stock'] ?? 0,
  'threshold'=> $_POST['threshold'] ?? 0,
];

if ($id > 0) {
  $stmt = $pdo->prepare("UPDATE products SET sku=:sku,name=:name,category=:category,price=:price,cost=:cost,stock=:stock,threshold=:threshold WHERE id=:id");
  $data['id']=$id;
  $stmt->execute($data);
  echo 'OK'; exit;
} else {
  $stmt = $pdo->prepare("INSERT INTO products (sku,name,category,price,cost,stock,threshold) VALUES (:sku,:name,:category,:price,:cost,:stock,:threshold)");
  $stmt->execute($data);
  echo 'OK'; exit;
}
