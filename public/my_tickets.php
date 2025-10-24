<?php
include 'includes/auth.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_role = $_SESSION['role'];

if ($user_role === 'user') {
    $stmt = $db->prepare("SELECT t.*, tr.departure_city, tr.destination_city, tr.departure_time, tr.price, bs.seat_number FROM Tickets t JOIN Trips tr ON t.trip_id = tr.id JOIN Booked_Seats bs ON t.id = bs.ticket_id WHERE t.user_id = :user AND t.status = 'active'");
    $stmt->execute([':user' => $_SESSION['user_id']]);
    $tickets = $stmt->fetchAll();

    $balance_stmt = $db->prepare("SELECT balance FROM User WHERE id = :user_id");
    $balance_stmt->execute([':user_id' => $_SESSION['user_id']]);
    $balance = $balance_stmt->fetchColumn();
} elseif ($user_role === 'firma_admin') {
    $stmt = $db->prepare("SELECT t.*, tr.departure_city, tr.destination_city, tr.departure_time, tr.price, bs.seat_number, u.full_name AS passenger_name FROM Tickets t JOIN Trips tr ON t.trip_id = tr.id JOIN Booked_Seats bs ON t.id = bs.ticket_id JOIN User u ON t.user_id = u.id WHERE tr.company_id = :company_id AND t.status = 'active'");
    $stmt->execute([':company_id' => $_SESSION['company_id']]);
    $tickets = $stmt->fetchAll();

    $balance = null; 
    // header('Location: index.php'); // Bu satırı kaldırın
    // exit; // Bu satırı kaldırın
}
?>

<?php include 'includes/header.php'; ?>

<h1><?php echo $user_role === 'user' ? 'Biletlerim' : 'Satılmış Biletler'; ?></h1>
<?php if ($user_role === 'user'): ?>
    <p>Bakiye: <?php echo $balance; ?> TL</p>
<?php endif; ?>
<table id="ticketsTable">
    <tr><th>ID</th><th>Sefer</th><?php if ($user_role === 'firma_admin'): ?><th>Yolcu</th><?php endif; ?><th>Koltuk</th><th>Fiyat</th><th>İşlem</th></tr>
    <?php foreach ($tickets as $tick): ?>
        <?php
        $depart_time = new DateTime($tick['departure_time']);
        $now = new DateTime();
        $interval = $now->diff($depart_time);
        $time_diff = ($interval->days * 24 * 3600) + ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
        $is_cancellable = ($user_role === 'firma_admin') || ($interval->invert == 0 && $time_diff > 3600);
        ?>
        <tr data-depart-time="<?php echo $depart_time->format('Y-m-d H:i:s'); ?>">
            <td><?php echo $tick['id']; ?></td>
            <td><?php echo htmlspecialchars($tick['departure_city']) . ' - ' . htmlspecialchars($tick['destination_city']) . ' (' . $tick['departure_time'] . ')'; ?></td>
            <?php if ($user_role === 'firma_admin'): ?>
                <td><?php echo htmlspecialchars($tick['passenger_name']); ?></td>
            <?php endif; ?>
            <td><?php echo $tick['seat_number']; ?></td>
            <td><?php echo $tick['total_price']; ?> TL</td>
            <td>
                <?php if ($user_role === 'user'): ?>
                    <a href="download_pdf.php?id=<?php echo $tick['id']; ?>">PDF İndir</a> |
                <?php endif; ?>
                <a href="cancel_ticket.php?id=<?php echo $tick['id']; ?>" class="cancel-link" data-ticket-id="<?php echo $tick['id']; ?>" <?php echo !$is_cancellable ? 'disabled' : ''; ?>>
                    İptal Et
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<script>
document.addEventListener('DOMContentLoaded', () => {
    function updateCancelLinks() {
        const now = new Date();
        document.querySelectorAll('.cancel-link').forEach(link => {
            const ticketRow = link.closest('tr');
            const departTimeStr = ticketRow.getAttribute('data-depart-time');
            const departTime = new Date(departTimeStr);
            const diffMs = departTime - now;
            const diffSeconds = Math.floor(diffMs / 1000);

            <?php if ($user_role === 'user'): ?>
                if (diffSeconds <= 3600 || diffSeconds < 0) {
                    link.disabled = true;
                    link.style.color = '#ccc';
                    link.style.cursor = 'not-allowed';
                    link.addEventListener('click', (e) => e.preventDefault());
                } else {
                    link.disabled = false;
                    link.style.color = '';
                    link.style.cursor = 'pointer';
                    link.removeEventListener('click', (e) => e.preventDefault());
                }
            <?php else: ?>
                link.disabled = false;
                link.style.color = '';
                link.style.cursor = 'pointer';
            <?php endif; ?>
        });
    }

    updateCancelLinks();
    setInterval(updateCancelLinks, 60000);
});
</script>

<?php include 'includes/footer.php'; ?>