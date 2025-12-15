<?php
session_start();
include 'db.php';

// ✅ Optional: Check admin is logged in
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: admin_login.php");
//     exit();
// }

// ✅ Fetch all payments (Visitor Payment History)
$sql = "SELECT * FROM user_payments ORDER BY id DESC";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Visitor Payment History</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #e1bee7);
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            color: #4a148c;
        }
        .table thead {
            background-color: #6a1b9a;
            color: white;
        }
        .table tbody tr:hover {
            background-color: #f3e5f5;
        }
        .alert {
            margin-top: 20px;
            font-weight: 600;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🧾 Resident Payment Records</h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Method</th>
                    <th>Name / UPI</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= ucfirst($row['method']) ?></td>
                        <td><?= $row['method'] === 'credit' ? htmlspecialchars($row['name']) : htmlspecialchars($row['upi_id']) ?></td>
                        <td>₹<?= number_format($row['amount'], 2) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($row['created_at'] ?? 'now')) ?></td>
                        <td><?= $payment['status'] ?? 'Success' ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No visitor payments found.</div>
    <?php endif; ?>
</div>

</body>
</html>

<?php $con->close(); ?>
