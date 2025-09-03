
<?php
session_start();
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }
require_once("../config/db.php");

$res = $conn->query("SELECT id, model, number_plate, rent_price FROM bikes WHERE status='available' ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Available Bikes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/available_bikes.css">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card p-4 shadow-sm">
    <div class="d-flex align-items-center mb-3">
      <h4 class="m-0">Available Bikes</h4>
      <a class="btn btn-sm btn-outline-secondary ms-auto" href="dashboard.php">Back</a>
    </div>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr><th>ID</th><th>Model</th><th>Number Plate</th><th>Price/Day</th><th></th></tr></thead>
        <tbody>
          <?php while($b = $res->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$b['id'] ?></td>
            <td><?= htmlspecialchars($b['model']) ?></td>
            <td><?= htmlspecialchars($b['number_plate']) ?></td>
            <td>₹<?= number_format((float)$b['rent_price'], 2) ?></td>
            <td><a class="btn btn-sm btn-primary" href="rent_bike.php?bike_id=<?= (int)$b['id'] ?>">Rent</a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
