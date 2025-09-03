<?php
    session_start();
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "user") !== "admin") {
        header("Location: ../auth/login.php"); exit;
    }
    require_once("../config/db.php");
    
    $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
    $stmt = $conn->prepare("SELECT id, model, number_plate, rent_price, status FROM bikes WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $bike = $stmt->get_result()->fetch_assoc();
    if (!$bike) { header("Location: view_bikes.php"); exit; }
    
    $error = ""; $ok = false;
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $model = trim($_POST["model"]);
        $plate = trim($_POST["number_plate"]);
        $price = (float)$_POST["rent_price"];
        $status = $_POST["status"];
        
        if ($model==="" || $plate==="" || $price<=0) {
            $error = "Fill all fields with valid values.";
        } else {
            $sql = "UPDATE bikes SET model=?, number_plate=?, rent_price=?, status=? WHERE id=?";
            $upd = $conn->prepare($sql);
            $upd->bind_param("ssdsi", $model, $plate, $price, $status, $id);
            if ($upd->execute()) { $ok = true; } else { $error = "Error: ".htmlspecialchars($conn->error); }
        }
    }
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin_edit_bike.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card p-4 shadow-sm form-card">
        <div class="d-flex align-items-center mb-3">
            <h4 class="m-0">Edit Bike #<?= (int)$bike["id"] ?></h4>
            <a class="btn btn-sm btn-outline-secondary ms-auto" href="view_bikes.php">Back</a>
        </div>
        <?php if($ok): ?><div class="alert alert-success">Saved.</div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="vstack gap-3">
            <input class="form-control" name="model" value="<?= htmlspecialchars($bike['model']) ?>" required>
            <input class="form-control" name="number_plate" value="<?= htmlspecialchars($bike['number_plate']) ?>" required>
            <input class="form-control" type="number" step="0.01" name="rent_price" value="<?= htmlspecialchars($bike['rent_price']) ?>" required>
            <select class="form-select" name="status" required>
                <?php foreach (["available","rented","maintenance"] as $s): ?>
                    <option value="<?= $s ?>" <?= $bike['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-
