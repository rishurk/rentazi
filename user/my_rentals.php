<?php
    session_start();
    if (!isset($_SESSION["user_id"])) {
        header("Location: ../auth/login.php");
        exit;
    }
    require_once("../config/db.php");
    
    $user_id = (int)$_SESSION["user_id"];
    
    // grab flash if present
    $flash = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    $error = "";
    
    // Handle cancel action (allowed only if status = booked)
    if (isset($_GET["cancel_id"])) {
        $rid = (int)$_GET["cancel_id"];
        
        // Find rental + bike (ensure rental belongs to this user)
        $q = $conn->prepare("SELECT r.id, r.status, r.bike_id FROM rentals r WHERE r.id=? AND r.user_id=?");
        $q->bind_param("ii", $rid, $user_id);
        $q->execute();
        $qr = $q->get_result();
        $r = $qr ? $qr->fetch_assoc() : null;
        
        if ($r && $r["status"] === "booked") {
            $conn->begin_transaction();
            try {
                $u1 = $conn->prepare("UPDATE rentals SET status='cancelled' WHERE id=?");
                $u1->bind_param("i", $rid);
                $u1->execute();
                
                $bike_id = (int)$r["bike_id"];
                $u2 = $conn->prepare("UPDATE bikes SET status='available' WHERE id=?");
                $u2->bind_param("i", $bike_id);
                $u2->execute();
                
                $conn->commit();
                $_SESSION['flash'] = "Booking cancelled successfully.";
            } catch (Exception $e) {
                $conn->rollback();
                $_SESSION['flash'] = "Could not cancel booking: " . $e->getMessage();
            }
        }
        
        header("Location: my_rentals.php");
        exit;
    }
    
    // Fetch user's rentals
    $sql = "SELECT r.id, r.start_date, r.end_date, r.total_price, r.status, b.model, b.number_plate
        FROM rentals r
        JOIN bikes b ON b.id = r.bike_id
        WHERE r.user_id=? ORDER BY r.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>My Rentals</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="../assets/css/my_rentals.css">
</head>
<body class="bg-light">
<div class="container py-4">
	<div class="card p-4 shadow-sm">
		<div class="d-flex align-items-center mb-3">
			<h4 class="m-0">My Rentals</h4>
			<a class="btn btn-sm btn-outline-secondary ms-auto" href="dashboard.php">Back</a>
		</div>
        
        <?php if (!empty($flash)): ?>
			<div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
			<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
		
		<div class="table-responsive">
			<table class="table table-hover align-middle">
				<thead>
				<tr>
					<th>ID</th>
					<th>Bike</th>
					<th>Plate</th>
					<th>From</th>
					<th>To</th>
					<th>Total</th>
					<th>Status</th>
					<th></th>
				</tr>
				</thead>
				<tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
					<tr>
						<td><?= (int)$r['id'] ?></td>
						<td><?= htmlspecialchars($r['model']) ?></td>
						<td><?= htmlspecialchars($r['number_plate']) ?></td>
						<td><?= htmlspecialchars($r['start_date']) ?></td>
						<td><?= htmlspecialchars($r['end_date']) ?></td>
						<td>₹<?= number_format((float)$r['total_price'], 2) ?></td>
						<td>
                            <?php
                                $status = $r['status'];
                                $badge = 'secondary';
                                if ($status === 'completed') $badge = 'success';
								elseif ($status === 'ongoing') $badge = 'primary';
								elseif ($status === 'cancelled') $badge = 'danger';
								elseif ($status === 'booked') $badge = 'warning';
                            ?>
							<span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($status) ?></span>
						</td>
						<td>
                            <?php if ($r['status'] === 'booked'): ?>
								<a class="btn btn-sm btn-outline-danger"
								   href="?cancel_id=<?= (int)$r['id'] ?>"
								   onclick="return confirm('Cancel this booking?')">Cancel</a>
                            <?php else: ?>
								&nbsp;
                            <?php endif; ?>
						</td>
					</tr>
                <?php endwhile; ?>
                <?php if ($res->num_rows === 0): ?>
					<tr>
						<td colspan="8" class="text-center">No rentals found.</td>
					</tr>
                <?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
</body>
</html>
