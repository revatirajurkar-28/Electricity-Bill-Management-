<?php
include('db_connect.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Payments - Electric Bill Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container"><a class="navbar-brand fw-bold" href="index.php">⚡ Electric Bill Manager</a></div>
</nav>

<div class="container mt-5">
  <h2 class="fw-bold text-primary mb-4">Payment List</h2>
  <div class="table-responsive card shadow-sm rounded-4">
    <table class="table table-striped mb-0">
      <thead class="table-primary">
        <tr><th>ID</th><th>Customer</th><th>Bill ID</th><th>Payment Date</th><th>Amount (₹)</th><th>Method</th></tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT p.payment_id, p.bill_id, p.payment_date, p.amount, p.method,
                       c.name AS customer_name
                FROM payments p
                JOIN bills b ON p.bill_id = b.bill_id
                JOIN customers c ON b.customer_id = c.customer_id
                ORDER BY p.payment_id DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          while ($r = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$r['payment_id']}</td>
                    <td>{$r['customer_name']}</td>
                    <td>{$r['bill_id']}</td>
                    <td>{$r['payment_date']}</td>
                    <td>{$r['amount']}</td>
                    <td>{$r['method']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='text-center text-muted'>No payments found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
