<?php include 'includes/auth.php'; 
require_role('firma_admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("INSERT INTO Trips (company_id, departure_city, destination_city, departure_time, arrival_time, price, capacity) VALUES (:cid, :dep_city, :dest_city, :dep_time, :arr_time, :price, :cap)");
    $stmt->execute([
        ':cid' => $user['company_id'],
        ':dep_city' => $_POST['departure_city'],
        ':dest_city' => $_POST['destination_city'],
        ':dep_time' => $_POST['departure_time'],
        ':arr_time' => $_POST['arrival_time'],
        ':price' => $_POST['price'],
        ':cap' => $_POST['capacity']
    ]);
    header('Location: firma_panel.php');
    exit;
}
?>
<?php include 'includes/header.php'; ?>

<h1>Yeni Sefer Ekle</h1>
<form method="POST">
    <label>Kalkış Noktası: <input type="text" name="departure_city" required></label>
    <label>Varış Noktası: <input type="text" name="destination_city" required></label>
    <label>Kalkış Tarihi/Saat: <input type="datetime-local" name="departure_time" required></label>
    <label>Varış Tarihi/Saat: <input type="datetime-local" name="arrival_time" required></label>
    <label>Ücret: <input type="number" name="price" step="0.01" min="0" required></label>
    <label>Kapasite: <input type="number" name="capacity" min="1" required></label>
    <button type="submit">Ekle</button>
</form>

<?php include 'includes/footer.php'; ?>