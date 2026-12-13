<?php
session_start();

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "menorah";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$registration_message = "";
$otp_message = "";

// Handle registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $email = $_POST['email'];

    // Check if the email already exists
    $stmt = $conn->prepare("SELECT * FROM login WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $registration_message = "This email is already registered.";
    } else {
        // Generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['email'] = $email;

        // Send OTP using mail() function
        $to = $email;
        $subject = 'Your OTP Code';
        $message = "Your OTP code is: $otp";
        $headers = 'From: your_email@example.com' . "\r\n" . 
                   'Reply-To: your_email@example.com' . "\r\n" . 
                   'X-Mailer: PHP/' . phpversion();

        if (mail($to, $subject, $message, $headers)) {
            $otp_message = "An OTP has been sent to your email. Please verify.";
        } else {
            $registration_message = "Failed to send email. Please try again.";
        }
    }
    $stmt->close();
}

// Handle OTP verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verify'])) {
    $entered_otp = $_POST['otp'];
    
    if ($entered_otp == $_SESSION['otp']) {
        $email = $_SESSION['email'];

        // If OTP is correct, proceed to register the user
        $stmt = $conn->prepare("INSERT INTO login (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        
        if ($stmt->execute()) {
            $registration_message = "Registration successful!";
            unset($_SESSION['otp']);
            unset($_SESSION['email']);
        } else {
            $registration_message = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $registration_message = "Invalid OTP. Please try again.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>
<body>
    <h2>Register</h2>
    <?php if ($registration_message) : ?>
        <p><?php echo $registration_message; ?></p>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['otp'])) : ?>
        <form action="" method="post">
            <label for="otp">Enter OTP:</label>
            <input type="text" id="otp" name="otp" required>
            <input type="submit" name="verify" value="Verify OTP">
        </form>
    <?php else : ?>
        <form action="" method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <input type="submit" name="register" value="Register">
        </form>
    <?php endif; ?>
</body>
</html>
