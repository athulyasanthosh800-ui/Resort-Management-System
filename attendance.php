<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your DB password
$dbname = "menorah"; // Update with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$current_date = date("Y-m-d");
$total_salary = 0;
$attendance_records = [];
$salary_calculated = false;

// Mark Attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_attendance'])) {
    $eid = $_POST['eid'];
    $attendance_date = $_POST['attendance_date'];
    $first_half = isset($_POST['first_half']) ? 1 : 0;
    $second_half = isset($_POST['second_half']) ? 1 : 0;

    // Check if attendance already exists for the same employee and date
    $checkSql = "SELECT * FROM attendance WHERE eid = ? AND atdate = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param("is", $eid, $attendance_date);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<p style='color: red;'>Attendance already marked for Employee ID $eid on $attendance_date</p>";
    } else {
        // Insert new attendance record
        $insertSql = "INSERT INTO attendance (eid, atdate, firsthalf, secondhalf) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        $stmt->bind_param("isii", $eid, $attendance_date, $first_half, $second_half);

        if ($stmt->execute()) {
            echo "<p style='color: green;'>Attendance marked successfully for Employee ID $eid on $attendance_date</p>";
        } else {
            echo "<p style='color: red;'>Error marking attendance: " . $stmt->error . "</p>";
        }
    }
}

// Handle salary calculation and fetch attendance records
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate_salary'])) {
    $search_eid = $_POST['search_eid'];
    $search_month = $_POST['search_month'];
    $search_year = $_POST['search_year'];

    // Get employee's per-day salary
    $salarySql = "SELECT salary FROM employe WHERE eid = ?";
    $stmt = $conn->prepare($salarySql);
    $stmt->bind_param("i", $search_eid);
    $stmt->execute();
    $salaryResult = $stmt->get_result();
    $per_day_salary = $salaryResult->fetch_assoc()['salary'];

    // Fetch attendance data for the given month and year
    $attendanceSql = "SELECT atdate, firsthalf, secondhalf FROM attendance WHERE eid = ? AND MONTH(atdate) = ? AND YEAR(atdate) = ?";
    $stmt = $conn->prepare($attendanceSql);
    $stmt->bind_param("iii", $search_eid, $search_month, $search_year);
    $stmt->execute();
    $attendanceResults = $stmt->get_result();

    $total_salary = 0;
    $attendance_records = [];
    $salary_calculated = true;

    while ($row = $attendanceResults->fetch_assoc()) {
        $attendance_records[] = $row; // Store record for display
        if ($row['firsthalf'] && $row['secondhalf']) {
            $total_salary += $per_day_salary; // Full day present
        } elseif (!$row['firsthalf'] && !$row['secondhalf']) {
            $total_salary += 0; // Absent
        } else {
            $total_salary += $per_day_salary / 2; // Half day
        }
    }
    
}

// Fetch employees for dropdown
$employeeSql = "SELECT eid, ename FROM employe";
$employeeResult = $conn->query($employeeSql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance and Salary System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8f8;
            padding: 20px;
        }
        h2 { text-align: center; color: darkgreen; }
        form, .record-section {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #e7f3e7;
            color: darkgreen;
        }
        select, input[type="date"], input[type="number"] {
            padding: 5px;
        }
        button {
            padding: 10px 15px;
            background: darkgreen;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: green;
        }
    </style>
</head>
<body>
    <h2>Attendance and Salary System</h2>

    <!-- Mark Attendance Section -->
    <form method="POST">
        <h3>Mark Attendance</h3>
        <label for="eid">Employee:</label>
        <select name="eid" id="eid" required>
            <option value="">Select Employee</option>
            <?php while ($row = $employeeResult->fetch_assoc()): ?>
                <option value="<?php echo $row['eid']; ?>"><?php echo $row['ename']; ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="attendance_date">Date:</label>
        <input type="date" name="attendance_date" id="attendance_date" required><br><br>

        <label for="first_half">First Half:</label>
        <input type="checkbox" name="first_half" id="first_half"><br><br>

        <label for="second_half">Second Half:</label>
        <input type="checkbox" name="second_half" id="second_half"><br><br>

        <button type="submit" name="mark_attendance">Mark Attendance</button>
    </form>

    <!-- Salary Calculation Section -->
    <form method="POST">
        <h3>Calculate Salary</h3>
        <label for="search_eid">Employee:</label>
        <select name="search_eid" id="search_eid" required>
            <option value="">Select Employee</option>
            <?php
            $employeeResult->data_seek(0); // Reset employeeResult pointer
            while ($row = $employeeResult->fetch_assoc()): ?>
                <option value="<?php echo $row['eid']; ?>"><?php echo $row['ename']; ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="search_month">Month:</label>
        <select name="search_month" id="search_month" required>
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?php echo $m; ?>"><?php echo date('F', mktime(0, 0, 0, $m, 1)); ?></option>
            <?php endfor; ?>
        </select><br><br>

        <label for="search_year">Year:</label>
        <select name="search_year" id="search_year" required>
            <?php
            $currentYear = date('Y');
            for ($y = $currentYear - 5; $y <= $currentYear; $y++): ?>
                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
            <?php endfor; ?>
        </select><br><br>

        <button type="submit" name="calculate_salary">Calculate Salary</button>
    </form>

    <!-- Attendance Records and Salary Section -->
    <?php if ($salary_calculated): ?>
        <div class="record-section">
            <h3>Attendance Records and Salary</h3>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>First Half</th>
                        <th>Second Half</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td><?php echo $record['atdate']; ?></td>
                            <td><?php echo $record['firsthalf'] ? 'Present' : 'Absent'; ?></td>
                            <td><?php echo $record['secondhalf'] ? 'Present' : 'Absent'; ?></td>
                            <td>
                                <?php
                                if ($record['firsthalf'] && $record['secondhalf']) {
                                    echo "Full Day";
                                } elseif (!$record['firsthalf'] && !$record['secondhalf']) {
                                    echo "Absent";
                                } else {
                                    echo "Half Day";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p><strong>Total Salary:</strong> $<?php echo number_format($total_salary, 2); ?></p>
        </div>
    <?php endif; ?>
</body>
</html>
