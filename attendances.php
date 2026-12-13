<?php
// Database connection
$servername = "localhost"; // Replace with your server details
$username = "root";        // Replace with your database username
$password = "";            // Replace with your database password
$dbname = "menorah";       // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission to mark attendance
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['eid'])) {
    $atid = $_POST['atid'];
    $eid = $_POST['eid'];
    $atdate = $_POST['atdate'];

    // Check if a record already exists for this employee on this date
    $checkSql = "SELECT * FROM attendance WHERE eid = ? AND atdate = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param('is', $eid, $atdate);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update existing record
        echo "<p>Attendance already marked for this employee on this date.</p>";
    } else {
        // Insert new record
        $insertSql = "INSERT INTO attendance (atid, eid, atdate) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param('iis', $atid, $eid, $atdate);
        $insertStmt->execute();
        echo "<p>Attendance marked successfully.</p>";
    }
}

// Fetch employees for the dropdown
$employeSql = "SELECT eid FROM employe";
$employeResult = $conn->query($employeSql);

// Check if a specific date is set for viewing attendance
$viewDate = isset($_GET['viewDate']) ? $_GET['viewDate'] : date('Y-m-d'); // Default to today's date

// Fetch attendance records for the specific date
$attendanceSql = "SELECT a.atid, a.eid, a.atdate FROM attendance a WHERE a.atdate = ?";
$stmt = $conn->prepare($attendanceSql);
$stmt->bind_param('s', $viewDate);
$stmt->execute();
$attendanceResult = $stmt->get_result();

$attendance_records = [];
if ($attendanceResult->num_rows > 0) {
    while ($row = $attendanceResult->fetch_assoc()) {
        $attendance_records[] = $row;
    }
} else {
    echo "<p>No attendance records found for $viewDate.</p>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - Menorah Resort</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #ffff;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #208305;
        }

        form {
            margin-bottom: 20px;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        form select, form input, form button {
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: calc(100% - 22px);
            box-sizing: border-box;
        }

        form button {
            background-color: #2aa015;
            color: white;
            cursor: pointer;
        }

        form button:hover {
            background-color: #575757;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #2aa015;
            color: #fff;
        }

        tr:hover {
            background-color: rgba(108, 187, 60, 0.3);
        }
    </style>
</head>
<body>

    <h2>Attendance Management</h2>

    <!-- Form to filter by date -->
    <form method="GET" action="">
        <label for="viewDate">View Attendance for Date:</label>
        <input type="date" name="viewDate" id="viewDate" value="<?php echo htmlspecialchars($viewDate); ?>" required>
        <button type="submit">View Attendance</button>
    </form>

    <!-- Table to display attendance records for the selected date -->
    <table>
        <thead>
            <tr>
                <th>Attendance ID</th>
                <th>Employee ID</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($attendance_records)): ?>
                <?php foreach ($attendance_records as $record): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($record['atid']); ?></td>
                        <td><?php echo htmlspecialchars($record['eid']); ?></td>
                        <td><?php echo htmlspecialchars($record['atdate']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No attendance records found for <?php echo htmlspecialchars($viewDate); ?>.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
