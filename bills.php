<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bills - Electric Bill Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">⚡ Electric Bill Manager</a>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="fw-bold text-primary mb-4">Add New Bill</h2>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $meter_id = $_POST['meter_id'];
      $month = $_POST['month'];
      $units = $_POST['units'];
      $amount = $_POST['amount'];
      $due_date = $_POST['due_date'];

      $sql = "INSERT INTO bills (meter_id, month, units, amount, due_date)
              VALUES ('$meter_id', '$month', '$units', '$amount', '$due_date')";
      if ($conn->query($sql)) {
          echo "<div class='alert alert-success'>Bill added successfully!</div>";
      } else {
          echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
      }
  }
  ?>

  <form method="POST" class="card p-4 shadow-sm rounded-4 mb-5">
    <div class="mb-3">
      <label class="form-label">Meter</label>
      <select name="meter_id" class="form-select" required>
        <option value="">Select Meter</option>
        <?php
        $meters = $conn->query("SELECT m.meter_id, m.meter_number, c.name FROM meters m JOIN customers c ON m.customer_id=c.customer_id");
        while ($m = $meters->fetch_assoc()) {
            echo "<option value='{$m['meter_id']}'>Meter {$m['meter_number']} ({$m['name']})</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Month</label>
      <input type="text" name="month" class="form-control" placeholder="e.g., September 2025" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Units Consumed</label>
      <input type="number" name="units" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Amount (₹)</label>
      <input type="number" step="0.01" name="amount" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Due Date</label>
      <input type="date" name="due_date" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Add Bill</button>
  </form>

  <h3 class="fw-bold text-primary mb-3">Bill List</h3>

  <div class="table-responsive card shadow-sm rounded-4">
    <table class="table table-striped mb-0">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Meter Number</th>
          <th>Customer</th>
          <th>Month</th>
          <th>Units</th>
          <th>Amount</th>
          <th>Due Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT b.*, m.meter_number, c.name 
                                FROM bills b 
                                JOIN meters m ON b.meter_id=m.meter_id 
                                JOIN customers c ON m.customer_id=c.customer_id
                                ORDER BY b.bill_id DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['bill_id']}</td>
                        <td>{$row['meter_number']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['month']}</td>
                        <td>{$row['units']}</td>
                        <td>₹{$row['amount']}</td>
                        <td>{$row['due_date']}</td>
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
