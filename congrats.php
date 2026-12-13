<?php
$status = $_GET['status'] ?? '';

// Display a message based on the status
if ($status === 'approved') {
    $message = "Congratulations! The booking request has been approved.";
} elseif ($status === 'rejected') {
    $message = "Sorry, the booking request has been rejected.";
} else {
    $message = "Invalid action.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        .message {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 1rem;
            color: #fff;
            background-color: #4CAF50;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="message">
        <?php echo htmlspecialchars($message); ?>
    </div>
    <a href="admin_approve_booking.php" class="btn">Go Back to Dashboard</a>
</body>
</html>
