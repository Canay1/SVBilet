<?php include 'includes/auth.php'; 
require_role('admin');

if (!isset($_GET['id'])) {
    header('Location: coupon_management.php');
    exit;
}

$coup_id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM Coupons WHERE id = :id");
$stmt->execute([':id' => $coup_id]);
$coup = $stmt->fetch();

if (!$coup) {
    header('Location: coupon_management.php?msg=Kupon bulunamadı');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code']);
    $discount = floatval($_POST['discount']); 
    $usage_limit = intval($_POST['usage_limit']);
    $expire_date = $_POST['expire_date'];

    try {
        $stmt = $db->prepare("UPDATE Coupons SET code = :code, discount = :discount, usage_limit = :usage_limit, expire_date = :expire_date WHERE id = :id");
        $stmt->execute([
            ':code' => $code,
            ':discount' => $discount,
            ':usage_limit' => $usage_limit,
            ':expire_date' => $expire_date,
            ':id' => $coup_id
        ]);
        header('Location: coupon_management.php?msg=Kupon güncellendi');
        exit;
    } catch (PDOException $e) {
        $error_code = $e->getCode();
        if ($error_code == '23000') {
            echo '<p style="color:red;">Hata: Bu kupon kodu zaten var.</p>';
        } else {
            echo '<p style="color:red;">Hata: Kupon güncellenemedi. Detay: ' . htmlspecialchars($e->getMessage()) . ' (Hata Kodu: ' . $error_code . ')</p>';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<h1>Kupon Düzenle</h1>
<form method="POST">
    <label>Kupon Kodu: <input type="text" name="code" value="<?php echo htmlspecialchars($coup['code']); ?>" required></label><br>
    <label>İndirim Oranı (0.10 = %10): <input type="number" step="0.01" min="0" max="1" name="discount" value="<?php echo htmlspecialchars($coup['discount']); ?>" required></label><br>
    <label>Kullanım Limiti: <input type="number" name="usage_limit" value="<?php echo htmlspecialchars($coup['usage_limit']); ?>" required></label><br>
    <label>Son Kullanma Tarihi: <input type="date" name="expire_date" value="<?php echo htmlspecialchars($coup['expire_date']); ?>" required></label><br>
    <button type="submit">Güncelle</button>
</form>

<?php include 'includes/footer.php'; ?>