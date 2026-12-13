<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_rooms'])) {
    // Ensure customer_id and checkin date are set in session before proceeding
    if (!isset($_SESSION['customer_id']) || !isset($_SESSION['checkin'])) {
        die("Error: Missing session data (customer_id or checkin).");
    }

    $customer_id = $_SESSION['customer_id'];
    $selected_rooms = explode(',', $_POST['selected_rooms']);
    $checkin = $_SESSION['checkin']; // Store checkin date in session during availability check.

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "menorah";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $total_price = 0;  // Initialize total price variable

    // Loop through the selected rooms to process booking
    foreach ($selected_rooms as $roomid) {
        $room_query = $conn->query("SELECT * FROM rooms WHERE roomid = '$roomid' AND status = 'available'");
        
        // Check if room exists and is available
        if ($room_query->num_rows > 0) {
            $room = $room_query->fetch_assoc();
            $total_price += $room['price'];  // Add room price to total price

            // Insert into booking table
            $sql_booking = "INSERT INTO booking (customer_id, total_price, bookdate) 
                            VALUES ('$customer_id', '$total_price', NOW())";
            if ($conn->query($sql_booking) === TRUE) {
                $booking_id = $conn->insert_id;

                // Insert room details into bookingdetails
                $sql_booking_details = "INSERT INTO bookingdetails (bid, roomid, checkin) 
                                        VALUES ('$booking_id', '$roomid', '$checkin')";
                if ($conn->query($sql_booking_details) === TRUE) {
                    // Update room status to 'booked'
                    $update_room_status = "UPDATE rooms SET status = 'booked' WHERE roomid = '$roomid'";
                    if (!$conn->query($update_room_status)) {
                        echo "Error updating room status for room $roomid: " . $conn->error;
                    }
                } else {
                    echo "Error inserting booking details for room $roomid: " . $conn->error;
                }
            } else {
                echo "Error inserting booking: " . $conn->error;
            }
        } else {
            echo "Room $roomid is not available or does not exist.";
        }
    }

    $conn->close();

    // Redirect to confirmation page
    header("Location: confirm.php");
    exit();
}
?>
