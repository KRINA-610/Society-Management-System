<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "society management system";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check DB connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all register_form data
$sql = "SELECT id, fullname, mobile, email, role, age, vehicle_no, address FROM register_form";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
    body {
        margin: 0;
        padding: 40px;
        background: linear-gradient(120deg, #f8f9fa, #ffffff);
        font-family: 'Segoe UI', sans-serif;
        animation: gradientShift 8s infinite alternate ease-in-out;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }

    h2 {
        color: #3e28e9;
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
        text-shadow: 1px 2px 5px rgba(0, 0, 0, 0.2);
    }

    .table-container {
        background: #ffffff;
        padding: 25px 30px;
        border-radius: 20px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        max-width: 1100px;
        margin: auto;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .table-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
    }

    .table {
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        background: #3e28e9;
        color: #fff;
        text-align: center;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .table td {
        text-align: center;
        vertical-align: middle;
        color: #333;
        background-color: #fafafa;
        transition: background-color 0.3s ease;
    }

    .table tbody tr {
        transition: transform 0.2s ease, background-color 0.3s ease, box-shadow 0.2s;
    }

    .table tbody tr:hover {
        background-color: #eef0ff;
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .alert-info {
        background-color: #ffffffcc;
        border: none;
        color: #333;
        text-align: center;
        font-weight: 600;
        padding: 15px;
        font-size: 1.1rem;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }


    </style>
</head>
<body>

    <h2>📋 Registered Users</h2>

    <div class="table-container">
        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Age</th>
                        <th>Vehicle No</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row["id"] ?></td>
                        <td><?= htmlspecialchars($row["fullname"]) ?></td>
                        <td><?= htmlspecialchars($row["mobile"]) ?></td>
                        <td><?= htmlspecialchars($row["email"]) ?></td>
                        <td><?= ucfirst($row["role"]) ?></td>
                        <td><?= $row["age"] ?></td>
                        <td><?= htmlspecialchars($row["vehicle_no"]) ?></td>
                        <td><?= htmlspecialchars($row["address"]) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No registered users found.</div>
        <?php endif; ?>
    </div>

</body>
</html>

<?php $conn->close(); ?>
