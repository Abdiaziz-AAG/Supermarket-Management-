<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD']==='GET') {
  $from = $_GET['from'] ?? '';
  $to = $_GET['to'] ?? '';
  $q = $_GET['q'] ?? '';
  $sql = "SELECT s.* FROM sales s WHERE 1 ";
  $pr = [];
  if ($from) { $sql .= "AND DATE(s.created_at) >= ? "; $pr[] = $from; }
  if ($to) { $sql .= "AND DATE(s.created_at) <= ? "; $pr[] = $to; }
  if ($q) { $sql .= "AND (s.invoice_no LIKE ? OR s.customer_name LIKE ?) "; $pr[]="%$q%"; $pr[]="%$q%"; }
  $sql .= "ORDER BY s.id DESC LIMIT 200";
  $st = $pdo->prepare($sql); $st->execute($pr);
  echo json_encode($st->fetchAll(PDO::FETCH_ASSOC)); exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $pdo->beginTransaction();
  try {
    $items = json_decode($_POST['items'] ?? '[]', true);
    if (!$items || !is_array($items)) throw new Exception('No items');
    $subtotal = 0;
    foreach ($items as $it) { $subtotal += floatval($it['price']) * intval($it['qty']); }
    $discount = floatval($_POST['discount'] ?? 0);
    $tax = floatval($_POST['tax'] ?? 0);
    $discAmount = $subtotal * ($discount/100);
    $total = ($subtotal - $discAmount) * (1 + $tax/100);

    // invoice no
    $invoice = 'INV' . date('ymdHis');

    $st = $pdo->prepare("INSERT INTO sales (invoice_no, customer_id, user_id, customer_name, subtotal, discount, tax, total, created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
    $st->execute([
      $invoice, null, $_SESSION['user_id'] ?? 1, $_POST['customer_name'] ?? null,
      $subtotal, $discAmount, $subtotal>0?($total-($subtotal-$discAmount)):0, $total
    ]);
    $sale_id = $pdo->lastInsertId();

    $sti = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, qty, unit_price, total) VALUES (?,?,?,?,?)");
    $upd = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id=?");

    foreach ($items as $it) {
      $qty = intval($it['qty']);
      $price = floatval($it['price']);
      $sti->execute([$sale_id, intval($it['id']), $qty, $price, $qty*$price]);
      $upd->execute([$qty, intval($it['id'])]);
    }

    $pdo->commit();
    echo json_encode(['success'=>true,'sale_id'=>$sale_id]); exit;
  } catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]); exit;
  }
}
