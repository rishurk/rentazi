<?php
    session_start();
    include("../config/db.php");
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        $sql = "SELECT * FROM users WHERE email=? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify hashed password
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];
                
                if ($user['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../user/dashboard.php");
                }
                exit();
            } else {
                $error = "Invalid email or password!";
            }
        } else {
            $error = "Invalid email or password!";
        }
    }
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>Login | Bike Rental</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="../assets/css/login.css">
</head>
<body class="bg-light">
<div class="container py-5">
	<div class="card shadow-sm p-4 auth-card">
		<h3 class="mb-3 text-center">Login</h3>
        <?php if(!empty($error)): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
		<form method="post" class="vstack gap-3">
			<input class="form-control" type="email" name="email" placeholder="Email" required>
			<input class="form-control" type="password" name="password" placeholder="Password" required>
			<button class="btn btn-success w-100">Login</button>
		</form>
		<p class="mt-3 small text-center">No account? <a href="register.php">Register</a></p>
	</div>
</div>
</body>
</html>
