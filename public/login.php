<?php include 'includes/auth.php'; 
if (is_logged_in()) header('Location: index.php');
?>

<?php include 'includes/header.php'; ?>

<h1>Giriş Yap</h1>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Hatalı e-posta veya şifre!</p>
<?php endif; ?>

<form method="POST" action="includes/auth.php">
    <label>E-posta: <input type="email" name="email" required autofocus></label>
    <label>Şifre: <input type="password" name="password" required></label>
    <button type="submit">Giriş</button>
</form>

<p>Hesabınız yok mu? <a href="register.php">Kayıt Ol</a></p>

<?php include 'includes/footer.php'; ?>