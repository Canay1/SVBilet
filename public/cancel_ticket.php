<?php
include 'includes/auth.php';

if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$user_role = $_SESSION['role'];

if (!isset($_GET['id'])) {
    header('Location: my_tickets.php?msg=Geçersiz bilet ID');
    exit;
}

$ticket_id = $_GET['id'];

if ($user_role === 'user') {
    $stmt = $db->prepare("SELECT t.*, tr.departure_time FROM Tickets t 
                          JOIN Trips tr ON t.trip_id = tr.id 
                          WHERE t.id = :id AND t.user_id = :user");
    $stmt->execute([':id' => $ticket_id, ':user' => $_SESSION['user_id']]);
    $tick = $stmt->fetch();

    if (!$tick) {
        header('Location: my_tickets.php?msg=Bilet bulunamadı');
        exit;
    }

    $depart_time = new DateTime($tick['departure_time']);
    $now = new DateTime();
    $interval = $now->diff($depart_time);
    $time_diff = ($interval->days * 24 * 3600) + ($interval->h * 3600) + ($interval->i * 60) + $interval->s;

    if ($interval->invert == 0 && $time_diff > 3600) {
        $stmt = $db->prepare("UPDATE Tickets SET status = 'cancelled' WHERE id = :id");
        $stmt->execute([':id' => $tick['id']]);

        $stmt = $db->prepare("UPDATE User SET balance = balance + :price WHERE id = :user");
        $stmt->execute([':price' => $tick['total_price'], ':user' => $_SESSION['user_id']]);

        header('Location: my_tickets.php?msg=İptal edildi, ücret iade edildi');
    } else {
        header('Location: my_tickets.php?msg=Kalkışa 1 saatten az kaldı veya bilet geçmişte, iptal edilemez');
    }

}
elseif ($user_role === 'firma_admin') {
    $stmt = $db->prepare("SELECT t.*, tr.company_id FROM Tickets t 
                          JOIN Trips tr ON t.trip_id = tr.id 
                          WHERE t.id = :id");
    $stmt->execute([':id' => $ticket_id]);
    $tick = $stmt->fetch();

    if (!$tick || $tick['company_id'] != $_SESSION['company_id']) {
        header('Location: my_tickets.php?msg=Bu bilet bu firmaya ait değil');
        exit;
    }

    $stmt = $db->prepare("UPDATE Tickets SET status = 'cancelled' WHERE id = :id");
    $stmt->execute([':id' => $ticket_id]);

    header('Location: my_tickets.php?msg=Bilet firma tarafından iptal edildi');
}
else {
    header('Location: index.php');
    exit;
}
?>
