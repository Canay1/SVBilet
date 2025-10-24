<?php
include 'includes/auth.php';
require_role('admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: admin_panel.php?error=Geçersiz ID');
    exit;
}

$id = (int)$_GET['id'];

$stmt = $db->prepare("SELECT * FROM User WHERE id = :id AND role = 'firma_admin'");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: admin_panel.php?error=Kullanıcı bulunamadı');
    exit;
}

$companies_stmt = $db->prepare("SELECT id, name FROM Bus_Company");
$companies_stmt->execute();
$companies = $companies_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $company_id = !empty($_POST['company_id']) ? (int)$_POST['company_id'] : null;
    $new_password = $_POST['new_password'];

    if ($full_name === '' || $email === '') {
        $error = "Ad Soyad ve E-posta boş bırakılamaz.";
    } else {
        try {
            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $db->prepare("
                    UPDATE User 
                    SET full_name = :full_name, email = :email, company_id = :company_id, password = :password 
                    WHERE id = :id
                ");
                $update_stmt->execute([
                    ':full_name' => $full_name,
                    ':email' => $email,
                    ':company_id' => $company_id,
                    ':password' => $hashed_password,
                    ':id' => $id
                ]);
            } else {
                $update_stmt = $db->prepare("
                    UPDATE User 
                    SET full_name = :full_name, email = :email, company_id = :company_id 
                    WHERE id = :id
                ");
                $update_stmt->execute([
                    ':full_name' => $full_name,
                    ':email' => $email,
                    ':company_id' => $company_id,
                    ':id' => $id
                ]);
            }

            header('Location: admin_panel.php?success=Firma admin güncellendi');
            exit;
        } catch (PDOException $e) {
            $error = "Veritabanı hatası: " . $e->getMessage();
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<h1>Firma Admin Düzenle</h1>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
    <label>Ad Soyad:</label><br>
    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required><br><br>

    <label>E-posta:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>

    <label>Firma Seç:</label><br>
    <select name="company_id">
        <option value="">Atanmamış</option>
        <?php foreach ($companies as $company): ?>
            <option value="<?php echo $company['id']; ?>" 
                <?php if ($user['company_id'] == $company['id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($company['name']); ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Yeni Şifre (boş bırakırsan değişmez):</label><br>
    <input type="password" name="new_password"><br><br>

    <button type="submit">Güncelle</button>
    <a href="admin_panel.php">İptal</a>
</form>

<?php include 'includes/footer.php'; ?>
