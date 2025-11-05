<?php
// Very simple payment flow stub - in production replace with M-Pesa Daraja integration.
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
  header("Location: index.php"); exit;
}
$dataFile = 'data/transactions.json';
$bureaus = json_decode(file_get_contents('data/bureaus.json'), true);
$bureau_id = intval($_POST['bureau_id']);
$bureau = null; foreach($bureaus as $b){ if($b['id']==$bureau_id){ $bureau=$b; break; } }
$amount = floatval($_POST['amount']);
$from = $_POST['from'];
$to = $_POST['to'];
$phone = $_POST['phone'];
$rate = $bureau ? $bureau['rate'] : 1;
$converted = round($amount * $rate,2);
$service_fee_pct = 0.02; // 2%
$service_fee = round($amount * $service_fee_pct,2);
$transaction = [
  'id' => time(),
  'bureau_id'=>$bureau_id,
  'amount'=>$amount,
  'from'=>$from,
  'to'=>$to,
  'converted'=>$converted,
  'service_fee'=>$service_fee,
  'phone'=>$phone,
  'status'=>'completed', // stubbed as completed
  'timestamp'=>date('c')
];
$txs = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
$txs[] = $transaction;
file_put_contents($dataFile, json_encode($txs, JSON_PRETTY_PRINT));
?>
<!doctype html><html><head><meta charset="utf-8"><title>Payment Complete</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php include 'includes/header.php'; ?>
<main class="container">
  <h1>Payment Simulated</h1>
  <div class="card">
    <p>Transaction ID: <?=$transaction['id']?></p>
    <p>Amount: <?=$transaction['amount']?> <?=$transaction['from']?></p>
    <p>Converted: <?=$transaction['converted']?> <?=$transaction['to']?></p>
    <p>Service fee charged: <?=$transaction['service_fee']?> <?=$transaction['from']?></p>
    <p>Status: <?=$transaction['status']?></p>
    <p><em>This is a demo flow. Replace <code>exchange.php</code> logic with real M-Pesa/Flutterwave integration in production.</em></p>
  </div>
</main>
<?php include 'includes/footer.php'; ?></body></html>
