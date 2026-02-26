<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payments - Electric Bill Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">⚡ Electric Bill Manager</a>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="fw-bold text-primary mb-4">Add Payment</h2>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $bill_id = $_POST['bill_id'];
      $payment_date = $_POST['payment_date'];
      $amount_paid = $_POST['amount_paid'];
      $payment_method = $_POST['payment_method'];

      $sql = "INSERT INTO payments (bill_id, payment_date, amount_paid, payment_method)
              VALUES ('$bill_id', '$payment_date', '$amount_paid', '$payment_method')";
      if ($conn->query($sql)) {
          echo "<div class='alert alert-success'>Payment recorded successfully!</div>";
      } else {
          echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
      }
  }
  ?>

  <form method="POST" class="card p-4 shadow-sm rounded-4 mb-5">
    <div class="mb-3">
      <label class="form-label">Bill</label>
      <select name="bill_id" class="form-select" required>
        <option value="">Select Bill</option>
        <?php
        $bills = $conn->query("SELECT b.bill_id, b.month, c.name 
                               FROM bills b 
                               JOIN meters m ON b.meter_id=m.meter_id 
                               JOIN customers c ON m.customer_id=c.customer_id");
        while ($b = $bills->fetch_assoc()) {
            echo "<option value='{$b['bill_id']}'>Bill #{$b['bill_id']} ({$b['name']} - {$b['month']})</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Payment Date</label>
      <input type="date" name="payment_date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Amount Paid (₹)</label>
      <input type="number" step="0.01" name="amount_paid" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Payment Method</label>
      <select name="payment_method" class="form-select" required>
        <option value="">Select</option>
        <option value="Cash">Cash</option>
        <option value="Online">Online</option>
        <option value="Cheque">Cheque</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Add Payment</button>
  </form>

  <h3 class="fw-bold text-primary mb-3">Payment List</h3>

  <div class="table-responsive card shadow-sm rounded-4">
    <table class="table table-striped mb-0">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Bill</th>
          <th>Customer</th>
          <th>Month</th>
          <th>Date</th>
          <th>Amount Paid</th>
          <th>Method</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT p.*, b.month, c.name 
                                FROM payments p 
                                JOIN bills b ON p.bill_id=b.bill_id 
                                JOIN meters m ON b.meter_id=m.meter_id 
                                JOIN customers c ON m.customer_id=c.customer_id
                                ORDER BY p.payment_id DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['payment_id']}</td>
                        <td>Bill #{$row['bill_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['month']}</td>
                        <td>{$row['payment_date']}</td>
                        <td>₹{$row['amount_paid']}</td>
                        <td>{$row['payment_method']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center text-muted'>No payments found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
