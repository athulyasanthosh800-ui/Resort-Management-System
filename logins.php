<?php
session_start();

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

// Handle registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $phone = $_POST['phone'];
    $input_password = $_POST['password'];
    
    // Check if the phone number already exists
    $stmt = $conn->prepare("SELECT * FROM login WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $registration_message = "This phone number is already registered.";
    } else {
        // If phone number does not exist, proceed to register
        $password = password_hash($input_password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO login (phone, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $phone, $password);
        
        if ($stmt->execute()) {
            $registration_message = "Registration successful!";
        } else {
            $registration_message = "Error: " . $stmt->error;
        }
    }
    $stmt->close();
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

    <form action="" method="post">
        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone" required>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        
        <input type="submit" name="register" value="Register">
    </form>
</body>
</html>
