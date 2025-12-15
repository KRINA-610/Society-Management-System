<?php
echo '<pre>'; print_r($_POST); echo '</pre>'; // REMOVE this after testing

$host = "localhost";
$user = "root";
$pass = "";
$db = "society management system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$method = $_POST['method'] ?? null;
$amount = $_POST['amount'] ?? null;

if (!$method || !$amount) {
    die("Missing payment method or amount.");
}

$name = $card_number = $exp_month = $exp_year = $cvc = $upi_id = null;

if ($method === "Credit Card") {
    $name = $_POST['name'] ?? null;
    $card_number = $_POST['card_number'] ?? null;
    $exp_month = $_POST['exp_month'] ?? null;
    $exp_year = $_POST['exp_year'] ?? null;
    $cvc = $_POST['cvc'] ?? null;
} elseif ($method === "UPI") {
    $upi_id = $_POST['upi_id'] ?? null;
}

$stmt = $conn->prepare("INSERT INTO payments (method, name, card_number, expiry_month, expiry_year, cvc, upi_id, amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssd", $method, $name, $card_number, $exp_month, $exp_year, $cvc, $upi_id, $amount);

if ($stmt->execute()) {
    echo "Payment successful!";
} else {
    echo "Database error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
