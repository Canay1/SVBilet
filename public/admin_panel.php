<?php include 'includes/auth.php'; 
require_role('admin');

$stmt = $db->prepare("SELECT * FROM Bus_Company");
$stmt->execute();
$companies = $stmt->fetchAll();

$firma_admins_stmt = $db->prepare("SELECT u.id, u.full_name AS username, c.name AS company_name FROM User u LEFT JOIN Bus_Company c ON u.company_id = c.id WHERE u.role = 'firma_admin'");
$firma_admins_stmt->execute();
$firma_admins = $firma_admins_stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<h1>Admin Paneli</h1>

<h2>Otobüs Firmaları</h2>
<a href="add_company.php">Yeni Firma Ekle</a>
<table>
    <tr><th>ID</th><th>İsim</th><th>İşlem</th></tr>
    <?php foreach ($companies as $comp): ?>
        <tr>
            <td><?php echo $comp['id']; ?></td>
            <td><?php echo htmlspecialchars($comp['name']); ?></td>
            <td>
                <a href="edit_company.php?id=<?php echo $comp['id']; ?>">Düzenle</a> |
                <a href="delete_company.php?id=<?php echo $comp['id']; ?>" onclick="return confirm('Silmek istiyor musunuz?');">Sil</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Firma Admin Kullanıcıları</h2>
<a href="add_firma_admin.php">Yeni Firma Admin Ekle</a>
<table>
    <tr><th>ID</th><th>Kullanıcı Adı</th><th>Atanan Firma</th><th>İşlem</th></tr>
    <?php foreach ($firma_admins as $fa): ?>
        <tr>
            <td><?php echo $fa['id']; ?></td>
            <td><?php echo htmlspecialchars($fa['username']); ?></td>
            <td><?php echo htmlspecialchars($fa['company_name'] ?? 'Atanmamış'); ?></td>
            <td>
                <a href="edit_firma_admin.php?id=<?php echo $fa['id']; ?>">Düzenle</a> |
                <a href="delete_firma_admin.php?id=<?php echo $fa['id']; ?>" onclick="return confirm('Silmek istiyor musunuz?');">Sil</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>