<?php
    session_start();
    require_once("../config/db.php");
    
    $error = "";
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name  = trim($_POST["name"]);
        $email = trim($_POST["email"]);
        $phone = trim($_POST["phone"]);
        $pass  = $_POST["password"];
        
        if ($name === "" || $email === "" || $pass === "") {
            $error = "All required fields must be filled.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            
            if ($phone === "") {
                // no phone entered → insert NULL
                $sql = "INSERT INTO users(name,email,password,phone) VALUES (?,?,?,NULL)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $name, $email, $hash);
            } else {
                // phone entered → insert normally
                $sql = "INSERT INTO users(name,email,password,phone) VALUES (?,?,?,?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $name, $email, $hash, $phone);
            }
            
            if ($stmt->execute()) {
                $_SESSION["flash"] = "Registration successful. Please login.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Could not register: " . htmlspecialchars($conn->error);
            }
        }
    }
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>Register | Bike Rental</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="../assets/css/register.css">
</head>
<body class="bg-light">
<div class="container py-5">
	<div class="card shadow-sm p-4 auth-card">
		<h3 class="mb-3 text-center">Create Account</h3>
        <?php if(!empty($error)): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
		<form method="post" class="vstack gap-3">
			<input class="form-control" name="name" placeholder="Full name" required>
			<input class="form-control" type="email" name="email" placeholder="Email" required>
			<input class="form-control" type="password" name="password" placeholder="Password" minlength="6" required>
			<input class="form-control" name="phone" placeholder="Phone (optional)">
			<button class="btn btn-primary w-100">Register</button>
		</form>
		<p class="mt-3 small text-center">Already have an account? <a href="login.php">Login</a></p>
	</div>
</div>
</body>
</html>
