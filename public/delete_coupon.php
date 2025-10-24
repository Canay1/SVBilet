<?php include 'includes/auth.php'; 
require_role('admin');
if (!isset($_GET['id'])) header('Location: coupon_management.php');

$coup_id = $_GET['id'];
$stmt = $db->prepare("DELETE FROM coupons WHERE id = :id");
$stmt->execute(['id' => $coup_id]);
header('Location: coupon_management.php?msg=Kupon silindi');
?>