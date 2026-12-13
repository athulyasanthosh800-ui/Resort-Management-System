<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "menorah");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if request_id and action are set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['action'])) {
    $request_id = intval($_POST['request_id']);
    $action = $_POST['action'];

    // Update the status based on the action
    $status = ($action === 'approve') ? 'approved' : 'rejected';
    $update_query = "UPDATE booking_requests SET status = ? WHERE request_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $status, $request_id);

    if ($stmt->execute()) {
        echo "Request successfully " . htmlspecialchars($status) . ".";
    } else {
        echo "Failed to update request status.";
    }
    $stmt->close();
}
$conn->close();

// Redirect back to the admin page
header("Location: admin_approve_booking.php");
exit();
?>
