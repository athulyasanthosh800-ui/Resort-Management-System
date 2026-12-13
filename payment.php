<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "menorah");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure customer is logged in
if (empty($_SESSION['customer_id'])) {
    echo "Please log in to view your booking.";
    exit();
}

// Retrieve the booking_id and total_price from the POST request
if (isset($_POST['booking_id']) && isset($_POST['total_price'])) {
    $booking_id = $conn->real_escape_string($_POST['booking_id']);
    $total_price = $conn->real_escape_string($_POST['total_price']);
    $customer_id = $_SESSION['customer_id'];

    // Check if the booking_id exists in the booking table for the current customer
    $sql_check = "SELECT booking_id FROM booking WHERE booking_id = '$booking_id' AND customer_id = '$customer_id'";
    $result_check = $conn->query($sql_check);

    if ($result_check->num_rows === 0) {
        echo "Booking ID does not exist or you are not authorized to access this booking.";
        exit();
    }

    // Insert a record into the booking_requests table to notify admin
    $sql_request = "
        INSERT INTO booking_requests (booking_id, customer_id, status)
        VALUES ('$booking_id', '$customer_id', 'pending')
    ";

    if ($conn->query($sql_request) === TRUE) {
        // Optionally, you can also update the original booking status to 'pending' if needed
        // $sql_update_booking = "UPDATE booking SET status = 'pending' WHERE booking_id = '$booking_id'";
        // $conn->query($sql_update_booking);

        // Notify user that booking request was created
        echo "<p>Your payment is being processed and is waiting for admin approval. Once your booking is approved, the admin will contact you.</p>";
        echo "<p>Booking ID: $booking_id</p>";
        echo "<p>Total Price: ₹$total_price</p>";
        exit();
    } else {
        echo "Error creating booking request: " . $conn->error;
        exit();
    }
} else {
    echo "Booking ID or total price is missing.";
    exit();
}
?>