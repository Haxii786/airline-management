<?php include 'db_connect.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Airline — Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Airline</a>
    <div>
      <a href="view_booking.php" class="btn btn-outline-primary me-2">View Booking</a>
      <a href="admin_login.php" class="btn btn-primary">Admin</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-9">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-3">Search Flights</h3>
          <form action="search_results.php" method="GET" class="row gy-2 gx-2 align-items-end">
            <div class="col-md-4">
              <label class="form-label">From (IATA)</label>
              <input name="from" class="form-control" placeholder="DEL" required maxlength="3">
            </div>
            <div class="col-md-4">
              <label class="form-label">To (IATA)</label>
              <input name="to" class="form-control" placeholder="BLR" required maxlength="3">
            </div>
            <div class="col-md-3">
              <label class="form-label">Date</label>
              <input name="date" type="date" class="form-control" required>
            </div>
            <div class="col-md-1">
              <button class="btn btn-primary w-100">Search</button>
            </div>
          </form>
        </div>
      </div>

      <div class="mt-4">
        <h5>Quick Tips</h5>
        <ul>
          <li>Use airport codes (DEL, BLR).</li>
          <li>Bookings support multiple passengers.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
