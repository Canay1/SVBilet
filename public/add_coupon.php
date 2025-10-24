<?php include 'includes/auth.php'; 
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code']);
    $discount = floatval($_POST['discount_rate']); 
    $usage_limit = intval($_POST['usage_limit']);
    $expire_date = $_POST['expiry_date']; 

    try {
        $stmt = $db->prepare("INSERT INTO Coupons (code, discount, usage_limit, expire_date, created_at) VALUES (:code, :discount, :usage_limit, :expire_date, CURRENT_TIMESTAMP)");
        $stmt->execute([
            ':code' => $code,
            ':discount' => $discount,
            ':usage_limit' => $usage_limit,
            ':expire_date' => $expire_date
        ]);
        header('Location: coupon_management.php?msg=Kupon eklendi');
        exit;
    } catch (PDOException $e) {
        $error_code = $e->getCode();
        if ($error_code == '23000') { 
            echo '<p style="color:red;">Hata: Bu kupon kodu zaten var.</p>';
        } else {
            echo '<p style="color:red;">Hata: Kupon eklenemedi. Detay: ' . htmlspecialchars($e->getMessage()) . ' (Hata Kodu: ' . $error_code . ')</p>';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<h1>Yeni İndirim Kuponu Ekle</h1>
<form method="POST">
    <label>Kupon Kodu: <input type="text" name="code" required></label><br>
    <label>İndirim Oranı (0.10 = %10): <input type="number" step="0.01" min="0" max="1" name="discount_rate" required></label><br>
    <label>Kullanım Limiti: <input type="number" name="usage_limit" required></label><br>
    <label>Son Kullanma Tarihi: <input type="date" name="expiry_date" required></label><br>
    <button type="submit">Ekle</button>
</form>

<?php include 'includes/footer.php'; ?>