<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
include 'db_connect.php';

// counts
$totFlights = $conn->query("SELECT COUNT(*) AS c FROM flights")->fetch_assoc()['c'];
$totRes = $conn->query("SELECT COUNT(*) AS c FROM reservations")->fetch_assoc()['c'];
$totPassengers = $conn->query("SELECT COUNT(*) AS c FROM passengers")->fetch_assoc()['c'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">Admin</a>
    <div>
      <a class="btn btn-outline-secondary me-2" href="manage_flights.php">Manage Flights</a>
      <a class="btn btn-outline-secondary me-2" href="manage_bookings.php">Bookings</a>
      <a class="btn btn-danger" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card p-3">
        <h6>Total Flights</h6>
        <h2><?=$totFlights?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3">
        <h6>Total Reservations</h6>
        <h2><?=$totRes?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3">
        <h6>Total Passengers</h6>
        <h2><?=$totPassengers?></h2>
      </div>
    </div>
  </div>
</div>
</body>
</html>









































































































































