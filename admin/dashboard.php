<?php
    session_start();
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "user") !== "admin") {
        header("Location: ../auth/login.php"); exit;
    }
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin_dashboard.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card p-4 shadow-sm dash">
        <h4 class="mb-3">Admin Panel</h4>
        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-primary" href="add_bike.php">Add Bike</a>
            <a class="btn btn-secondary" href="view_bikes.php">Manage Bikes</a>
            <a class="btn btn-outline-dark" href="../user/dashboard.php">User Area</a>
            <a class="btn btn-outline-danger ms-auto" href="../auth/logout.php">Logout</a>
        </div>
    </div>
</div>
</body>
</html>

