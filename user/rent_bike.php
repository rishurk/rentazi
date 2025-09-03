<?php
    session_start();
    if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }
    require_once("../config/db.php");
    
    $user_id = (int)$_SESSION["user_id"];
    $bike_id = isset($_GET["bike_id"]) ? (int)$_GET["bike_id"] : 0;
    
    if ($bike_id <= 0) { header("Location: available_bikes.php"); exit; }
    
    // Fetch bike details & ensure available
    $stmt = $conn->prepare("SELECT id, model, rent_price, status FROM bikes WHERE id=?");
    $stmt->bind_param("i", $bike_id);
    $stmt->execute();
    $bike = $stmt->get_result()->fetch_assoc();
    if (!$bike || $bike["status"] !== "available") {
        $_SESSION["flash"] = "Bike not available.";
        header("Location: available_bikes.php"); exit;
    }
    
    $error = ""; $done = false;
    
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $start = $_POST["start_date"];
        $end   = $_POST["end_date"];
        
        if (!$start || !$end) {
            $error = "Please select start and end date.";
        } else {
            $days = max(1, (int)ceil((strtotime($end) - strtotime($start)) / 86400));
            $total = $days * (float)$bike["rent_price"];
            
            // Insert rental + mark bike rented (transaction-like sequence)
            $conn->begin_transaction();
            try {
                $ins = $conn->prepare("INSERT INTO rentals(user_id,bike_id,start_date,end_date,total_price,status) VALUES (?,?,?,?,?,'booked')");
                $ins->bind_param("iissd", $user_id, $bike_id, $start, $end, $total);
                $ins->execute();
                
                $upd = $conn->prepare("UPDATE bikes SET status='rented' WHERE id=? AND status='available'");
                $upd->bind_param("i", $bike_id);
                $upd->execute();
                
                if ($upd->affected_rows !== 1) { throw new Exception("Bike already taken."); }
                
                $conn->commit();
                $done = true;
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Could not complete booking: " . htmlspecialchars($e->getMessage());
            }
        }
    }
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rent Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/rent_bike.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card p-4 shadow-sm rent-card">
        <div class="d-flex align-items-center mb-3">
            <h4 class="m-0">Rent: <?= htmlspecialchars($bike["model"]) ?></h4>
            <a class="btn btn-sm btn-outline-secondary ms-auto" href="available_bikes.php">Back</a>
        </div>
        
        <?php if($done): ?>
            <div class="alert alert-success">Booking confirmed! <a href="my_rentals.php" class="alert-link">View My Rentals</a></div>
        <?php else: ?>
            <?php if(!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            
            <form method="post" class="vstack gap-3">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Start date</label>
                        <input class="form-control" type="date" name="start_date" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End date</label>
                        <input class="form-control" type="date" name="end_date" required>
                    </div>
                </div>
                <p class="m-0 small text-muted">Price per day: ₹<?= number_format((float)$bike["rent_price"],2) ?></p>
                <button class="btn btn-primary">Confirm Rental</button>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
