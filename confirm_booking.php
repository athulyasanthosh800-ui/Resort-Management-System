<?php
session_start();

// Check if the form is submitted and required POST data is set
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_booking'])) {
    // Get customer and booking information from the form
    $checkin = $_POST['checkin'];
    $roomids = isset($_POST['roomids']) ? $_POST['roomids'] : []; // Ensure it's an array
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Check if roomids is empty (ensure at least one room is selected)
    if (empty($roomids)) {
        echo "<p>No rooms selected. Please try again.</p>";
        exit;
    }

    // Display the abstract view of the booking
    echo "<div class='confirmation-container'>";
    echo "<h3>Booking Confirmation</h3>";
    echo "<p><strong>Check-in Date:</strong> $checkin</p>";
    echo "<p><strong>Customer Details:</strong></p>";
    echo "<p>Name: $fullname</p>";
    echo "<p>Email: $email</p>";
    echo "<p>Phone: $phone</p>";
    echo "<p>Address: $address</p>";

    // Database connection
    $conn = new mysqli("localhost", "root", "", "menorah");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "<h4>Selected Rooms:</h4>";
    foreach ($roomids as $roomid) {
        // Fetch room details for each selected room
        $sql = "SELECT roomno, roomtype, price FROM rooms WHERE roomid = '$roomid'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<p>Room No: {$row['roomno']}, Type: {$row['roomtype']}, Price: {$row['price']}</p>";
        } else {
            echo "<p>Room ID {$roomid} not found.</p>";
        }
    }
    $conn->close();

    echo "<p><button class='btn-confirmed'>Booking Confirmed</button></p>";
    echo "</div>";
} else {
    echo "<p>No booking data received. Please try again.</p>";
}
?>

<!-- Add CSS for Styling -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f7fc;
        margin: 0;
        padding: 0;
    }

    .confirmation-container {
        max-width: 700px;
        margin: 20px auto;
        padding: 20px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    h3 {
        color: #333;
        text-align: center;
    }

    h4 {
        color: #333;
    }

    p {
        font-size: 16px;
        color: #555;
        margin: 10px 0;
    }

    .btn-confirmed {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        margin-top: 20px;
    }

    .btn-confirmed:hover {
        background-color: #45a049;
    }
</style>
