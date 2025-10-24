<?php include 'includes/auth.php'; 
require_role('firma_admin');

$company_id = $user['company_id']; 

$stmt = $db->prepare("SELECT * FROM Trips WHERE company_id = :cid");
$stmt->execute([':cid' => $company_id]);
$trips = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<h1>Firma Paneli</h1>
<a href="add_trip.php">Yeni Sefer Ekle</a>
<table>
    <tr><th>ID</th><th>Kalkış</th><th>Varış</th><th>Tarih</th><th>Saat</th><th>Fiyat</th><th>Koltuk</th><th>İşlem</th></tr>
    <?php foreach ($trips as $trip): ?>
        <tr>
            <td><?php echo $trip['id']; ?></td>
            <td><?php echo htmlspecialchars($trip['departure_city'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($trip['destination_city'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($trip['departure_time'] ?? '')) ?? ''); ?></td>
            <td><?php echo htmlspecialchars(date('H:i', strtotime($trip['departure_time'] ?? '')) ?? ''); ?></td>
            <td><?php echo htmlspecialchars($trip['price'] ?? '') . ' TL'; ?></td>
            <td><?php echo htmlspecialchars($trip['capacity'] ?? ''); ?></td>
            <td><a href="edit_trip.php?id=<?php echo $trip['id']; ?>">Düzenle</a> | <a href="delete_trip.php?id=<?php echo $trip['id']; ?>">Sil</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>