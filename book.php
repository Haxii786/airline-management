<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flight_id = intval($_POST['flight_id']);
    $passenger_count = max(1, min(8, intval($_POST['passenger_count'] ?? 1)));
} else {
    header("Location: index.php");
    exit;
}

// fetch flight info
$sql = "SELECT f.flight_id, r.flight_number, a.name AS airline, ap1.city AS origin_city, ap2.city AS dest_city, f.departure_time 
        FROM flights f
        JOIN routes r ON f.route_id = r.route_id
        JOIN airlines a ON r.airline_id = a.airline_id
        JOIN airports ap1 ON r.origin_airport_id = ap1.airport_id
        JOIN airports ap2 ON r.dest_airport_id = ap2.airport_id
        WHERE f.flight_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $flight_id);
$stmt->execute();
$flight = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$flight) { echo "Flight not found."; exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book Flight</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    function buildPassengerForms() {
      const cnt = parseInt(document.getElementById('passenger_count').value);
      const container = document.getElementById('passengerForms');
      container.innerHTML = '';
      for (let i=1;i<=cnt;i++){
        container.innerHTML += `
          <div class="card mb-3">
            <div class="card-body">
              <h6>Passenger ${i}</h6>
              <div class="row g-2">
                <div class="col-md-6"><input name="first_name[]" class="form-control" placeholder="First name" required></div>
                <div class="col-md-6"><input name="last_name[]" class="form-control" placeholder="Last name" required></div>
              </div>
              <div class="row g-2 mt-2">
                <div class="col-md-6"><input name="email[]" type="email" class="form-control" placeholder="Email" required></div>
                <div class="col-md-6"><input name="phone[]" class="form-control" placeholder="Phone" required></div>
              </div>
              <div class="row g-2 mt-2">
                <div class="col-md-6">
                  <label>Seat Class</label>
                  <select name="seat_class[]" class="form-select" onchange="updateTotal()">
                    <option value="Economy">Economy (₹5000)</option>
                    <option value="Business">Business (₹9000)</option>
                    <option value="First">First (₹12000)</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label>Seat Code</label>
                  <input name="seat_code[]" class="form-control" placeholder="e.g. 12A">
                </div>
              </div>
            </div>
          </div>
        `;
      }
      updateTotal();
    }

    function updateTotal() {
      let total = 0;
      document.querySelectorAll("select[name='seat_class[]']").forEach(sel => {
        if (sel.value === "Economy") total += 5000;
        else if (sel.value === "Business") total += 9000;
        else if (sel.value === "First") total += 12000;
      });
      document.getElementById("totalPrice").textContent = "₹" + total.toLocaleString();
    }

    window.addEventListener('DOMContentLoaded', buildPassengerForms);
  </script>
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="index.php" class="btn btn-link">← Back to Search</a>
  <div class="card shadow-sm">
    <div class="card-body">
      <h5>Booking — <?=htmlspecialchars($flight['flight_number'])?> (<?=htmlspecialchars($flight['airline'])?>)</h5>
      <p><strong><?=htmlspecialchars($flight['origin_city'])?> → <?=htmlspecialchars($flight['dest_city'])?></strong><br>
      Departure: <?=htmlspecialchars($flight['departure_time'])?></p>

      <form method="POST" action="confirm_booking.php">
        <input type="hidden" name="flight_id" value="<?=intval($flight_id)?>">
        <div class="mb-3">
          <label class="form-label">Passengers</label>
          <select id="passenger_count" name="passenger_count" class="form-select" onchange="buildPassengerForms()">
            <option value="1" selected>1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
          </select>
        </div>

        <div id="passengerForms"></div>

        <div class="mb-3">
          <label class="form-label">Contact Email (for PNR confirmation)</label>
          <input name="contact_email" type="email" class="form-control" required>
        </div>

        <h5 class="text-end">Total: <span id="totalPrice" class="text-success fw-bold">₹0</span></h5>

        <button class="btn btn-success w-100 mt-2">Confirm Booking</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
