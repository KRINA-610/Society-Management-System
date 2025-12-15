<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        header {
            background-color: #333;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            font-size: 30px;
        }

        .logout-btn {
            background-color: #4CAF50; 
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #3e8e41;
            transform: scale(1.05);
        }

        .sidebar {
            background-color: #222;
            color: white;
            padding: 20px;
            width: 250px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            padding: 5px;
            text-decoration: none;
            color: white;
            margin-bottom: 15px;
        }

        .sidebar a:hover {
            background-color: #333;
        }

        .content {
            flex: 1;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            grid-gap: 20px;
        }

        .container {
            display: flex;
        }

        /* Improved Card Styling */
        .card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(255, 254, 254, 0.1);
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease-in-out;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card h3 {
            margin-top: 0;
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }

        .card p {
            font-size: 40px;
            margin-bottom: 15px;
            font-weight: bold;
            color: #333;
        }

        /* Gradient Overlay */
        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom right, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .card:hover::before {
            opacity: 0.2;
        }

        /* Card Color Variations (optional) */
        .card-primary {
            background-color: #007bff; 
            color: #fff;
        }

        .card-secondary {
            background-color: #28a745; 
            color: #fff;
        }

        .card-warning {
            background-color: #ffc107; 
            color: #000;
        }

        .card-danger {
            background-color: #dc3545; 
            color: #fff;
        }

        .card-info {
            background-color: #17a2b8; 
            color: #fff;
        }

        /* New Card Style (optional) */
        .card-success {
            background-color: #4CAF50; 
            color: #fff;
        }
    </style>
</head>
<body>

    <header>
        <h1 class="header-title">Welcome, Our Community!!!</h1>
        <a href="page.php" class="logout-btn">Logout</a>
    </header>

    <div class="container">
        <div class="sidebar">
            <h2>Patel Chetan</h2>
            <a href="profile.php">Profile</a>
            <a href="members_record.php">Members Record</a>
            <a href="#" class="menu-item">Maintenance</a>
                <ul class="submenu" id="maintenance-submenu">
                    <li><a href="pay_maintenance.php">Pay Maintenance</a></li>
                    <li><a href="view_maintenance_history.php">View Maintenance History</a></li>
                </ul>
            <a href="#" class="menu-item">Complains & Notice</a>
                <ul class="submenu" id="complains-submenu">
                    <li><a href="post_new_notice.php">Post New Notice</a></li>
                    <li><a href="manage_complaint.php">Manage Complains</a></li>
                </ul>
            <a href="add_events.php">Events</a>
            <a href="view_visitor.php">Visitor Record</a>
            <a href="emergency_contacts.php">Emergency Contacts</a>
        </div>

        <div class="card" style="grid-column: span 2;">
    <h3>Maintenance Collection (Last 6 Months)</h3>
    <canvas id="maintenanceChart"></canvas>
</div>

<div class="card" style="grid-column: span 2;">
    <h3>Complaints Status</h3>
    <canvas id="complaintsChart"></canvas>
</div>


    <script>
        const menuItems = document.querySelectorAll('.menu-item');

        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                const submenu = item.nextElementSibling;
                submenu.classList.toggle('active-submenu');
            });
        });
        
    // Bar Chart for Maintenance Collection
    const maintenanceCtx = document.getElementById('maintenanceChart').getContext('2d');
    const maintenanceChart = new Chart(maintenanceCtx, {
        type: 'bar',
        data: {
            labels: ['Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr'],
            datasets: [{
                label: 'Amount (₹)',
                data: [12000, 15000, 14000, 16000, 13000, 17000],
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Pie Chart for Complaints
    const complaintsCtx = document.getElementById('complaintsChart').getContext('2d');
    const complaintsChart = new Chart(complaintsCtx, {
        type: 'doughnut',
        data: {
            labels: ['Resolved', 'Pending', 'In Progress'],
            datasets: [{
                data: [25, 8, 5],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(220, 53, 69, 0.7)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
        }
    });


    </script>

</body>
</html>