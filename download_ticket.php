<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// ✅ Configure Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// ✅ Example Ticket Data (You can fetch this from your DB)
$ticket = [
    'pnr' => 'ETGKD8',
    'airline' => 'Indigo Airlines',
    'flight_no' => '6E101',
    'route' => 'New Delhi (DEL) → Bengaluru (BLR)',
    'departure' => '2025-10-31 08:00:00',
    'arrival' => '2025-10-31 10:30:00',
    'status' => 'Booked',
    'passenger_name' => 'Lala Shaikh',
    'email' => 'haziq94@gmail.com',
    'phone' => '7208297999',
    'seat' => '12A',
    'class' => 'Economy',
    'price' => '₹5,000.00'
];

// ✅ HTML Template
$html = '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Flight Ticket - ' . $ticket['pnr'] . '</title>
<style>
    body {
        font-family: "DejaVu Sans", sans-serif;
        background: #f5f9ff;
        color: #333;
        margin: 0;
        padding: 20px;
    }
    .ticket {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        padding: 30px;
        max-width: 700px;
        margin: auto;
        border-top: 6px solid #007bff;
    }
    h1 {
        color: #007bff;
        text-align: center;
        margin-bottom: 10px;
    }
    h2 {
        margin-top: 30px;
        border-bottom: 2px solid #eee;
        padding-bottom: 5px;
        color: #0056b3;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    td {
        padding: 8px 5px;
        border-bottom: 1px solid #eee;
    }
    .footer {
        text-align: center;
        margin-top: 20px;
        color: #666;
        font-size: 12px;
    }
</style>
</head>
<body>
    <div class="ticket">
        <h1>Flight Ticket</h1>
        <h3>PNR: ' . $ticket['pnr'] . '</h3>
        
        <h2>Flight Details</h2>
        <table>
            <tr><td><b>Airline</b></td><td>' . $ticket['airline'] . '</td></tr>
            <tr><td><b>Flight Number</b></td><td>' . $ticket['flight_no'] . '</td></tr>
            <tr><td><b>Route</b></td><td>' . $ticket['route'] . '</td></tr>
            <tr><td><b>Departure</b></td><td>' . $ticket['departure'] . '</td></tr>
            <tr><td><b>Arrival</b></td><td>' . $ticket['arrival'] . '</td></tr>
            <tr><td><b>Status</b></td><td>' . $ticket['status'] . '</td></tr>
        </table>

        <h2>Passenger Details</h2>
        <table>
            <tr><td><b>Name</b></td><td>' . $ticket['passenger_name'] . '</td></tr>
            <tr><td><b>Email</b></td><td>' . $ticket['email'] . '</td></tr>
            <tr><td><b>Phone</b></td><td>' . $ticket['phone'] . '</td></tr>
            <tr><td><b>Seat</b></td><td>' . $ticket['seat'] . '</td></tr>
            <tr><td><b>Class</b></td><td>' . $ticket['class'] . '</td></tr>
            <tr><td><b>Price</b></td><td>' . $ticket['price'] . '</td></tr>
        </table>

        <div class="footer">
            <p>Thank you for booking with Airline Management System ✈️</p>
            <p>Generated on: ' . date("Y-m-d H:i:s") . '</p>
        </div>
    </div>
</body>
</html>
';

// ✅ Load & Render HTML
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// ✅ Stream PDF to browser
$dompdf->stream("Flight_Ticket_" . $ticket['pnr'] . ".pdf", ["Attachment" => 0]);
?>
