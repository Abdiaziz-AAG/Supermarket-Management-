<?php
require_once __DIR__.'/config.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM sales WHERE id=?");
$stmt->execute([$id]);
$sale = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$sale){ die('Sale not found'); }
$items = $pdo->prepare("SELECT si.*, p.name, p.sku FROM sale_items si JOIN products p ON p.id=si.product_id WHERE sale_id=?");
$items->execute([$id]);
$items = $items->fetchAll(PDO::FETCH_ASSOC);

$shop = $pdo->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$shop_name = $shop['shop_name'] ?? 'Nasiye Shop';
$shop_loc = $shop['shop_location'] ?? 'Zone-K Hodan, Mogadishu Somalia';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Receipt #<?php echo htmlspecialchars($sale['invoice_no']); ?></title>
<style>
  body{ font-family: 'Courier New', monospace; }
  .receipt{ width:76mm; padding:8px; }
  .center{text-align:center;}
  .line{ border-top:1px dashed #999; margin:6px 0; }
  @media print {
    @page { size: 80mm auto; margin:3mm; }
  }
</style>
</head>
<body onload="window.print()">
<div class="receipt" id="receipt">
  <div class="center">
    <div><strong><?php echo htmlspecialchars($shop_name); ?></strong></div>
    <div style="font-size:12px;"><?php echo htmlspecialchars($shop_loc); ?></div>
  </div>
  <div style="font-size:12px;margin-top:6px;">
    Date: <?php echo htmlspecialchars($sale['created_at']); ?><br>
    Invoice: <?php echo htmlspecialchars($sale['invoice_no']); ?>
  </div>
  <div class="line"></div>
  <div style="font-size:12px;">
    <?php foreach($items as $it): ?>
      <div>
        <?php echo htmlspecialchars($it['name']); ?> x<?php echo intval($it['qty']); ?>
        <span style="float:right;"><?php echo number_format($it['total'],2); ?></span>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="line"></div>
  <div style="font-size:12px;">
    <div>Subtotal <span style="float:right;"><?php echo number_format($sale['subtotal'],2); ?></span></div>
    <div>Discount <span style="float:right;"><?php echo number_format($sale['discount'],2); ?></span></div>
    <div>Tax <span style="float:right;"><?php echo number_format($sale['tax'],2); ?></span></div>
    <div><strong>Total</strong> <span style="float:right;"><strong><?php echo number_format($sale['total'],2); ?></strong></span></div>
  </div>
  <div class="center" style="font-size:12px;margin-top:8px;color:#666;">Thank you!</div>
</div>
</body>
</html>
