<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Meters - Electric Bill Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">⚡ Electric Bill Manager</a>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="fw-bold text-primary mb-4">Add New Meter</h2>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $customer_id = $_POST['customer_id'];
      $meter_number = $_POST['meter_number'];
      $connection_date = $_POST['connection_date'];

      $sql = "INSERT INTO meters (customer_id, meter_number, connection_date)
              VALUES ('$customer_id', '$meter_number', '$connection_date')";
      if ($conn->query($sql)) {
          echo "<div class='alert alert-success'>Meter added successfully!</div>";
      } else {
          echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
      }
  }
  ?>

  <form method="POST" class="card p-4 shadow-sm rounded-4 mb-5">
    <div class="mb-3">
      <label class="form-label">Customer</label>
      <select name="customer_id" class="form-select" required>
        <option value="">Select Customer</option>
        <?php
        $customers = $conn->query("SELECT * FROM customers");
        while ($c = $customers->fetch_assoc()) {
            echo "<option value='{$c['customer_id']}'>{$c['name']} ({$c['email']})</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Meter Number</label>
      <input type="text" name="meter_number" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Connection Date</label>
      <input type="date" name="connection_date" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Add Meter</button>
  </form>

  <h3 class="fw-bold text-primary mb-3">Meter List</h3>

  <div class="table-responsive card shadow-sm rounded-4">
    <table class="table table-striped mb-0">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Customer</th>
          <th>Meter Number</th>
          <th>Connection Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT m.*, c.name FROM meters m JOIN customers c ON m.customer_id=c.customer_id ORDER BY m.meter_id DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['meter_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['meter_number']}</td>
                        <td>{$row['connection_date']}</td>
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
