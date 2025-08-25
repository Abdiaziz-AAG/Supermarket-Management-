<?php
require_once __DIR__ . '/../config.php';

if (isset($_GET['get_settings'])) {
  $s = $pdo->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
  if (!$s) $s = ['shop_name'=>'Nasiye Shop','shop_location'=>'Zone-K Hodan, Mogadishu Somalia','currency'=>'USD','tax_percent'=>0];
  echo json_encode($s); exit;
}

if (isset($_POST['save_settings'])) {
  $stmt = $pdo->prepare("INSERT INTO settings (shop_name, shop_location, currency, tax_percent) VALUES (?,?,?,?)");
  $stmt->execute([$_POST['shop_name'], $_POST['shop_location'], $_POST['currency'], $_POST['tax_percent']]);
  echo 'OK'; exit;
}

$today = date('Y-m-d');
$month = date('Y-m');
$st = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=?");
$st->execute([$today]);
$sales_today = (float)$st->fetchColumn();

$st = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE_FORMAT(created_at,'%Y-%m')=?");
$st->execute([$month]);
$sales_month = (float)$st->fetchColumn();

$orders = (int)$pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$low_stock = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE stock <= threshold AND threshold > 0")->fetchColumn();

// last 7 days
$labels = []; $data = [];
for ($i=6; $i>=0; $i--) {
  $d = date('Y-m-d', strtotime("-$i day"));
  $labels[] = date('M d', strtotime($d));
  $st = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=?");
  $st->execute([$d]);
  $data[] = (float)$st->fetchColumn();
}

echo json_encode([
  'sales_today'=>$sales_today,
  'sales_today_formatted'=>number_format($sales_today,2),
  'sales_month'=>$sales_month,
  'sales_month_formatted'=>number_format($sales_month,2),
  'orders'=>$orders,
  'low_stock'=>$low_stock,
  'last7'=>['labels'=>$labels, 'data'=>$data]
]);
