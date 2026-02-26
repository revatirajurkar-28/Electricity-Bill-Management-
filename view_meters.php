<?php
include('db_connect.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Meters - Electric Bill Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container"><a class="navbar-brand fw-bold" href="index.php">⚡ Electric Bill Manager</a></div>
</nav>

<div class="container mt-5">
  <h2 class="fw-bold text-primary mb-4">Meter List</h2>
  <div class="table-responsive card shadow-sm rounded-4">
    <table class="table table-striped mb-0">
      <thead class="table-primary">
        <tr><th>ID</th><th>Meter Number</th><th>Customer</th><th>Installation Date</th></tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("
          SELECT m.meter_id, m.meter_number, m.install_date, c.name AS customer_name
          FROM meters m
          JOIN customers c ON m.customer_id = c.customer_id
          ORDER BY m.meter_id DESC
        ");
        if ($result && $result->num_rows > 0) {
          while ($r = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$r['meter_id']}</td>
                    <td>{$r['meter_number']}</td>
                    <td>{$r['customer_name']}</td>
                    <td>{$r['install_date']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='4' class='text-center text-muted'>No meters found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
