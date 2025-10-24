<?php include 'includes/auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$trip_id = (int)$_GET['id'];
$stmt = $db->prepare("SELECT * FROM Trips WHERE id = :id");
$stmt->execute([':id' => $trip_id]);
$trip = $stmt->fetch();

if (!$trip) {
    header('Location: index.php');
    exit;
}

$stmt = $db->prepare("SELECT bs.seat_number FROM Booked_Seats bs JOIN Tickets t ON bs.ticket_id = t.id WHERE t.trip_id = :trip_id AND t.status = 'active'");
$stmt->execute([':trip_id' => $trip_id]);
$occupied = $stmt->fetchAll(PDO::FETCH_COLUMN);

$capacity = $trip['capacity'];

$balance = 0;
$user_role = '';
if (isset($_SESSION['user_id'])) {
    $stmt = $db->prepare("SELECT balance, role FROM User WHERE id = :user_id");
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $user_data = $stmt->fetch();
    $balance = $user_data['balance'] ?? 0;
    $user_role = $user_data['role'] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['seat_number'], $_POST['coupon'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }

    if ($user_role !== 'user') {
        echo '<p style="color:red;">Kullanıcı profili ile oturum açın lütfen!</p>';
        return;
    }

    $seat_number = (int)$_POST['seat_number'];
    $coupon_code = trim($_POST['coupon']);

    $price = $trip['price'];
    $final_price = $price;

    if (!empty($coupon_code)) {
        $stmt = $db->prepare("SELECT id, discount, usage_limit FROM Coupons WHERE code = :code AND expire_date > CURRENT_TIMESTAMP");
        $stmt->execute([':code' => $coupon_code]);
        $coupon = $stmt->fetch();

        if ($coupon) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM User_Coupons WHERE coupon_id = :coupon_id AND user_id = :user_id");
            $stmt->execute([':coupon_id' => $coupon['id'], ':user_id' => $_SESSION['user_id']]);
            $user_usage_count = $stmt->fetchColumn();

            if ($user_usage_count < $coupon['usage_limit']) {
                $final_price = $price * (1 - $coupon['discount']);
                $db->prepare("INSERT INTO User_Coupons (coupon_id, user_id) VALUES (:coupon_id, :user_id)")->execute([':coupon_id' => $coupon['id'], ':user_id' => $_SESSION['user_id']]);
            } else {
                echo '<p style="color:red;">Geçersiz veya kullanım limiti dolu kupon!</p>';
                return;
            }
        } else {
            echo '<p style="color:red;">Geçersiz veya kullanım limiti dolu kupon!</p>';
            return;
        }
    }

    if ($balance < $final_price) {
        echo '<p style="color:red;">Yetersiz bakiye!</p>';
        return;
    }

    if (!in_array($seat_number, range(1, $capacity)) || in_array($seat_number, $occupied)) {
        echo '<p style="color:red;">Geçersiz veya dolu koltuk!</p>';
        return;
    }

    $stmt = $db->prepare("INSERT INTO Tickets (trip_id, user_id, status, total_price) VALUES (:trip_id, :user_id, 'active', :total_price)");
    $stmt->execute([':trip_id' => $trip_id, ':user_id' => $_SESSION['user_id'], ':total_price' => $final_price]);
    $ticket_id = $db->lastInsertId();

    $stmt = $db->prepare("INSERT INTO Booked_Seats (ticket_id, seat_number) VALUES (:ticket_id, :seat_number)");
    $stmt->execute([':ticket_id' => $ticket_id, ':seat_number' => $seat_number]);

    $db->prepare("UPDATE User SET balance = balance - :price WHERE id = :user_id")->execute([':price' => $final_price, ':user_id' => $_SESSION['user_id']]);

    header('Location: my_tickets.php');
    exit;
}
?>
<?php include 'includes/header.php'; ?>

<h1>Koltuk Seçimi - <?php echo htmlspecialchars($trip['departure_city']) . ' - ' . htmlspecialchars($trip['destination_city']); ?></h1>
<p>Fiyat: <?php echo $trip['price']; ?> TL</p>
<p>Bakiyeniz: <?php echo ($user_role === 'admin' || $user_role === 'firma_admin') ? 'Lütfen Kullanıcı Hesabınız İle Oturum Açınız' : (isset($_SESSION['user_id']) ? $balance . ' TL' : 'Oturum açmalısınız'); ?></p>

<div class="bus-layout">
    <?php
    $rows = ceil($capacity / 3);
    $seat = 1;
    for ($row = 1; $row <= $rows; $row++) {
        echo '<div class="bus-row">';
        if ($seat <= $capacity) {
            $class = in_array($seat, $occupied) ? 'occupied' : 'available';
            echo '<div class="seat left ' . $class . '" data-seat="' . $seat . '"><span>' . $seat . '</span></div>';
            $seat++;
        }
        echo '<div class="right-seats">';
        for ($i = 0; $i < 2 && $seat <= $capacity; $i++) {
            $class = in_array($seat, $occupied) ? 'occupied' : 'available';
            echo '<div class="seat right ' . $class . '" data-seat="' . $seat . '"><span>' . $seat . '</span></div>';
            $seat++;
        }
        echo '</div>';
        echo '</div>';
    }
    ?>
</div>

<div class="purchase-form" style="display:none;">
    <h2>Satın Alma</h2>
    <form method="POST" id="purchaseForm">
        <input type="hidden" name="seat_number" id="selectedSeat">
        <label>Kupon Kodu (opsiyonel): <input type="text" name="coupon"></label>
        <button type="submit" id="purchaseButton">Satın Al</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat.available');
    const purchaseForm = document.querySelector('.purchase-form');
    const purchaseButton = document.getElementById('purchaseButton');

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            document.querySelectorAll('.seat').forEach(s => s.classList.remove('selected'));
            seat.classList.add('selected');
            document.getElementById('selectedSeat').value = seat.dataset.seat;
            purchaseForm.style.display = 'block';
        });
    });

    purchaseForm.addEventListener('submit', (e) => {
        if (!document.querySelector('.seat.selected')) {
            e.preventDefault();
            alert('Lütfen bir koltuk seçin!');
            return;
        }
        <?php if ($user_role === 'admin' || $user_role === 'firma_admin') { ?>
            e.preventDefault();
            alert('Kullanıcı profili ile oturum açın lütfen!');
        <?php } else if (!isset($_SESSION['user_id'])) { ?>
            e.preventDefault();
            window.location.href = 'login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>';
        <?php } ?>
    });
});
</script>

<?php include 'includes/footer.php'; ?>