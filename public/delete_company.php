<?php include 'includes/auth.php'; 
require_role('admin');

if (!isset($_GET['id'])) {
    header('Location: admin_panel.php');
    exit;
}

$comp_id = $_GET['id'];

$stmt = $db->prepare("DELETE FROM Trips WHERE company_id = :company_id");
$stmt->execute([':company_id' => $comp_id]);

$stmt = $db->prepare("UPDATE User SET company_id = NULL WHERE company_id = :company_id AND role = 'firma_admin'");
$stmt->execute([':company_id' => $comp_id]);

$stmt = $db->prepare("DELETE FROM Bus_Company WHERE id = :id");
$stmt->execute([':id' => $comp_id]);

header('Location: admin_panel.php?msg=Firma silindi');
exit;
?>