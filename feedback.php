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
    $name = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $satisfaction = isset($_POST['satisfaction']) ? $conn->real_escape_string($_POST['satisfaction']) : '';
    $suggestions = $conn->real_escape_string($_POST['msg']);

    // Insert data into the database
    $sql = "INSERT INTO feedback_form (name, email, phone, satisfaction, suggestions)
            VALUES ('$name', '$email', '$phone', '$satisfaction', '$suggestions')";

    if ($conn->query($sql) === TRUE) {
        echo "Thank you for your feedback!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
          content="width=device-width,initial-scale=1.0">
    <title>Feedback Form</title>
<style>
body {
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: space-around;
    flex-direction: column;
    height: 100vh;
    background-color:rgb(244, 243, 248);
    font-family: 'Poppins', sans-serif;
    animation: fadeInBody 1.2s ease-in-out;
}
.header {
    width: 100%;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: top;
    background-color:rgb(250, 250, 255);
    border-radius: 0 0 8px 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.header h1 {
    margin: 0;
    font-size: 26px;
    color: black;
}

.back-btn {
    background-color: black;
    color: white;
    padding: 8px 16px;
    text-decoration: none;
    border-radius: 20px;
    transition: 0.3s ease;
    font-weight: 600;
}

.back-btn:hover {
    background-color: #222;
    transform: scale(1.05);
}


@keyframes fadeInBody {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.textup {
    text-align: center;
    color: rgb(11, 11, 11);
    font-weight: 700;
}

i {
    margin-right: 3px;
}

.form-box {
    background-color: #fff;
    box-shadow: 0 0 10px rgba(245, 251, 246, 0.8);
    padding: 15px;
    border-radius: 8px;
    width: 500px;
    opacity: 0;
    animation: fadeInForm 1.5s ease forwards;
    animation-delay: 0.3s;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.form-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
}

@keyframes fadeInForm {
    to { opacity: 1; }
}

form {
    max-width: 400px;
    margin: 0 auto;
}

.radio-group {
    display: flex;
    margin-bottom: 16px;
}

input[type="radio"] {
    margin-right: 8px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 17px;
    color: black;
    font-weight: 600;
}

input,
textarea {
    width: 100%;
    padding: 8px;
    margin-bottom: 12px;
    box-sizing: border-box;
    border-radius: 10px;
    color: black;
    border: 1px solid #ccc;
    transition: box-shadow 0.3s ease, transform 0.2s, border-color 0.3s;
}

input:hover,
textarea:hover {
    border-color: #666;
    box-shadow: 0 0 6px rgba(0, 0, 0, 0.2);
    transform: scale(1.01);
}

input:focus,
textarea:focus {
    outline: none;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.4);
    transform: scale(1.02);
}

button {
    background-color: rgb(4, 4, 4);
    color: #fff;
    padding: 10px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    width: 100%;
    font-size: 15px;
    transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s;
}

button:hover {
    background-color: rgb(11, 11, 11);
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}

h1 {
    color: black;
}

</style>

</head>

<body>
<div class="header">
    <h1>Feedback Form</h1>
    <a href="user_dashboard.php" class="back-btn">← Back</a>
</div>

    <div class="form-box">
        <div class="textup">
            <i class="fa fa-solid fa-clock"></i>
            It only takes two minutes!!
        </div>
        <form method="post">
            <label for="uname">
                <i class="fa fa-solid fa-user"></i>
                Name
            </label>
            <input type="text" id="uname" 
                   name="username" required>
            <label for="email">
                <i class="fa fa-solid fa-envelope"></i>
                Email Address
            </label>
            <input type="email" id="email" 
                   name="email" required>

            <label for="phone">
                <i class="fa-solid fa-phone"></i>
                Phone No
            </label>
            <input type="tel" id="phone" 
                   name="phone" required>

            <label>
                <i class="fa-solid fa-face-smile"></i>
                Do you satisfy with our service?
            </label>
            <div class="radio-group">
        <input type="radio" id="yes" name="satisfaction" value="yes" checked required>
        <label for="yes">Yes</label>

        <input type="radio" id="no" name="satisfaction" value="no" required>
        <label for="no">No</label>
    </div>
            <label for="msg">
                <i class="fa-solid fa-comments" 
                   style="margin-right: 3px;"></i>
                Write your Suggestions:
            </label>
            <textarea id="msg" name="msg" 
                      rows="4" cols="10" required>
            </textarea>
            <button type="submit">
                Submit
            </button>
        </form>
       
    </div>
</body>

</html>