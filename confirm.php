<?php
session_start();

// Retrieve session data
$checkin_date = $_SESSION['checkin_date'] ?? null;
$checkout_date = $_SESSION['checkout_date'] ?? null;
$guest_count = $_SESSION['guest_count'] ?? 0;
$selected_rooms = $_SESSION['selected_rooms'] ?? []; // Should be an array of room details

// Display booking details
echo "<h1>Booking Confirmation</h1>";
if ($checkin_date && $checkout_date && !empty($selected_rooms)) {
    echo "<p><strong>Check-in Date:</strong> $checkin_date</p>";
    echo "<p><strong>Check-out Date:</strong> $checkout_date</p>";
    echo "<p><strong>Number of Guests:</strong> $guest_count</p>";

    echo "<h2>Selected Rooms</h2>";
    foreach ($selected_rooms as $room) {
        echo "<p>Room Type: {$room['type']}, Capacity: {$room['capacity']}, Price: {$room['price']}</p>";
    }
} else {
    echo "<p>Invalid booking details. Please start the booking process again.</p>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Database connection
    $conn = new mysqli('localhost', 'username', 'password', 'database');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->begin_transaction();

    try {
        // Insert booking request into the `booking_request` table
        $sql = "INSERT INTO booking_request (customer_id, request_date, checkin_date, checkout_date, total_guests, total_amount, status) 
                VALUES (?, NOW(), ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        $total_amount = array_sum(array_column($selected_rooms, 'price')); // Sum prices of selected rooms
        $status = "Pending";
        $stmt->bind_param("isssis", $_SESSION['customer_id'], $checkin_date, $checkout_date, $guest_count, $total_amount, $status);

        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }

        $request_id = $conn->insert_id;

        // Insert into bookingdetails table for each selected room
        $sql = "INSERT INTO bookingdetails (request_id, roomid, bdate) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($sql);

        foreach ($selected_rooms as $room) {
            $stmt->bind_param("ii", $request_id, $room['roomid']);
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
        }

        $conn->commit();

        echo "<p>Booking request sent successfully. Await admin approval.</p>";

        // Clear session data for security
        unset($_SESSION['checkin_date'], $_SESSION['checkout_date'], $_SESSION['guest_count'], $_SESSION['selected_rooms']);
    } catch (Exception $e) {
        $conn->rollback();
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<form method="POST">
    <button type="submit">Confirm Booking</button>
</form>
