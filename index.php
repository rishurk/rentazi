<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<meta name="description" content="Bike Rental System - Rentazi" />
	<meta name="author" content="Rupesh Kumar" />
	<title>Rentazi - Bike Rental System</title>
	<!-- Favicon-->
	<link rel="icon" type="image/png" href="assets/images/logo/logo.png" />
	<!-- Bootstrap core CSS -->
	<link href="assets/css/bootstrap.min.css" rel="stylesheet" />
	<!-- Custom CSS -->
	<link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<!-- Responsive navbar-->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container px-5">
		<a class="navbar-brand" href="index.php">
			<img src="assets/images/logo/logo.png" alt="RENTAZI" class="logo img-fluid" style="max-height:40px;">
		</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarSupportedContent">
			<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
				<li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Home</a></li>
				<li class="nav-item"><a class="nav-link" href="user/available_bikes.php">Browse Bikes</a></li>
				<li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
				<li class="nav-item"><a class="nav-link" href="auth/register.php">Register</a></li>
			</ul>
		</div>
	</div>
</nav>

<!-- Page Content-->
<div class="container px-4 px-lg-5">
	<!-- Heading Row-->
	<div class="row gx-4 gx-lg-5 align-items-center my-5">
		<div class="col-lg-7">
			<img class="img-fluid rounded mb-4 mb-lg-0" src="assets/images/bikes/hero.jpg" alt="Rent a Bike" />
		</div>
		<div class="col-lg-5">
			<h1 class="font-weight-light">Welcome to Rentazi</h1>
			<p>Find and rent bikes easily at affordable prices. Fast booking, reliable bikes, and the best rental experience.</p>
			<a class="btn btn-primary" href="user/available_bikes.php">Browse Bikes</a>
		</div>
	</div>
	
	<!-- Call to Action-->
	<div class="card text-white bg-secondary my-5 py-4 text-center">
		<div class="card-body">
			<p class="text-white m-0">🚴 Ready to ride? Login or Register now to rent your bike!</p>
		</div>
	</div>
	
	<!-- Feature Cards-->
	<div class="row gx-4 gx-lg-5">
		<div class="col-md-4 mb-5">
			<div class="card h-100">
				<div class="card-body">
					<h2 class="card-title">Wide Range</h2>
					<p class="card-text">Choose from scooters, commuter bikes, and premium motorcycles.</p>
				</div>
				<div class="card-footer"><a class="btn btn-primary btn-sm" href="user/available_bikes.php">See Bikes</a></div>
			</div>
		</div>
		<div class="col-md-4 mb-5">
			<div class="card h-100">
				<div class="card-body">
					<h2 class="card-title">Affordable Pricing</h2>
					<p class="card-text">We offer competitive hourly and daily rental packages for all budgets.</p>
				</div>
				<div class="card-footer"><a class="btn btn-primary btn-sm" href="user/available_bikes.php">View Pricing</a></div>
			</div>
		</div>
		<div class="col-md-4 mb-5">
			<div class="card h-100">
				<div class="card-body">
					<h2 class="card-title">Easy Booking</h2>
					<p class="card-text">Book a bike in just a few clicks and start riding immediately.</p>
				</div>
				<div class="card-footer"><a class="btn btn-primary btn-sm" href="auth/register.php">Get Started</a></div>
			</div>
		</div>
	</div>
</div>

<!-- Footer-->
<footer class="py-5 bg-dark">
	<div class="container px-4 px-lg-5">
		<p class="m-0 text-center text-white">Copyright &copy; Rentazi 2025</p>
	</div>
</footer>

<!-- Bootstrap core JS-->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<!-- Core theme JS-->
<script src="assets/js/scripts.js"></script>
</body>
</html>
