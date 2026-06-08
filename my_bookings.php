<?php
include 'db_connect.php';

// Optional: you could add a simple search by name (here we show all recent)
$sql = "SELECT b.id, c.name AS court_name, b.customer_name, b.booking_date, b.time_slot
        FROM bookings b
        JOIN courts c ON b.court_id = c.id
        ORDER BY b.booking_date DESC, b.time_slot ASC
        LIMIT 50";
$stmt = $pdo->query($sql);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings – CourtBook</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>My Bookings</h1>
            <a href="index.php" class="back-link">← Back to Home</a>
        </header>

        <?php if (count($bookings) === 0): ?>
            <p>No bookings found.</p>
        <?php else: ?>
            <table class="bookings-table">
                <thead>
                    <tr>
                        <th>Court</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= htmlspecialchars($booking['court_name']) ?></td>
                        <td><?= htmlspecialchars($booking['customer_name']) ?></td>
                        <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                        <td><?= substr($booking['time_slot'], 0, 5) ?> - <?= date('H:i', strtotime($booking['time_slot']) + 3600) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>