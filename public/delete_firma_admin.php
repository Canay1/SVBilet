<?php
include 'includes/auth.php';
require_role('admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: admin_panel.php?msg=' . urlencode('Geçersiz kullanıcı ID'));
    exit;
}

$user_id = (int) $_GET['id'];

try {
    $stmt = $db->prepare("SELECT id, full_name FROM User WHERE id = :id AND role = 'firma_admin'");
    $stmt->execute([':id' => $user_id]);
    $user = $stmt->fetch();

    if (!$user) {
        header('Location: admin_panel.php?msg=' . urlencode('Kullanıcı bulunamadı veya firma admin değil'));
        exit;
    }

    $stmt = $db->prepare("DELETE FROM User WHERE id = :id");
    $stmt->execute([':id' => $user_id]);

    header('Location: admin_panel.php?msg=' . urlencode('Firma admin ' . $user['full_name'] . ' başarıyla silindi'));
    exit;

} catch (PDOException $e) {
    header('Location: admin_panel.php?msg=' . urlencode('Hata: ' . $e->getMessage()));
    exit;
}
?>