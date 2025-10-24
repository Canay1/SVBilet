<?php include 'includes/auth.php'; 
if (is_logged_in()) header('Location: index.php');
?>

<?php include 'includes/header.php'; ?>

<h1>Kayıt Ol</h1>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['password'])) {
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $db->prepare("INSERT INTO User (full_name, email, password, role, balance, created_at) VALUES (:full_name, :email, :password, 'user', 100.0, CURRENT_TIMESTAMP)");
        $stmt->execute([':full_name' => $email, ':email' => $email, ':password' => $password]); 
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') { 
            echo '<p style="color:red;">Bu e-posta zaten alınmış!</p>';
        } else {
            echo '<p style="color:red;">Kayıt hatası: ' . $e->getMessage() . '</p>';
        }
    }
}
?>

<form method="POST">
    <label>E-posta: <input type="email" name="email" required></label>
    <label>Şifre: <input type="password" name="password" required></label>
    <button type="submit">Kayıt</button>
</form>

<?php include 'includes/footer.php'; ?>