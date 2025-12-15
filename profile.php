<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    die("Unauthorized access. Please login first.");
}

$conn = new mysqli("localhost", "root", "", "society management system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_SESSION['user_email'];
$sql = "SELECT * FROM register_form WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("No user found with email: " . $email);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Profile</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"/>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e3f2fd, #bbdefb);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .profile-container {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 700px;
      width: 100%;
      text-align: center;
      animation: scaleIn 0.6s ease;
    }

    @keyframes scaleIn {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    .profile-photo {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid #1976d2;
      margin-bottom: 20px;
      transition: transform 0.3s ease;
    }

    .profile-photo:hover {
      transform: scale(1.05);
    }

    .card {
      display: flex;
      align-items: center;
      justify-content: left;
      padding: 12px 0;
      border-bottom: 1px solid #eee;
      transition: background 0.3s;
    }

    .card:hover {
      background: #f1faff;
      border-radius: 10px;
    }

    .card i {
      font-size: 20px;
      color: #1976d2;
      margin-right: 15px;
      width: 30px;
    }

    .label {
      font-weight: 600;
      color: #333;
      width: 140px;
      text-align: left;
    }

    .value {
      flex: 1;
      color: #555;
      text-align: left;
    }

    .card-container {
      text-align: left;
    }

    .edit-btn {
      padding: 12px 30px;
      background: linear-gradient(135deg, #1976d2, #0d47a1);
      color: white;
      border: none;
      border-radius: 50px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
      text-transform: uppercase;
      transition: background 0.3s ease, transform 0.3s ease;
    }

    .edit-btn:hover {
      background: linear-gradient(135deg, #0d47a1, #1976d2);
      transform: scale(1.05);
    }
  </style>
</head>
<body>

<div class="profile-container">
  <img src="../images/icon.png" alt="Profile Photo" class="profile-photo" />
  
  <div class="card-container">
    <div class="card"><i class="fas fa-user"></i> <div class="label">Full Name:</div> <div class="value"><?= htmlspecialchars($user['fullname'] ?? 'Not Available') ?></div></div>
    <div class="card"><i class="fas fa-phone"></i> <div class="label">Mobile:</div> <div class="value"><?= htmlspecialchars($user['mobile'] ?? 'Not Available') ?></div></div>
    <div class="card"><i class="fas fa-envelope"></i> <div class="label">Email:</div> <div class="value"><?= htmlspecialchars($user['email'] ?? 'Not Available') ?></div></div>
    <div class="card"><i class="fas fa-user-tag"></i> <div class="label">Role:</div> <div class="value"><?= htmlspecialchars($user['role'] ?? 'Not Available') ?></div></div>
    <div class="card"><i class="fas fa-car"></i> <div class="label">Vehicle No:</div> <div class="value"><?= htmlspecialchars($user['vehicle_no'] ?? 'Not Available') ?></div></div>
    <div class="card"><i class="fas fa-map-marker-alt"></i> <div class="label">Address:</div> <div class="value"><?= htmlspecialchars($user['address'] ?? 'Not Available') ?></div></div>
  </div>

  <!-- Edit Profile Button -->
  <a href="edit_profile.php">
    <button class="edit-btn">Edit Profile</button>
  </a>
</div>

</body>
</html>
