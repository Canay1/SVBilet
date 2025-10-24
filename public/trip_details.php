<?php include 'includes/auth.php'; 
if (!isset($_GET['id'])) header('Location: index.php');

$stmt = $db->prepare("SELECT * FROM trips WHERE id = :id");
$stmt->execute(['id' => $_GET['id']]);
$trip = $stmt->fetch();

if (!$trip) echo '<p>Sefer bulunamadı.</p>';
?>
<?php include 'includes/header.php'; ?>

<h1>Sefer Detayları</h1>
<p>Kalkış: <?php echo htmlspecialchars($trip['departure']); ?></p>
<p>Varış: <?php echo htmlspecialchars($trip['arrival']); ?></p>
<p>Tarih: <?php echo $trip['date']; ?> Saat: <?php echo $trip['time']; ?></p>
<p>Fiyat: <?php echo $trip['price']; ?> TL</p>
<p>Koltuk Sayısı: <?php echo $trip['seats_total']; ?></p>

<?php if (is_logged_in() && get_user_role() === 'user'): ?>
    <a href="buy_ticket.php?id=<?php echo $trip['id']; ?>">Bilet Satın Al</a>
<?php else: ?>
    <p>Bilet almak için <a href="login.php">giriş yapın</a>.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>