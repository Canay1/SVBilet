<?php include 'includes/auth.php'; 
require_role('user');
if (!isset($_GET['id'])) header('Location: index.php');

$trip_id = $_GET['id'];
$available = get_available_seats($trip_id);

$stmt = $db->prepare("SELECT price FROM trips WHERE id = :id");
$stmt->execute(['id' => $trip_id]);
$price = $stmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seat = $_POST['seat'];
    $coupon = $_POST['coupon'] ?? '';
    
    $final_price = $price;
    if ($coupon) {
        $stmt = $db->prepare("SELECT * FROM coupons WHERE code = :code AND expiry_date > CURRENT_DATE AND used_count < usage_limit");
        $stmt->execute(['code' => $coupon]);
        $coup = $stmt->fetch();
        if ($coup) {
            $final_price *= (1 - $coup['discount_rate']);
            $db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = :id")->execute(['id' => $coup['id']]);
        }
    }
    
    if ($_SESSION['credit'] >= $final_price && in_array($seat, $available)) {
        $stmt = $db->prepare("INSERT INTO tickets (trip_id, user_id, seat_number, price_paid) VALUES (:trip, :user, :seat, :price)");
        $stmt->execute(['trip' => $trip_id, 'user' => $_SESSION['user_id'], 'seat' => $seat, 'price' => $final_price]);
        
        $db->prepare("UPDATE users SET credit = credit - :price WHERE id = :id")->execute(['price' => $final_price, 'id' => $_SESSION['user_id']]);
        header('Location: my_tickets.php');
    } else {
        echo '<p>Yetersiz kredi veya koltuk dolu.</p>';
    }
}
?>
<?php include 'includes/header.php'; ?>

<h1>Bilet Satın Al</h1>
<form method="POST">
    <label>Koltuk Seç: 
        <select name="seat" class="seat-select" required>
            <?php foreach ($available as $s): ?>
                <option value="<?php echo $s; ?>"><?php echo $s; ?></option>
            <?php endforeach; ?>
            <?php if (empty($available)): ?>
                <option disabled>Boş koltuk yok</option>
            <?php endif; ?>
        </select>
    </label>
    <label>Kupon Kodu: <input type="text" name="coupon" id="coupon"></label>
    <p>Fiyat: <?php echo $price; ?> TL (Kredi: <?php echo $_SESSION['credit']; ?>)</p>
    <button type="submit">Satın Al</button>
</form>

<?php include 'includes/footer.php'; ?>