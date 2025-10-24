<?php include 'includes/auth.php'; 
require_role('user');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Hata');
}

$ticket_id = (int)$_GET['id'];
$stmt = $db->prepare("SELECT t.*, tr.departure_city, tr.destination_city, tr.departure_time, u.full_name, bs.seat_number FROM Tickets t JOIN Trips tr ON t.trip_id = tr.id JOIN User u ON t.user_id = u.id JOIN Booked_Seats bs ON t.id = bs.ticket_id WHERE t.id = :id AND t.user_id = :user");
$stmt->execute([':id' => $ticket_id, ':user' => $_SESSION['user_id']]);
$tick = $stmt->fetch();

if (!$tick) die('Bilet bulunamadı');

require 'vendor/fpdf/fpdf.php'; 

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(40, 10, 'Bilet Bilgileri');
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Yolcu: ' . $tick['full_name']);
$pdf->Ln();
$pdf->Cell(40, 10, 'Kalkis: ' . $tick['departure_city']);
$pdf->Ln();
$pdf->Cell(40, 10, 'Varis: ' . $tick['destination_city']);
$pdf->Ln();
$pdf->Cell(40, 10, 'Tarih/Saat: ' . $tick['departure_time']);
$pdf->Ln();
$pdf->Cell(40, 10, 'Koltuk: ' . $tick['seat_number']);
$pdf->Ln();
$pdf->Cell(40, 10, 'Fiyat: ' . $tick['total_price'] . ' TL');
$pdf->Output('D', 'bilet_' . $tick['id'] . '.pdf');