<?php
session_start();
include 'db.php';

// Fetch all successful payments
$sql = "SELECT * FROM user_payments ORDER BY id DESC";
$result = $con->query($sql);

$sql = "UPDATE user_payments SET status = 'Completed' WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $payment_id);
$stmt->execute();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Payment History</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .table {
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Payment Records</h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Method</th>
                    <th>Name / UPI</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= ucfirst($row['method']) ?></td>
                        <td>
                            <?= $row['method'] == 'credit' ? htmlspecialchars($row['name']) : htmlspecialchars($row['upi_id']) ?>
                        </td>
                        <td>₹<?= number_format($row['amount'], 2) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($row['created_at'] ?? 'now')) ?></td>
                        
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            No payments found.
        </div>
    <?php endif; ?>

</div>
</body>
</html>