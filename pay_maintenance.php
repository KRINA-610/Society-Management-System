<?php
session_start();
include 'db.php';

$method = $_POST['method'] ?? null;
$amount = $_POST['amount'] ?? null;

$name = $card_number = $expiry_month = $expiry_year = $cvc = $upi_id = null;

if ($method == 'credit') {
    $name = $_POST['name'];
    $card_number = $_POST['card_number'];
    $expiry_month = $_POST['expiry_month'];
    $expiry_year = $_POST['expiry_year'];
    $cvc = $_POST['cvc'];
} else {
    $upi_id = $_POST['upi_id'];
}

if ($method && $amount) {
    $stmt = $con->prepare("INSERT INTO user_payments (method, name, card_number, expiry_month, expiry_year, cvc, upi_id, amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssd", $method, $name, $card_number, $expiry_month, $expiry_year, $cvc, $upi_id, $amount);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Payment Successful!'); window.location.href='payment_history.php';</script>";
        exit();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Options - Maintenance</title>
    
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
            padding: 40px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        h3 {
            text-align: center;
            color: #333;
            font-size: 32px;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .btn {
            border-radius: 25px;
            font-weight: bold;
        }
        .payment-options {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }
        .payment-option {
            width: 45%;
            padding: 20px;
            border-radius: 10px;
            background-color: #f4f4f4;
            cursor: pointer;
            text-align: center;
        }
        .payment-option:hover {
            background-color: #eaeaea;
        }
        .payment-option img {
            max-width: 60px;
            margin-bottom: 15px;
        }
        @media (max-width: 576px) {
            .payment-options {
                flex-direction: column;
                align-items: center;
            }
            .payment-option {
                width: 100%;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Choose Your Payment Method</h3>
    <div class="alert alert-info">
        Select your preferred payment option to pay for maintenance.
    </div>

    <div class="payment-options">
        <div class="payment-option" id="credit-card-option">
            <img src="../images/credit_card.png" alt="Credit Card Logo">
            <h5>Credit Card</h5>
            <p>Pay with your credit card securely.</p>
        </div>
        <div class="payment-option" id="upi-option">
            <img src="../images/upi-icon.png" alt="UPI Logo">
            <h5>UPI</h5>
            <p>Pay with your UPI ID for instant payment.</p>
        </div>
    </div>

    <!-- Credit Card Payment Form -->
    <form method="POST" action="" id="credit-card-form" style="display: none;">
        <input type="hidden" name="method" value="credit">
        <input type="text" class="form-control" name="name" required placeholder="Card Holder Name">
        <input type="text" class="form-control" name="card_number" required placeholder="Card Number">

        <!-- Expiry -->
        <div class="row">
            <div class="col">
                <select name="expiry_month" class="form-control" required>
                    <option value="">Month</option>
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>">
                            <?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col">
                <select name="expiry_year" class="form-control" required>
                    <option value="">Year</option>
                    <?php for ($y = date('Y'); $y <= date('Y') + 10; $y++): ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <input type="text" class="form-control" name="cvc" required placeholder="CVC">
        <input type="text" class="form-control" name="amount" required placeholder="Amount">

        <button type="submit" class="btn btn-success btn-block">Submit Credit Card Payment</button>
    </form>

    <!-- UPI Payment Form -->
    <form method="POST" action="" id="upi-form" style="display: none;">
        <input type="hidden" name="method" value="upi">
        <input type="text" class="form-control" name="upi_id" required placeholder="Enter UPI ID">
        <input type="text" class="form-control" name="amount" required placeholder="Amount">
        <button type="submit" class="btn btn-success btn-block">Submit UPI Payment</button>
    </form>

    <div class="footer text-center mt-4">
        <p>&copy; 2025 Payment System | <a href="#">Privacy Policy</a></p>
    </div>
</div>

<script>
    document.getElementById('credit-card-option').addEventListener('click', function () {
        document.getElementById('credit-card-form').style.display = 'block';
        document.getElementById('upi-form').style.display = 'none';
    });

    document.getElementById('upi-option').addEventListener('click', function () {
        document.getElementById('upi-form').style.display = 'block';
        document.getElementById('credit-card-form').style.display = 'none';
    });
</script>

</body>
</html>