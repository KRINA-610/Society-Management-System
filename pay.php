<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conn = new mysqli("localhost", "root", "", "society management system");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get POST values
    $name = $_POST["name"];
    $card_number = $_POST["card_number"];
    $exp_month = $_POST["exp_month"];
    $exp_year = $_POST["exp_year"];
    $cvc = $_POST["cvc"];
    $amount = $_POST["amount"];
    $method = "Credit Card";

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO payments (method, name, card_number, expiry_month, expiry_year, cvc, amount) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssd", $method, $name, $card_number, $exp_month, $exp_year, $cvc, $amount);

    if ($stmt->execute()) {
        echo "Payment saved successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Options - Maintenance</title>
    
    <!-- Bootstrap CSS (v4.5) -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- jQuery and Bootstrap JS (for dynamic features) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <style>
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin-top: 50px;
            padding: 40px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        h3 {
            text-align: center;
            color: #333;
            font-size: 32px;
            margin-bottom: 30px;
        }

        .form-control {
            border-radius: 10px;
            box-shadow: none;
            transition: all 0.3s ease-in-out;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 10px rgba(37, 117, 252, 0.5);
        }

        .input-group-text {
            background-color: #f4f4f4;
            border: none;
            border-radius: 8px;
            padding: 8px 15px;
        }

        .btn {
            border-radius: 25px;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn-block {
            font-size: 16px;
            padding: 14px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-danger {
            background-color: #f44336;
            border: none;
        }

        .btn-danger:hover {
            background-color: #e53935;
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: #4caf50;
            border: none;
        }

        .btn-success:hover {
            background-color: #45a049;
            transform: translateY(-2px);
        }

        .alert-info {
            background-color: #e7f4fe;
            color: #31708f;
            border-color: #bce8f1;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            padding-top: 40px;
            color: #777;
        }

        .footer a {
            color: #2575fc;
            text-decoration: none;
        }

        .input-group {
            margin-bottom: 20px;
        }

        /* Payment Methods (Credit Card and UPI) */
        .payment-options {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            text-align: center;
        }

        .payment-option {
            width: 45%;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #f4f4f4;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .payment-option:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .payment-option img {
            max-width: 60px;
            margin-bottom: 15px;
        }

        /* Responsive Styles */
        @media (max-width: 576px) {
            .container {
                padding: 20px;
                margin-top: 20px;
            }
            h3 {
                font-size: 28px;
            }
            .payment-options {
                flex-direction: column;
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

        <!-- Payment Options (Credit Card & UPI) -->
        <div class="payment-options">
            <!-- Credit Card Option -->
            <div class="payment-option" id="credit-card-option">
                <img src="C:\Users\Krina\Downloads\pngimg.com - credit_card_PNG122.png" alt="Credit Card Logo">
                <h5>Credit Card</h5>
                <p>Pay with your credit card securely.</p>
            </div>

            <!-- UPI Option -->
            <div class="payment-option" id="upi-option">
                <img src="C:\Users\Krina\Downloads\upi-icon.png" alt="UPI Logo">
                <h5>UPI</h5>
                <p>Pay with your UPI ID for instant payment.</p>
            </div>
        </div>

        <!-- Credit Card Payment Form -->
        <form autocomplete="off" id="credit-card-form" style="display: none;">
            <div class="form-group">
                <label for="cc_name">Card Holder's Name</label>
                <input type="text" class="form-control" id="cc_name" placeholder="Enter Card Holder's Name" required pattern="\w+ \w+.*">
            </div>

            <div class="form-group">
                <label for="cc_number">Card Number</label>
                <input type="text" class="form-control" id="cc_number" placeholder="Enter Card Number" maxlength="16" required pattern="\d{16}">
            </div>

            <div class="form-group row">
                <label class="col-md-12">Card Expiration</label>
                <div class="col-md-4">
                    <select class="form-control" name="cc_exp_mo" required>
                        <option value="01">01</option>
                        <option value="02">02</option>
                        <option value="03">03</option>
                        <option value="04">04</option>
                        <option value="05">05</option>
                        <option value="06">06</option>
                        <option value="07">07</option>
                        <option value="08">08</option>
                        <option value="09">09</option>
                        <option value="10">10</option>
                        <option value="11">11</option>
                        <option value="12">12</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-control" name="cc_exp_yr" required>
                        <option>2025</option>
                        <option>2026</option>
                        <option>2027</option>
                        <option>2028</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="CVC" maxlength="3" required pattern="\d{3}">
                </div>
            </div>

            <div class="form-group">
                <label for="cc_amount">Amount</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">₹</span>
                    </div>
                    <input type="text" class="form-control" id="cc_amount" placeholder="Amount" required>
                    <div class="input-group-append">
                        <span class="input-group-text">.00</span>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-block">Submit Credit Card Payment</button>
        </form>

        <!-- UPI Payment Form -->
        <form autocomplete="off" id="upi-form" style="display: none;">
            <div class="form-group">
                <label for="upi_id">Enter Your UPI ID</label>
                <input type="text" class="form-control" id="upi_id" placeholder="Enter UPI ID (example@upi)" required>
            </div>

            <div class="form-group">
                <label for="upi_amount">Amount</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">₹</span>
                    </div>
                    <input type="text" class="form-control" id="upi_amount" placeholder="Amount" required>
                    <div class="input-group-append">
                        <span class="input-group-text">.00</span>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-block">Submit UPI Payment</button>
        </form>

        <div class="footer">
            <p>&copy; 2025 Payment System | <a href="#">Privacy Policy</a></p>
        </div>
    </div>

    <script>
        // Toggle between Credit Card and UPI Payment Forms
        document.getElementById('credit-card-option').addEventListener('click', function() {
            document.getElementById('credit-card-form').style.display = 'block';
            document.getElementById('upi-form').style.display = 'none';
        });

        document.getElementById('upi-option').addEventListener('click', function() {
            document.getElementById('upi-form').style.display = 'block';
            document.getElementById('credit-card-form').style.display = 'none';
        });
    </script>
</body>
</html>