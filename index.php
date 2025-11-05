<?php
// Simple Forex comparison - index page
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>FXLink - Compare Forex Rates</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container">
  <h1>Compare Forex Rates</h1>
  <form action="results.php" method="get" class="card form">
    <label>Amount:</label>
    <input name="amount" type="number" step="0.01" required value="100">
    <label>From Currency (code):</label>
    <input name="from" type="text" maxlength="3" value="USD" required>
    <label>To Currency (code):</label>
    <input name="to" type="text" maxlength="3" value="KES" required>
    <button type="submit">Compare Rates</button>
  </form>

  <section class="how">
    <h2>How it works</h2>
    <ol>
      <li>Enter the amount and currencies</li>
      <li>See bureaus sorted by rate, location, and limits</li>
      <li>Click "Exchange Now" to proceed (payments via M-Pesa stub)</li>
    </ol>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
