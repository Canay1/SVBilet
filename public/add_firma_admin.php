<?php include 'includes/auth.php'; 
require_role('admin');

$stmt = $db->prepare("SELECT * FROM Bus_Company");
$stmt->execute();
$companies = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $company_id = $_POST['company_id'];
    
    try {
        $stmt = $db->prepare("INSERT INTO User (full_name, email, password, role, company_id, created_at) VALUES (:full_name, :email, :pass, 'firma_admin', :cid, CURRENT_TIMESTAMP)");
        $stmt->execute([
            ':full_name' => $username, 
            ':email' => $username . '@otobus.com', 
            ':pass' => $password,
            ':cid' => $company_id
        ]);
        header('Location: admin_panel.php?msg=Firma Admin eklendi');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') { 
            echo '<p style="color:red;">Hata: E-posta veya kullanıcı adı zaten var.</p>';
        } else {
            echo '<p style="color:red;">Hata: ' . $e->getMessage() . '</p>';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<h1>Yeni Firma Admin Ekle ve Ata</h1>
<form method="POST">
    <label>Kullanıcı Adı: <input type="text" name="username" required></label>
    <label>Şifre: <input type="password" name="password" required></label>
    <label>Firma Seç: 
        <select name="company_id" required>
            <?php foreach ($companies as $comp): ?>
                <option value="<?php echo $comp['id']; ?>"><?php echo htmlspecialchars($comp['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Ekle ve Ata</button>
</form>

<?php include 'includes/footer.php'; ?>