<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$flight_id = intval($_POST['flight_id'] ?? 0);
$first_names = $_POST['first_name'] ?? [];
$last_names = $_POST['last_name'] ?? [];
$emails = $_POST['email'] ?? [];
$phones = $_POST['phone'] ?? [];
$seat_classes = $_POST['seat_class'] ?? [];
$seat_codes = $_POST['seat_code'] ?? [];
$contact_email = $_POST['contact_email'] ?? '';

if ($flight_id <= 0 || count($first_names) < 1) die("Invalid booking data.");

// generate booking reference
function gen_pnr($length=6) {
  $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  $pnr = '';
  for ($i=0;$i<$length;$i++) $pnr .= $chars[random_int(0, strlen($chars)-1)];
  return $pnr;
}
$pnr = gen_pnr();

$conn->begin_transaction();

try {
  // insert reservation
  $stmt = $conn->prepare("INSERT INTO reservations (booking_reference, created_by) VALUES (?, 'web')");
  $stmt->bind_param("s", $pnr);
  $stmt->execute();
  $reservation_id = $stmt->insert_id;
  $stmt->close();

  $pstmt = $conn->prepare("INSERT INTO passengers (first_name,last_name,email,phone) VALUES (?,?,?,?)");
  $tstmt = $conn->prepare("INSERT INTO tickets (reservation_id,passenger_id,flight_id,seat_code,fare_class,price) VALUES (?,?,?,?,?,?)");

  for ($i=0; $i<count($first_names); $i++) {
    $fn=$first_names[$i]; $ln=$last_names[$i]; $em=$emails[$i]; $ph=$phones[$i];
    $pstmt->bind_param("ssss",$fn,$ln,$em,$ph);
    $pstmt->execute();
    $pid=$pstmt->insert_id;

    // price based on seat class
    $cls=$seat_classes[$i];
    if ($cls=="Economy") $price=5000;
    elseif ($cls=="Business") $price=9000;
    else $price=12000;

    $seat=$seat_codes[$i] ?? '';
    $tstmt->bind_param("iiissd",$reservation_id,$pid,$flight_id,$seat,$cls,$price);
    $tstmt->execute();
  }

  $pstmt->close();
  $tstmt->close();

  $conn->commit();

  // Send email
  $subject = "Your Flight Booking Confirmation (PNR: $pnr)";
  $body = "Thank you for booking with Airline.\n\nPNR: $pnr\nPassengers: ".count($first_names)."\n\nYou can view your booking here:\nhttp://localhost/airline/view_booking.php?pnr=$pnr\n\nSafe travels!";
  $headers = "From: noreply@airline.local\r\n";

  @mail($contact_email, $subject, $body, $headers);

  header("Location: view_booking.php?pnr=$pnr");
  exit;

} catch (Exception $e) {
  $conn->rollback();
  die("Booking failed: ".$e->getMessage());
}
?>
