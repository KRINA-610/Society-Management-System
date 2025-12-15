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
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>User Dashboard</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #ece9e6,rgb(13, 13, 13));
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: #4b0082;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .header h1 {
            font-size: 20px;
        }

        .header .header-buttons button {
            padding: 8px 16px;
            margin-left: 10px;
            border: none;
            border-radius: 8px;
            background: #1a73e8;
            color: white;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .header .header-buttons button:hover {
            background: #357ae8;
        }

        .sidebar {
            width: 280px;
            height: 100vh;
          
            color: black;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 80px 20px 20px; /* Adjusted padding for header */
            box-shadow: 3px 0 15px rgba(67, 65, 65, 0.88);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 900;
        }

        .sidebar img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 3px solid #fff;
        }

        .sidebar h3 {
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
        }

        .sidebar .menu-item {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sidebar .menu-item:hover {
            background: #1a73e8;
            transform: scale(1.05);
        }

        .sidebar .menu-item i {
            font-size: 20px;
        }

        .sidebar .submenu {
            margin-left: 20px;
            display: none;
        }

        .sidebar .submenu .submenu-item {
            padding: 10px;
            margin: 5px 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sidebar .submenu .submenu-item:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .sidebar .submenu .submenu-item i {
            font-size: 16px;
        }

        .content {
            flex: 1;
            margin-left: 280px; /* Align next to the sidebar */
            margin-top: 60px; /* Push down to avoid header */
            padding: 40px;
            overflow-y: auto;
            background:rgb(255, 253, 253);
        }

        .content h1 {
            font-size: 28px;
            margin-bottom: 20px;
        }

        .content .section {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .content .section:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .content .section h2 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .content .section p {
            font-size: 16px;
            color: #555;
        }

        /* Back button styles */
        .menu-item.back-button {
            background: #1a73e8;
        }

        .menu-item.back-button:hover {
            background: #357ae8;
        }
        .dashboard-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}
/* Animations */
@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

@keyframes slideInLeft {
    0% { transform: translateX(-100%); opacity: 0; }
    100% { transform: translateX(0); opacity: 1; }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
.submenu {
    display: none;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease;
}

/* Apply to content sections */
.section {
    animation: fadeIn 0.8s ease forwards;
    opacity: 0;
}

/* Animate sidebar */
.sidebar {
    animation: slideInLeft 0.8s ease-out;
}

/* Profile Image Pulse */
.sidebar img {
    animation: pulse 3s infinite;
    transition: transform 0.3s ease;
}

/* Button pop effect */
.header-buttons button:hover,
.menu-item:hover,
.submenu-item:hover {
    transform: scale(1.05);
}

/* Transition for submenu display */
.submenu {
    transition: all 0.4s ease;
    overflow: hidden;
}
/* Additional Styling for Detailed Sections */
.dashboard-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
}

.section {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.section:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
}

.section h2 {
    font-size: 22px;
    margin-bottom: 15px;
    color: #4b0082;
}

.section p {
    font-size: 16px;
    color: #555;
    margin-bottom: 10px;
}

.section ul {
    list-style: none;
    padding-left: 20px;
}

.section ul li {
    font-size: 16px;
    color: #555;
    margin-bottom: 8px;
}

.section .btn-primary {
    padding: 10px 20px;
    background: #1a73e8;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
    text-align: center;
}

.section .btn-primary:hover {
    background: #357ae8;
}

.section .info {
    margin-bottom: 15px;
}

.section a {
    color: #1a73e8;
    text-decoration: none;
}

.section a:hover {
    text-decoration: underline;
}

/* New Buttons for Specific Sections */
.event-registration .btn-primary {
    background: #4b0082;
}

.payment-summary a {
    font-size: 16px;
    color: #1a73e8;
    text-decoration: none;
}

.payment-summary a:hover {
    text-decoration: underline;
}


    </style>
</head>
<body>

<div class="header">
    <h1>Welcome to Dashboard</h1>
    <div class="header-buttons">
        <button onclick="location.href='feedback.php'">Feedback</button>
        <button onclick="location.href='page.php'">Logout</button>
    </div>
</div>

<div class="sidebar">
    <img src="../images/person.jpg" alt="Admin Photo">
    <h2><?= htmlspecialchars($user['fullname']) ?>!</h2>


    <button class="menu-item" onclick="location.href='profile.php'"> Profile</button>
    
    <button class="menu-item active" onclick="toggleMaintenanceMenu()">Maintenance</button>
    <ul class="submenu" id="maintenanceMenu">
        <li class="submenu-item" onclick="location.href='pay_maintenance.php'">Pay Maintenance</li>
        <li class="submenu-item" onclick="location.href='payment_history.php'">Payment History</li>
    </ul>

    <button class="menu-item" onclick="location.href='complaint_notice.php'">Complaint & Notice</button>
    <button class="menu-item" onclick="location.href='events.php'">Events</button>
    <button class="menu-item" onclick="location.href='emergency_contacts.php'">Emergency Contacts</button>
   
</div>
<div class="content">


    <!-- Additional Detailed Sections -->
    <div class="dashboard-overview">
        <!-- Profile Overview -->
        <div class="section profile-overview">
            <h2>Profile Overview</h2>
            <div class="info">
            <p><strong>Name:</strong> <?= htmlspecialchars($user['fullname']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
<p><strong>Membership Status:</strong> <?= isset($user['status']) ? htmlspecialchars($user['status']) : 'Active' ?></p>

            </div>
        </div>

        <!-- Recent Activities -->
        <div class="section recent-activities">
            <h2>Recent Activities</h2>
            <ul>
                <li>Paid Maintenance for March 2025 - ₹2000</li>
            </ul>
        </div>

        <!-- Upcoming Maintenance Due -->
        <div class="section upcoming-maintenance">
            <h2>Upcoming Maintenance Due</h2>
            <p>Your next maintenance payment of ₹2,000 is due on 1st May 2025. 
        </div>

        <!-- Notifications -->
        <div class="section notifications">
            <h2>Notifications</h2>
            <ul>
                <li>Reminder: Pay Maintenance before 1st May to avoid late fees.</li>
                <li>Society Annual Day on 25th April 2025 - Don't miss out!</li>
               
            </ul>
        </div>

        <!-- Event Registration -->
        <div class="section event-registration">
            <h2>Event Registration</h2>
            <p>Society Annual Day - 25th April 2025</p>
            <p>Event Status: <strong>Registered</strong></p>
            <button class="btn-primary">Cancel Registration</button>
        </div>

        <!-- Payment Summary -->
        <div class="section payment-summary">
            <h2>Payment Summary</h2>
            <p><strong>Total Paid:</strong> ₹10,000</p>
            <p><strong>Pending:</strong> ₹2,000</p>
        </div>

    </div>
</div>

<script>
    function loadContent(section) {
         const content = document.getElementById('dynamicContent');
        let htmlContent = '';

        switch(section) {
            case 'back':
                htmlContent = '<h2>Back</h2><p>Go back to the previous page or section.</p>';
                break;
            case 'editProfile':
                htmlContent = '<h2>Edit Profile</h2><p>Manage and update your profile details here.</p>';
                break;
            case 'maintenanceHistory':
                htmlContent = '<h2>Maintenance Payment History</h2><p>View the payment history for maintenance services.</p>';
                break;
            case 'complaintNotice':
                htmlContent = '<h2>Complaint & Notice</h2><p>View and manage complaints and notices.</p>';
                break;
            case 'events':
                htmlContent = '<h2>Events</h2><p>View upcoming events and related information.</p>';
                break;
            case 'emergencyContacts':
                htmlContent = '<h2>Emergency Contacts</h2><p>Manage emergency contact details.</p>';
                break;
           
            default:
                htmlContent = '<p>Select a valid section to view its content.</p>';
        }

        content.innerHTML = htmlContent;
    }
    function toggleMaintenanceMenu() {
    const submenu = document.getElementById('maintenanceMenu');
    if (submenu.style.display === "block") {
        submenu.style.display = "none";
        submenu.style.maxHeight = null;
    } else {
        submenu.style.display = "block";
        submenu.style.maxHeight = submenu.scrollHeight + "px";
    }
}


    // On load: animate sections
    window.addEventListener('DOMContentLoaded', () => {
        const sections = document.querySelectorAll('.section');
        sections.forEach((section, i) => {
            setTimeout(() => {
                section.style.opacity = 1;
            }, i * 200); // stagger effect
        });
    });


</script>
<!-- jQuery, Popper.js, Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

</body>
</html>
