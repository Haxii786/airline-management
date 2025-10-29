<?php
include 'db_connect.php';

// Get booking reference (PNR) from form or URL
$pnr = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pnr = strtoupper(trim($_POST['pnr']));
} elseif (isset($_GET['pnr'])) {
    $pnr = strtoupper(trim($_GET['pnr']));
}

$booking = [];
if (!empty($pnr)) {
    $sql = "SELECT 
                rsv.booking_reference,
                rsv.status,
                p.first_name, p.last_name, p.email, p.phone,
                f.departure_time, f.arrival_time,
                ap1.city AS origin_city, ap2.city AS dest_city,
                a.name AS airline, r.flight_number,
                t.fare_class, t.price, t.seat_code
            FROM reservations rsv
            JOIN tickets t ON rsv.reservation_id = t.reservation_id
            JOIN passengers p ON t.passenger_id = p.passenger_id
            JOIN flights f ON t.flight_id = f.flight_id
            JOIN routes r ON f.route_id = r.route_id
            JOIN airlines a ON r.airline_id = a.airline_id
            JOIN airports ap1 ON r.origin_airport_id = ap1.airport_id
            JOIN airports ap2 ON r.dest_airport_id = ap2.airport_id
            WHERE rsv.booking_reference = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $pnr);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $booking[] = $row;
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="index.php" class="btn btn-link">← Home</a>
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="mb-3"><i class="bi bi-search"></i> Check Booking</h4>
      <form method="POST" class="row g-2 mb-3">
        <div class="col-md-8">
          <input name="pnr" class="form-control" placeholder="Enter Booking Reference (PNR)" value="<?=htmlspecialchars($pnr)?>" required>
        </div>
        <div class="col-md-4">
          <button class="btn btn-primary w-100">View</button>
        </div>
      </form>

      <?php if ($pnr && empty($booking)): ?>
        <div class="alert alert-danger">❌ No booking found with PNR: <strong><?=htmlspecialchars($pnr)?></strong></div>
      <?php endif; ?>

      <?php if (!empty($booking)): 
        $info = $booking[0]; ?>
        <div class="alert alert-success">
          ✅ Booking Found — PNR: <strong><?=htmlspecialchars($info['booking_reference'])?></strong>
        </div>
        <h5>Flight Details</h5>
        <ul>
          <li><strong>Airline:</strong> <?=htmlspecialchars($info['airline'])?></li>
          <li><strong>Flight Number:</strong> <?=htmlspecialchars($info['flight_number'])?></li>
          <li><strong>Route:</strong> <?=htmlspecialchars($info['origin_city'])?> → <?=htmlspecialchars($info['dest_city'])?></li>
          <li><strong>Departure:</strong> <?=htmlspecialchars($info['departure_time'])?></li>
          <li><strong>Arrival:</strong> <?=htmlspecialchars($info['arrival_time'])?></li>
          <li><strong>Status:</strong> <?=htmlspecialchars($info['status'])?></li>
        </ul>

        <h5 class="mt-4">Passenger(s)</h5>
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Class</th>
              <th>Seat</th>
              <th>Price</th>
            </tr>
          </thead>
          <tbody>
          <?php $total=0; foreach($booking as $i=>$b): $total += $b['price']; ?>
            <tr>
              <td><?=($i+1)?></td>
              <td><?=htmlspecialchars($b['first_name'].' '.$b['last_name'])?></td>
              <td><?=htmlspecialchars($b['email'])?></td>
              <td><?=htmlspecialchars($b['phone'])?></td>
              <td><?=htmlspecialchars($b['fare_class'])?></td>
              <td><?=htmlspecialchars($b['seat_code'])?></td>
              <td>₹<?=number_format($b['price'],2)?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="6" class="text-end">Total</th>
              <th>₹<?=number_format($total,2)?></th>
            </tr>
          </tfoot>
        </table>

        <a href="download_ticket.php?pnr=<?=urlencode($pnr)?>" class="btn btn-outline-success">Download Ticket (PDF)</a>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
