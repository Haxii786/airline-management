<?php
include 'db_connect.php';
$from = isset($_GET['from']) ? strtoupper(trim($_GET['from'])) : '';
$to = isset($_GET['to']) ? strtoupper(trim($_GET['to'])) : '';
$date = isset($_GET['date']) ? $_GET['date'] : '';

if (!$from || !$to || !$date) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT f.flight_id, r.flight_number, a.name AS airline, ap1.city AS origin_city, ap2.city AS dest_city,
        f.departure_time, f.arrival_time, f.status
        FROM flights f
        JOIN routes r ON f.route_id = r.route_id
        JOIN airlines a ON r.airline_id = a.airline_id
        JOIN airports ap1 ON r.origin_airport_id = ap1.airport_id
        JOIN airports ap2 ON r.dest_airport_id = ap2.airport_id
        WHERE ap1.iata_code = ? AND ap2.iata_code = ? AND DATE(f.departure_time) = ?
        ORDER BY f.departure_time ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $from, $to, $date);
$stmt->execute();
$result = $stmt->get_result();
$flights = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Search Results</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="index.php" class="btn btn-link mb-3">← Back</a>
  <h4>Flights: <?=htmlspecialchars($from)?> → <?=htmlspecialchars($to)?> on <?=htmlspecialchars($date)?></h4>

  <?php if (count($flights) === 0): ?>
    <div class="alert alert-warning mt-3">No flights found for these criteria.</div>
  <?php else: ?>
    <div class="row g-3 mt-3">
      <?php foreach($flights as $f): ?>
        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between">
                <h5 class="card-title mb-0"><?=htmlspecialchars($f['flight_number'])?> — <?=htmlspecialchars($f['airline'])?></h5>
                <span class="badge bg-info text-dark"><?=htmlspecialchars($f['status'])?></span>
              </div>
              <p class="mb-1"><strong><?=htmlspecialchars($f['origin_city'])?></strong> → <strong><?=htmlspecialchars($f['dest_city'])?></strong></p>
              <p class="mb-1"><small>Dep: <?=htmlspecialchars($f['departure_time'])?> | Arr: <?=htmlspecialchars($f['arrival_time'])?></small></p>

              <!-- Book form -->
              <form action="book.php" method="POST" class="mt-3">
                <input type="hidden" name="flight_id" value="<?=intval($f['flight_id'])?>">
                <div class="row gx-2">
                  <div class="col-7">
                    <select name="passenger_count" class="form-select" aria-label="Passengers">
                      <option value="1">1 passenger</option>
                      <option value="2">2 passengers</option>
                      <option value="3">3 passengers</option>
                      <option value="4">4 passengers</option>
                    </select>
                  </div>
                  <div class="col-5">
                    <button class="btn btn-primary w-100">Book</button>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
