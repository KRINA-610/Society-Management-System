

<?php

$mobile = isset($_POST['mobile']) ? $_POST['mobile'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$profile_pic = isset($_FILES['profile_pic']) ? $_FILES['profile_pic'] : null;


session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_email'])) {
    die("Unauthorized access. Please login first.");
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "society management system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get email from session
$email = $_SESSION['user_email'];

// Fetch logged-in user data
$sql = "SELECT * FROM register_form WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("No user found with email: " . $email);
}

// Update profile logic (if form is submitted)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize form inputs
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $address = $conn->real_escape_string($_POST['address']);
    $age = $conn->real_escape_string($_POST['age']);
    $email = $conn->real_escape_string($_POST['email']);
    $vehicle_no = $conn->real_escape_string($_POST['vehicle_no']);

    // Handle profile picture upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $profile_pic = $_FILES['profile_pic']['name'];
        // Move the uploaded file to the desired directory
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], "uploads/" . $profile_pic);
    } else {
        // Keep existing profile pic if no new image is uploaded
        $profile_pic = $user['profile_pic'];
    }

    // Update query
    $update_sql = "UPDATE register_form SET fullname = ?, mobile = ?, address = ?, age = ?, email = ?, vehicle_no = ?, profile_pic = ? WHERE email = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssssss", $fullname, $mobile, $address, $age, $email, $vehicle_no);
    if ($stmt->execute()) {
        $message = "Profile updated successfully!";
    } else {
        $message = "Error updating profile. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile</title>
<style>
    /* Your existing CSS code remains the same */
    body {
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #c3dafe, #4b0082);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        max-width: 550px;
        margin: 20px auto;
        background: #ffffff;
        padding: 10px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        font-size: 25px;
        color: #333;
        margin-bottom: 30px;
    }

    .profile-photo {
        text-align: center;
        margin-bottom: 20px;
    }

    .profile-photo img {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #4a90e2;
    }

    .profile-photo input {
        margin-top: 10px;
        padding: 8px 16px;
        background-color: #4a90e2;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .profile-photo input:hover {
        background-color: #357ABD;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 20px;
    }

    .input-box {
        flex: 1 1 45%;
        display: flex;
        flex-direction: column;
    }

    label {
        font-size: 14px;
        margin-bottom: 6px;
        color: #555;
    }

    input, select, textarea {
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        outline: none;
        background-color: #f9f9f9;
        transition: 0.3s ease;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #4a90e2;
        background-color: #fff;
        box-shadow: 0 0 5px rgba(74, 144, 226, 0.5);
    }

    input:hover, select:hover, textarea:hover {
        border-color: #4a90e2;
        background-color: #ffffff;
    }

    button {
        margin-top: 30px;
        width: 90%;
        padding: 14px;
        border: none;
        background: #4a90e2;
        color: #fff;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s ease;
    }

    button:hover {
        background: #357ABD;
        transform: translateY(-2px);
    }

    .container {
        animation: slideIn 0.8s ease-in-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media(max-width:768px){
        .input-box {
            flex: 1 1 100%;
        }
    }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Profile</h2>
    <!-- Profile Photo Upload -->
    <div class="profile-photo">
        <img id="profilePic" src="../images/person.jpg" alt="Profile Photo">
        <br>
        <input type="file" name="profile_pic" accept="image/*" onchange="loadFile(event)">
    </div>

    <!-- Form to Update Profile -->
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="input-box">
                <label>Full Name</label>
                <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
            </div>

            <div class="input-box">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['mobile']) ?>" required>
            </div>
        </div>

        
        <div class="row">
            <div class="input-box">
                <label>Address</label>
                <textarea name="address" required><?= htmlspecialchars($user['address']) ?></textarea>
            </div>
            <div class="input-box">
                <label>Age</label>
                <input type="text" name="age" value="<?= htmlspecialchars($user['age']) ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="input-box">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>
        </div>

        <div class="row">
            <div class="input-box">
                <label>Vehicle Number</label>
                <input type="text" name="vehical_no" value="<?= htmlspecialchars($user['vehicle_no']) ?>" required>
            </div>
        </div>

        <button type="submit">Update Profile</button>

        <?php if (isset($message)): ?>
            <p><?= $message ?></p>
        <?php endif; ?>
    </form>
</div>

<script>
var loadFile = function(event) {
    var image = document.getElementById('profilePic');
    image.src = URL.createObjectURL(event.target.files[0]);
};
</script>

</body>
</html>
