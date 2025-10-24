<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilet Satın Alma Platformu</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="logo">
                <a href="../index.php">
                    <img src="../assets/images/logo.png" alt="Bilet Platformu" class="logo-img">
                </a>
            </div>

            <nav class="middle-nav">
                <?php if (is_logged_in()): ?>
                    <?php if (get_user_role() === 'firma_admin'): ?>
                        <a href="../firma_panel.php" class="nav-btn">Firma Paneli</a>
                    <?php elseif (get_user_role() === 'admin'): ?>
                        <a href="../admin_panel.php" class="nav-btn">Admin Paneli</a>
                        <a href="../coupon_management.php" class="nav-btn">Kupon Yönetimi</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <nav class="auth-nav">
                <?php if (!is_logged_in()): ?>
                    <a href="../login.php" class="auth-link">Giriş Yap</a>
                    <span class="divider">|</span>
                    <a href="../register.php" class="auth-link">Kayıt Ol</a>
                <?php else: ?>
                    <?php if (get_user_role() !== 'admin'): ?>
                        <a href="../my_tickets.php" class="auth-link">Hesabım</a>
                        <span class="divider">|</span>
                    <?php endif; ?>
                    <a href="../logout.php" class="auth-link">Çıkış Yap</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
