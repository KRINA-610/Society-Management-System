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

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $visitor_name = $_POST['visitor_name'];
    $visitor_phone = $_POST['visitor_phone'];
    $resident_name = $_POST['resident_name'];
    $purpose = $_POST['purpose'];
    $visit_date = $_POST['visit_date'];
    $visit_time = $_POST['visit_time'];

    // SQL to insert visitor record
    $sql = "INSERT INTO visitors (visitor_name, visitor_phone, resident_name, purpose, visit_date, visit_time) 
            VALUES ('$visitor_name', '$visitor_phone', '$resident_name', '$purpose', '$visit_date', '$visit_time')";

    if ($conn->query($sql) === TRUE) {
        // Display thank you message on the same page
        echo "<script>alert('Visitor record added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
    }
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watchman Dashboard</title>
    <style>
        /* General Body Styling */
/* Basic Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Arial', sans-serif;
    background-color:rgb(38, 197, 206);
    color: #333;
    display: flex;
    height: 100vh;
}

/* Header Styling */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #ffffff;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 10;
}

.header-title {
    font-size: 35px;
    font-weight: bold;
    color: #333;
}

.profile {
    display: flex;
    align-items: center;
}

.profile-pic {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 10px;
    object-fit: cover;
}

.profile span {
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

/* Dashboard Section */
.dashboard {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 30px;
}

.card {
    background-color: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.card-title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
}

.card-content p {
    font-size: 16px;
    color: #666;
    margin: 5px 0;
}

.view-btn {
    background-color: #4e73df;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 20px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.view-btn:hover {
    background-color: #2a6fd2;
    transform: scale(1.05);
}

/* Form Styling for Adding Visitor */
form {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-top: 30px;
}

form input[type="text"],
form input[type="date"],
form input[type="time"],
form input[type="submit"] {
    width: 100%;
    padding: 14px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

form input[type="text"]:focus,
form input[type="date"]:focus {
    border-color: #4e73df;
    outline: none;
    box-shadow: 0 0 5px rgba(78, 115, 223, 0.3);
}

form input[type="text"]:focus,
form input[type="time"]:focus {
    border-color: #4e73df;
    outline: none;
    box-shadow: 0 0 5px rgba(78, 115, 223, 0.3);
}

form input[type="submit"] {
    background-color: #4e73df;
    color: white;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

form input[type="submit"]:hover {
    background-color: #2a6fd2;
    transform: scale(1.05);
}

/* Logout Button Styling */
.logout-btn {
    background-color:rgb(60, 231, 89);
    color: white;
    border: none;
    padding: 10px 20px;
    margin-left: 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.logout-btn:hover {
    background-color: #c0392b;
    transform: scale(1.05);
}


/* Responsive Adjustments */
@media screen and (max-width: 768px) {
    .sidebar {
        width: 200px;
        padding: 20px;
    }

    .main-content {
        margin-left: 200px;
    }

    .dashboard {
        grid-template-columns: 1fr;
    }
}

        </style>
</head>

<body>
    
    <!-- Main Content -->
    <div class="main-content">
        <header>
            <div class="header-title">Welcome to Our Community!!!   </div>
            <button class="logout-btn" onclick="window.location.href='page.php'">Logout</button>
        </header>

        <section class="dashboard">
            <!-- Add Visitor Record -->
            <div class="card">
                <div class="card-title">Add Visitor Record</div>
                <div class="card-content">
                    <form method="POST">
                        <input type="text" name="visitor_name" placeholder="Visitor Name" required>
                        <input type="text" name="visitor_phone" placeholder="Visitor Phone Number" required>
                        <input type="text" name="resident_name" placeholder="Resident Name" required>
                        <input type="text" name="purpose" placeholder="Purpose of Visit" required>
                        <input type="date" name="visit_date" required>
                        <input type="time" name="visit_time" required> 
                        <input type="submit" value="Add Visitor">
                    </form>
                </div>
            </div>

            <!-- View Visitor Records -->
            <div class="card">
                <div class="card-title">Visitor Records</div>
                <div class="card-content">
                    <button class="view-btn" onclick="location.href='view_visitor.php'">View All Visitors</button>
                </div>
            </div>
            
        </section>
       
    </div>
</body>

</html>
