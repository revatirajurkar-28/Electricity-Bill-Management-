<?php
include('db_connect.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Bills - Electric Bill Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container"><a class="navbar-brand fw-bold" href="index.php">⚡ Electric Bill Manager</a></div>
</nav>

<div class="container mt-5">
  <h2 class="fw-bold text-primary mb-4">Bill List</h2>
  <div class="table-responsive card shadow-sm rounded-4">
    <table class="table table-striped mb-0">
      <thead class="table-primary">
        <tr><th>ID</th><th>Customer</th><th>Meter</th><th>Month</th><th>Units</th><th>Amount (₹)</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT b.bill_id, b.billing_month, b.units_used, b.amount, b.status,
                       c.name AS customer_name, m.meter_number
                FROM bills b
                JOIN customers c ON b.customer_id = c.customer_id
                JOIN meters m ON b.meter_id = m.meter_id
                ORDER BY b.bill_id DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          while ($r = $result->fetch_assoc()) {
            $badge = ($r['status'] === 'Paid') 
              ? "<span class='badge bg-success'>Paid</span>" 
              : "<span class='badge bg-warning text-dark'>Unpaid</span>";
            echo "<tr>
                    <td>{$r['bill_id']}</td>
                    <td>{$r['customer_name']}</td>
                    <td>{$r['meter_number']}</td>
                    <td>{$r['billing_month']}</td>
                    <td>{$r['units_used']}</td>
                    <td>{$r['amount']}</td>
                    <td>$badge</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='7' class='text-center text-muted'>No bills found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
