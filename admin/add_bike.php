<?php
    session_start();
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "user") !== "admin") {
        header("Location: ../auth/login.php"); exit;
    }
    require_once("../config/db.php");
    
    $error = ""; $ok = false;
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $model = trim($_POST["model"]);
        $plate = trim($_POST["number_plate"]);
        $price = (float)$_POST["rent_price"];
        
        if ($model==="" || $plate==="" || $price<=0) {
            $error = "Please fill model, number plate, and valid price.";
        } else {
            $sql = "INSERT INTO bikes(model,number_plate,rent_price,status) VALUES (?,?,?,'available')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssd", $model, $plate, $price);
            if ($stmt->execute()) { $ok = true; } else { $error = "Error: ".htmlspecialchars($conn->error); }
        }
    }
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin_add_bike.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card p-4 shadow-sm form-card">
        <div class="d-flex align-items-center mb-3">
            <h4 class="m-0">Add Bike</h4>
            <a class="btn btn-sm btn-outline-secondary ms-auto" href="dashboard.php">Back</a>
        </div>
        <?php if($ok): ?><div class="alert alert-success">Bike added.</div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="vstack gap-3">
            <input class="form-control" name="model" placeholder="Model" required>
            <input class="form-control" name="number_plate" placeholder="Number Plate" required>
            <input class="form-control" type="number" step="0.01" name="rent_price" placeholder="Rent price per day" required>
            <button class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
</body>
</html>
