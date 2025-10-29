<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
include 'db_connect.php';

// handle add flight
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_flight'])) {
    $route_id = intval($_POST['route_id']);
    $departure = $_POST['departure_time'];
    $arrival = $_POST['arrival_time'];
    $aircraft_id = intval($_POST['aircraft_id']);
    $stmt = $conn->prepare("INSERT INTO flights (route_id, departure_time, arrival_time, aircraft_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi",$route_id, $departure, $arrival, $aircraft_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_flights.php");
    exit;
}

// handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM flights WHERE flight_id = $id");
    header("Location: manage_flights.php");
    exit;
}

// fetch helper lists
$routes = $conn->query("SELECT route_id, flight_number FROM routes")->fetch_all(MYSQLI_ASSOC);
$aircrafts = $conn->query("SELECT aircraft_id, tail_number FROM aircrafts")->fetch_all(MYSQLI_ASSOC);
$flights = $conn->query("SELECT f.*, r.flight_number, a.name AS airline FROM flights f JOIN routes r ON f.route_id=r.route_id JOIN airlines a ON r.airline_id=a.airline_id ORDER BY f.departure_time DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Flights</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="admin_dashboard.php" class="btn btn-link">← Dashboard</a>
  <h4>Manage Flights</h4>
  <div class="card mb-3 p-3">
    <form method="POST" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label">Route</label>
        <select name="route_id" class="form-select" required>
          <?php foreach($routes as $rt): ?>
            <option value="<?=$rt['route_id']?>"><?=htmlspecialchars($rt['flight_number'])?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Departure</label>
        <input name="departure_time" type="datetime-local" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Arrival</label>
        <input name="arrival_time" type="datetime-local" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Aircraft</label>
        <select name="aircraft_id" class="form-select">
          <?php foreach($aircrafts as $ac): ?>
            <option value="<?=$ac['aircraft_id']?>"><?=htmlspecialchars($ac['tail_number'])?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-1">
        <button name="add_flight" class="btn btn-success w-100">Add</button>
      </div>
    </form>
  </div>

  <table class="table table-striped">
    <thead><tr><th>Flight</th><th>Airline</th><th>Departs</th><th>Arrives</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($flights as $f): ?>
        <tr>
          <td><?=htmlspecialchars($f['flight_number'])?></td>
          <td><?=htmlspecialchars($f['airline'])?></td>
          <td><?=htmlspecialchars($f['departure_time'])?></td>
          <td><?=htmlspecialchars($f['arrival_time'])?></td>
          <td><a href="?delete=<?=$f['flight_id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
