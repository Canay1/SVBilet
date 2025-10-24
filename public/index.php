<?php include 'includes/auth.php'; ?>
<?php include 'includes/header.php'; ?>

<h1>Hoş Geldiniz! Sefer Ara</h1>

<div class="filter-section">
    <form method="GET" action="index.php" class="filter-form">
        <label>Kalkış Noktası: <input type="text" name="departure" value="<?php echo isset($_GET['departure']) ? htmlspecialchars($_GET['departure']) : ''; ?>" required></label>
        <label>Varış Noktası: <input type="text" name="arrival" value="<?php echo isset($_GET['arrival']) ? htmlspecialchars($_GET['arrival']) : ''; ?>" required></label>
        <label>Tarih: <input type="date" name="date" value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : date('Y-m-d'); ?>" required></label>
        <button type="submit" class="filter-button">Otobüs Ara</button>
    </form>
</div>

<?php
$today = date('Y-m-d');

$departure = isset($_GET['departure']) ? '%' . $_GET['departure'] . '%' : '%';
$arrival = isset($_GET['arrival']) ? '%' . $_GET['arrival'] . '%' : '%';
$date = isset($_GET['date']) ? $_GET['date'] : $today;

$stmt = $db->prepare("SELECT t.*, bc.name AS company_name, bc.logo_path FROM Trips t LEFT JOIN Bus_Company bc ON t.company_id = bc.id WHERE departure_city LIKE :dep AND destination_city LIKE :arr AND DATE(departure_time) = :date");
$stmt->execute([':dep' => $departure, ':arr' => $arrival, ':date' => $date]);
$trips = $stmt->fetchAll();

if ($trips) {
    echo '<table><tr><th>Firma</th><th>Logo</th><th>Nereden</th><th>Nereye</th><th>Tarih</th><th>Kalkış Saati</th><th>Yolculuk Süresi</th><th>Fiyat</th><th>Koltuk Seç</th></tr>';
    foreach ($trips as $trip) {
        $departure_time = new DateTime($trip['departure_time']);
        $arrival_time = new DateTime($trip['arrival_time']);
        $duration = $departure_time->diff($arrival_time);
        $duration_str = $duration->h . ' saat ' . $duration->i . ' dk';

        echo '<tr>';
        echo '<td>' . htmlspecialchars($trip['company_name'] ?? 'Bilinmeyen Firma') . '</td>';
        echo '<td><img src="' . htmlspecialchars($trip['logo_path'] ?? '') . '" class="logo" alt="Firma Logosu"></td>';
        echo '<td>' . htmlspecialchars($trip['departure_city']) . '</td>';
        echo '<td>' . htmlspecialchars($trip['destination_city']) . '</td>';
        echo '<td>' . date('Y-m-d', strtotime($trip['departure_time'])) . '</td>';
        echo '<td>' . date('H:i', strtotime($trip['departure_time'])) . '</td>';
        echo '<td class="duration">' . $duration_str . '</td>';
        echo '<td>' . $trip['price'] . ' TL</td>';
        echo '<td><a href="seat_selection.php?id=' . $trip['id'] . '">Koltuk Seç</a></td>';
        echo '</tr>';
    }
    echo '</table>';
} else {
    echo '<p>Bu kriterlere uygun sefer bulunamadı.</p>';
}
?>

<?php include 'includes/footer.php'; ?>