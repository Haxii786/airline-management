<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
include 'db_connect.php';
$res = $conn->query("SELECT r.reservation_id, r.booking_reference, r.created_at, r.status, COUNT(t.ticket_id) AS pax
                     FROM reservations r
                     LEFT JOIN tickets t ON r.reservation_id = t.reservation_id
                     GROUP BY r.reservation_id ORDER BY r.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Bookings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="admin_dashboard.php" class="btn btn-link">← Dashboard</a>
  <h4>Bookings</h4>
  <table class="table table-bordered">
    <thead><tr><th>PNR</th><th>Created At</th><th>Passengers</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($res as $r): ?>
        <tr>
          <td><?=htmlspecialchars($r['booking_reference'])?></td>
          <td><?=htmlspecialchars($r['created_at'])?></td>
          <td><?=intval($r['pax'])?></td>
          <td><?=htmlspecialchars($r['status'])?></td>
          <td><a class="btn btn-sm btn-primary" href="view_booking.php?pnr=<?=urlencode($r['booking_reference'])?>">View</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
