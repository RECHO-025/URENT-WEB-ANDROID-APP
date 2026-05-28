<?php
include('db_connect.php'); // Include the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get user information from the form
    $business_name = $_POST['business_name'];
    $email = $_POST['email'];
    $name = $_POST['name']; // Customer's name
    $password = md5($_POST['password']); // Hash the password for security

    // Generate activation token
    $activation_token = bin2hex(random_bytes(16)); // Generate a random token for activation

    // Insert user into the database
    $query = $conn->prepare("INSERT INTO users (business_name, email, name, password, activation_token) VALUES (?, ?, ?, ?, ?)");
    $query->bind_param("sssss", $business_name, $email, $name, $password, $activation_token);

    if ($query->execute()) {
        // Send activation email
        sendActivationEmail($email, $name, $activation_token);
        echo "Registration successful! An activation email has been sent to $email.";
    } else {
        echo "Failed to register. Please try again.";
    }
}

// Function to send activation email
function sendActivationEmail($email, $name, $activation_token) {
    $activation_url = "https://yourwebsite.com/activate.php?token=" . $activation_token;

    $subject = "Activate Your Account";
    $message = "
    <html>
    <head>
      <title>Activate Your Account</title>
    </head>
    <body>
      <h2>Welcome, $name!</h2>
      <p>Thank you for signing up for our service. To activate your account, please click the link below:</p>
      <p><a href='$activation_url'>Activate My Account</a></p>
      <p>If you did not sign up for this account, please ignore this email.</p>
    </body>
    </html>
    ";

    // To send HTML mail, set Content-type header
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    // Additional headers
    $headers .= "From: noreply@yourwebsite.com" . "\r\n";
    $headers .= "Reply-To: support@yourwebsite.com" . "\r\n";

    // Send the email
    mail($email, $subject, $message, $headers);
}
?>
