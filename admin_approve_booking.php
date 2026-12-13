<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "menorah");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve pending booking requests
$sql_pending_requests = "
    SELECT br.request_id, br.booking_id, br.customer_id, c.customername, br.status
    FROM booking_requests br
    JOIN customer c ON br.customer_id = c.id
    WHERE br.status = 'pending'
";
$pending_requests_result = $conn->query($sql_pending_requests);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pending Bookings</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;                          
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .button {
            padding: 5px 10px;
            color: white;
            border: none;
            cursor: pointer;
        }
        .approve {
            background-color: #4CAF50;
        }
        .reject {
            background-color: #f44336;
        }
    </style>
</head>
<body>

<h2>Pending Booking Requests</h2>

<table>
    <tr>
        <th>Request ID</th>
        <th>Booking ID</th>
        <th>Customer Name</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php
    while ($row = $pending_requests_result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['request_id']); ?></td>
            <td><?php echo htmlspecialchars($row['booking_id']); ?></td>
            <td><?php echo htmlspecialchars($row['customername']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td>
                <form action="admin_process_request.php" method="POST" style="display: inline-block;">
                    <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                    <button type="submit" name="action" value="approve" class="button approve">Approve</button>
                </form>
                <form action="admin_process_request.php" method="POST" style="display: inline-block;">
                    <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                    <button type="submit" name="action" value="reject" class="button reject">Reject</button>
                </form>
            </td>
        </tr>
        <?php
    }
    ?>
</table>

</body>
</html>
