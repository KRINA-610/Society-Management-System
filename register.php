<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "society management system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $role = $conn->real_escape_string($_POST['role']);
    $age = $conn->real_escape_string($_POST['age']);
    $vehicle_no = $conn->real_escape_string($_POST['vehicle_no']);
    $address = $conn->real_escape_string($_POST['address']);


    // Insert data into the database
    $sql = "INSERT INTO register_form (fullname, mobile, email, password, role, age, vehicle_no, address)
    VALUES ('$fullname', '$mobile', '$email', '$password', '$role', '$age', '$vehicle_no', '$address')";


    if ($conn->query($sql) === TRUE) 
    echo "<script type='text/javascript'> alert('Successfully Register')</script>";

        }
        else
        {
            echo "<script type='text/javascript'> alert('Please Enter some Valid Information')</script>";
        }


// Close connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(135deg,rgb(20, 20, 20),rgba(17, 48, 223, 0.73));
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-start;
            color: white;
            position: relative;
            overflow: hidden;
            padding: 20px;
            animation: slideIn 1s forwards;
        }

        @keyframes shine {
            0% {
                background-position: -200%;
            }
            100% {
                background-position: 200%;
            }
        }

        .logo,
        .slogan {
            background: linear-gradient(270deg, #eee2e4, #ffffff, #1c1a1a);
            background-size: 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s infinite linear;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }

        .left-panel::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTAgYP37WL4_dww42t0P-v4SjUyrK2KWv2r_g&s') no-repeat center center/cover;
    opacity: 0.70;  /* Light Effect */
    z-index: 1;
}


        .logo {
            font-size: 50px;
            font-weight: bold;
            margin-bottom: 20px;
            z-index: 2;
        }

        .slogan {
            font-size: 24px;
            margin-bottom: 30px;
            z-index: 2;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
            }
            to {
                transform: translateX(0);
            }
        }

        .back {
            top: 34px;
            right: 40px;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            color: white;
            transition: 0.4s ease;
            position: fixed;
            padding: 7px;
            z-index: 999;
        }

        .back a {
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        #register-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            padding: 20px;
            width: 400px;
            z-index: 999;
            backdrop-filter: blur(10px);
        }

        .register-container {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
            padding: 20px;
            width: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .register-container:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        .register-container h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #ae0b2f;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .register-container input[type="text"],
        .register-container input[type="email"],
        .register-container input[type="password"],
        .register-container input[type="number"],
        .register-container select {
            width: calc(100% - 40px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        .register-container input[type="text"]:focus,
        .register-container input[type="email"]:focus,
        .register-container input[type="password"]:focus,
        .register-container input[type="number"]:focus,
        .register-container select:focus {
            border-color: #ae0b2f;
            outline: none;
            box-shadow: 0 0 5px rgba(174, 11, 47, 0.5);
        }

        .checkbox-label {
            color: white;
            margin-bottom: 15px;
            display: inline-block;
        }

        .register-container input[type="submit"] {
            width: calc(100% - 40px);
            padding: 10px;
            background-color: #ae0b2f;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .register-container input[type="submit"]:hover {
            background-color: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .create {
            text-align: center;
            margin-top: 15px;
            color: white;
        }

        .create a {
            color: #ae0b2f;
            text-decoration: none;
        }

        .create a:hover {
            text-decoration: underline;
        }

        .error {
            color: #ff0000;
            margin: 5px 0;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="left-panel"> 
        <div class="logo">Community Global!!</div>
        <div class="slogan">Join Your Community</div>
    </div>
    <button class="back"><a href="page.php">Back</a></button>
    <div id="register-container" class="register-container" align="center">
        <div class="bod">
            <h2>Register</h2>
            <form method="POST" id="registrationForm" onsubmit="return validateForm()">
                <input type="text" id="fullname" name="fullname" placeholder="Full Name" required>
                <div id="fullnameError" class="error"></div>

                <input type="text" id="mobile" name="mobile" placeholder="Mobile Number" required>
                <div id="mobileError" class="error"></div>

                <input type="email" id="email" name="email" placeholder="Email ID" required>
                <div id="emailError" class="error"></div>

                <input type="password" id="password" name="password" placeholder="Password" required>
                <div id="passwordError" class="error"></div>

                <label for="role"></label>
    <select id="role" name="role" required>
        <option value="">Select Role</option>
        <option value="admin">Admin</option>
        <option value="watchman">Watchman</option>
        <option value="user">User</option>
    </select>
    <div id="roleError" class="error"></div>


                <input type="number" id="age" name="age" placeholder="Age" required min="1">
                <div id="ageError" class="error"></div>

                <input type="text" id="vehicle_no" name="vehicle_no" placeholder="Vehicle Number" required>
<div id="vehicleError" class="error"></div>

<textarea id="address" name="address" placeholder="Address" required rows="3" style="width: calc(100% - 40px); border-radius: 5px; padding: 10px; margin-bottom: 15px;"></textarea>
<div id="addressError" class="error"></div>

                <label class="checkbox-label">
                    <input type="checkbox" id="license" name="license" required> I Agree to the terms and conditions
                </label>

                <br>
                <input type="submit" value="Submit">
                <br><br>
                <div class="create">
                    <span><a href="login.php" class="sign">Already registered?</a></span>
                </div>
            </form>
        </div>
    </div>

    <script>
       function validateForm() {
    let isValid = true;

    // Clear previous errors
    document.querySelectorAll('.error').forEach(error => error.textContent = '');

    // Full Name Validation
    const fullname = document.getElementById('fullname').value.trim();
    if (fullname.length < 3) {
        document.getElementById('fullnameError').textContent = 'Full Name must be at least 3 characters.';
        isValid = false;
    }

    // Mobile Number Validation
    const mobile = document.getElementById('mobile').value.trim();
    const mobileRegex = /^[0-9]{10}$/;
    if (!mobileRegex.test(mobile)) {
        document.getElementById('mobileError').textContent = 'Mobile Number must be 10 digits.';
        isValid = false;
    }

    // Email Validation
    const email = document.getElementById('email').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById('emailError').textContent = 'Please enter a valid email address.';
        isValid = false;
    }

    // Password Validation
    const password = document.getElementById('password').value.trim();
    if (password.length < 6) {
        document.getElementById('passwordError').textContent = 'Password must be at least 6 characters.';
        isValid = false;
    }

    // Age Validation
    const age = parseInt(document.getElementById('age').value, 10);
    if (age < 1 || age > 120) {
        document.getElementById('ageError').textContent = 'Please enter a valid age.';
        isValid = false;
    }

    // Vehicle Number Validation
    const vehicleNo = document.getElementById('vehicle_no').value.trim();
    if (vehicleNo.length < 5) {
        document.getElementById('vehicleError').textContent = 'Vehicle Number must be at least 5 characters.';
        isValid = false;
    }

    // Address Validation
    const address = document.getElementById('address').value.trim();
    if (address.length < 10) {
        document.getElementById('addressError').textContent = 'Address must be at least 10 characters long.';
        isValid = false;
    }

    return isValid;
}


    </script>
</body>

</html>