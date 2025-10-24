<?php
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_user_role() {
    return $_SESSION['role'] ?? 'visitor';
}

function require_role($role) {
    if (get_user_role() !== $role) {
        header('Location: login.php');
        exit;
    }
}

function hash_password($pass) {
    return password_hash($pass, PASSWORD_DEFAULT);
}

function verify_password($pass, $hash) {
    return password_verify($pass, $hash);
}

function get_available_seats($trip_id) {
    global $db;
    $stmt = $db->prepare("SELECT seat_number FROM tickets WHERE trip_id = :id AND status = 'active'");
    $stmt->execute(['id' => $trip_id]);
    $occupied = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $stmt = $db->prepare("SELECT seats_total FROM trips WHERE id = :id");
    $stmt->execute(['id' => $trip_id]);
    $total = $stmt->fetchColumn();
    
    $available = [];
    for ($i = 1; $i <= $total; $i++) {
        if (!in_array($i, $occupied)) $available[] = $i;
    }
    return $available;
}

?>