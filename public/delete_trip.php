<?php include 'includes/auth.php'; 
require_role('firma_admin');
if (isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM trips WHERE id = :id AND company_id = :cid");
    $stmt->execute(['id' => $_GET['id'], 'cid' => $user['company_id']]);
    header('Location: firma_panel.php');
}
?>