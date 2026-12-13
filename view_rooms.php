<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #ffff; /* Light grey background */
            color: #343a40; /* Dark text color */
            font-family: Arial, sans-serif;
        }
        h1 {
            text-align: center;
            color: #28a745; /* Green color for heading */
            margin-top: 20px;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff; /* White background for container */
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #28a745; /* Green header */
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2; /* Zebra stripe effect */
        }
        .room-image {
            max-width: 100px; /* Adjust image size */
            height: auto;
        }
        .alert {
            text-align: center; /* Center align alert message */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Rooms</h1>
        
        <?php
        // Database connection parameters
        $servername = "localhost";  // Your database server name
        $username = "root";         // Your database username
        $password = "";             // Your database password
        $dbname = "menorah";        // Your database name

        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch and display rooms
        $result = $conn->query("SELECT * FROM rooms");

        if ($result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>Room ID</th>
                        <th>Room No</th>
                        <th>Room Type</th>
                        <th>Price</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Image</th>
                        <th>Facilities</th>
                    </tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['roomid']}</td>
                        <td>{$row['roomno']}</td>
                        <td>{$row['roomtype']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['capacity']}</td>
                        <td>{$row['status']}</td>
                        <td><img src='" . htmlspecialchars($row['image']) . "' alt='Room Image' class='room-image'></td>
                        <td>" . htmlspecialchars($row['facilities']) . "</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='alert alert-warning' role='alert'>No rooms found.</div>";
        }

        $conn->close();
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
