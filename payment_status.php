<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $payment_id = $_GET['id'];
    $sql = "SELECT * FROM user_payments WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Status</title>
</head>
<body>
    <h2>Payment Status for Payment ID: <?= $payment['id'] ?></h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($payment['name']) ?></p>
    <p><strong>Amount:</strong> ₹<?= number_format($payment['amount'], 2) ?></p>
    <p><strong>Method:</strong> <?= ucfirst($payment['method']) ?></p>
    <p><strong>Status:</strong> <?= $payment['status'] ?? 'Success' ?></p> <!-- Display Status -->

    <!-- You can add more details or actions as required -->
</body>
</html>

<?php $con->close(); ?>
