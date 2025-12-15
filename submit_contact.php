<?php

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST")
 {
    // Retrieve form data
    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Validate inputs
    if (!empty($fullname) && !empty($email) && !empty($message)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Email configuration
            $to = "pdhruvi2005@gmail.com"; // Replace with your email
            $subject = "New Contact Form Submission";
            $body = "You have received a new message from $fullname.\n\n";
            $body .= "Email: $email\n\n";
            $body .= "Message:\n$message\n";
            $headers = "From: $email";

            // Send the email
            if (mail($to, $subject, $body, $headers)) {
                echo "<h3 style='color: green;'>Message sent successfully!</h3>";
            } else {
                echo "<h3 style='color: red;'>Failed to send the message. Please try again later.</h3>";
            }
        } else {
            echo "<h3 style='color: red;'>Invalid email address.</h3>";
        }
    } else {
        echo "<h3 style='color: red;'>All fields are required.</h3>";
    }
} else {
    echo "<h3 style='color: red;'>Invalid request method.</h3>";
}
?>
