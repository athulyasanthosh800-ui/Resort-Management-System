<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "menorah";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle customer saving
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_customer'])) {
    $customer_name = $_POST['customer_name'] ?? null;
    $customer_address = $_POST['customer_address'] ?? null;
    $customer_pincode = $_POST['customer_pincode'] ?? null;
    $customer_phone = $_POST['customer_phone'] ?? null;
    $customer_email = $_POST['customer_email'] ?? null;
    $customer_idproof = $_POST['customer_idproof'] ?? null;

    // Validate data
    if ($customer_name && $customer_address && $customer_pincode && $customer_phone && $customer_email && $customer_idproof) {
        // Prepare the query to avoid SQL injection
        $stmt = $conn->prepare("INSERT INTO customer (customername, address, pincode, phone, email, idproof) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $customer_name, $customer_address, $customer_pincode, $customer_phone, $customer_email, $customer_idproof);

        if ($stmt->execute()) {
            // Save customer ID in session and redirect to room selection
            $_SESSION['customer_id'] = $conn->insert_id;
            header("Location: availability.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Please fill all customer details.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
        }
        input[type="text"],
        input[type="email"],
        input[type="phone"] {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #0056b3;
            outline: none;
        }
        button[type="submit"] {
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        button[type="submit"]:hover {
            background-color: #45a049;
        }
        .message {
            color: red;
            text-align: center;
            font-size: 16px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Customer Registration</h2>
    <form method="POST" action="register.php">
        <label for="customer_name">Full Name:</label>
        <input type="text" name="customer_name" required>

        <label for="customer_address">Address:</label>
        <input type="text" name="customer_address" required>

        <label for="customer_pincode">Pincode:</label>
        <input type="text" name="customer_pincode" required>

        <label for="customer_phone">Phone:</label>
        <input type="text" name="customer_phone" required>

        <label for="customer_email">Email:</label>
        <input type="email" name="customer_email" required>

        <label for="customer_idproof">ID Proof:</label>
        <input type="text" name="customer_idproof" required>

        <button type="submit" name="save_customer">Save Customer</button>
    </form>
    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($customer_name)) : ?>
        <div class="message">Please fill all customer details.</div>
    <?php endif; ?>
</div>
</body>
</html>
