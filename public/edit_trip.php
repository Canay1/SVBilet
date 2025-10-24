<?php include 'includes/auth.php'; 
require_role('firma_admin');

if (!isset($_GET['id'])) {
    header('Location: firma_panel.php');
    exit;
}

$trip_id = (int)$_GET['id'];
$stmt = $db->prepare("SELECT * FROM Trips WHERE id = :id AND company_id = :cid");
$stmt->execute([':id' => $trip_id, ':cid' => $user['company_id']]);
$trip = $stmt->fetch();

if (!$trip) {
    header('Location: firma_panel.php?msg=Sefer bulunamadı');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $departure_city = $_POST['departure_city'];
    $destination_city = $_POST['destination_city'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    
    $stmt = $db->prepare("UPDATE Trips SET departure_city = :dep_city, destination_city = :dest_city, departure_time = :dep_time, arrival_time = :arr_time, price = :price, capacity = :cap WHERE id = :id AND company_id = :cid");
    $stmt->execute([
        ':dep_city' => $departure_city,
        ':dest_city' => $destination_city,
        ':dep_time' => $departure_time,
        ':arr_time' => $arrival_time,
        ':price' => $price,
        ':cap' => $capacity,
        ':id' => $trip_id,
        ':cid' => $user['company_id']
    ]);
    header('Location: firma_panel.php?msg=Sefer güncellendi');
    exit;
}
?>
<?php include 'includes/header.php'; ?>

<h1>Sefer Düzenle</h1>
<form method="POST">
    <label>Kalkış Noktası: <input type="text" name="departure_city" value="<?php echo htmlspecialchars($trip['departure_city'] ?? ''); ?>" required></label>
    <label>Varış Noktası: <input type="text" name="destination_city" value="<?php echo htmlspecialchars($trip['destination_city'] ?? ''); ?>" required></label>
    <label>Kalkış Tarihi/Saat: <input type="datetime-local" name="departure_time" value="<?php echo htmlspecialchars($trip['departure_time'] ?? ''); ?>" required></label>
    <label>Varış Tarihi/Saat: <input type="datetime-local" name="arrival_time" value="<?php echo htmlspecialchars($trip['arrival_time'] ?? ''); ?>" required></label>
    <label>Fiyat: <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($trip['price'] ?? ''); ?>" required></label>
    <label>Koltuk Sayısı: <input type="number" name="capacity" value="<?php echo htmlspecialchars($trip['capacity'] ?? ''); ?>" required></label>
    <button type="submit">Güncelle</button>
</form>

<?php include 'includes/footer.php'; ?>