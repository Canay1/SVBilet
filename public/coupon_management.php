<?php include 'includes/auth.php'; 
require_role('admin');

$stmt = $db->prepare("SELECT * FROM Coupons");
$stmt->execute();
$coupons = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<h1>İndirim Kuponu Yönetimi</h1>
<a href="add_coupon.php">Yeni Kupon Ekle</a>
<table>
    <tr><th>ID</th><th>Kod</th><th>İndirim Oranı</th><th>Kullanım Limiti</th><th>Son Kullanma Tarihi</th><th>Oluşturulma Tarihi</th><th>İşlem</th></tr>
    <?php foreach ($coupons as $coup): ?>
        <tr>
            <td><?php echo $coup['id']; ?></td>
            <td><?php echo htmlspecialchars($coup['code']); ?></td>
            <td><?php echo $coup['discount'] * 100; ?>%</td>
            <td><?php echo $coup['usage_limit']; ?></td>
            <td><?php echo $coup['expire_date']; ?></td>
            <td><?php echo $coup['created_at']; ?></td>
            <td>
                <a href="edit_coupon.php?id=<?php echo $coup['id']; ?>">Düzenle</a> |
                <a href="delete_coupon.php?id=<?php echo $coup['id']; ?>" onclick="return confirm('Silmek istiyor musunuz?');">Sil</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>