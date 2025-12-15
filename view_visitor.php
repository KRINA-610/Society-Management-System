<?php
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

include('db.php');

// Fetch all visitors
$sql = "SELECT * FROM visitors";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Visitor Records</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 40px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #e0eafc, #cfdef3);
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }

    .record h2 {
      font-size: 36px;
      color: #2c3e50;
      animation: slideInLeft 1s ease-out;
    }

    @keyframes slideInLeft {
      from { transform: translateX(-100px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .logout-btn {
      background-color: #27ae60;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .logout-btn:hover {
      background-color: #c0392b;
      transform: scale(1.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      overflow: hidden;
      animation: fadeIn 1.5s ease-in;
    }

    th, td {
      padding: 16px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #34495e;
      color: white;
      font-size: 18px;
    }

    tr:hover {
      background-color: #f9f9f9;
      transform: scale(1.01);
      transition: 0.2s ease-in-out;
    }

    td {
      font-size: 16px;
      animation: fadeInRow 0.5s ease forwards;
    }

    @keyframes fadeInRow {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .no-record {
      text-align: center;
      color: #888;
      padding: 20px;
      font-size: 18px;
    }

  </style>
</head>
<body>

  <header>
    <div class="record"><h2>📋 Visitor Records</h2></div>
    <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
  </header>

  <section>
    <table>
      <thead>
        <tr>
          <th>Visitor Name</th>
          <th>Phone Number</th>
          <th>Resident Name</th>
          <th>Purpose</th>
          <th>Visit Date</th>
          <th>Visit Time</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["visitor_name"] . "</td>
                        <td>" . $row["visitor_phone"] . "</td>
                        <td>" . $row["resident_name"] . "</td>
                        <td>" . $row["purpose"] . "</td>
                        <td>" . $row["visit_date"] . "</td>
                        <td>" . $row["visit_time"] . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='no-record'>No records found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </section>

</body>
</html>

<?php
$conn->close();
?>
