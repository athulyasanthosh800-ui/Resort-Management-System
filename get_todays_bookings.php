<?php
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

// Initialize the date variable to the current date
$date = date("Y-m-d");

// SQL query to select bookings for the current date, including customer name and room number
$sql = "SELECT b.booking_id, c.customername, r.roomno, b.total_price, b.bookdate 
        FROM booking b
        JOIN customer c ON b.customer_id = c.id
        JOIN bookingdetails bd ON b.booking_id = bd.bid
        JOIN rooms r ON bd.roomid = r.roomid
        WHERE DATE(b.bookdate) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();

// Display the results in a table
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Booking Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden; /* Prevent overflow to avoid frame resizing */
        }
        .container {
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 80%;
            max-width: 1000px;
            overflow: auto; /* Enable scrolling if content overflows */
            height: 80vh; /* Set a fixed height for the container */
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        td, th {
            font-size: 14px;
        }
        .no-bookings {
            text-align: center;
            font-size: 18px;
            color: #888;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h2>Today's Booking " . htmlspecialchars($date) . "</h2>";

echo "<table>
        <tr>
            <th>Booking ID</th>
            <th>Customer Name</th>
            <th>Room Number</th>
            <th>Total Price</th>
            <th>Booking Date</th>
        </tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['booking_id']) . "</td>
                <td>" . htmlspecialchars($row['customername']) . "</td>
                <td>" . htmlspecialchars($row['roomno']) . "</td>
                <td>" . htmlspecialchars($row['total_price']) . "</td>
                <td>" . htmlspecialchars($row['bookdate']) . "</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5' class='no-bookings'>No bookings for this date.</td></tr>";
}

echo "</table>
    </div>
</body>
</html>";

// Close the statement and connection
$stmt->close();
$conn->close();
?>
