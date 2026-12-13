<?php
// Start session
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Database connection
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

// Initialize the employee variable
$employee = null;

// Fetch employee details based on the logged-in user
$logged_in_username = $_SESSION['username'];
$sql = "SELECT * FROM employe WHERE ename = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("s", $logged_in_username);
    if (!$stmt->execute()) {
        die("Execution failed: " . $stmt->error);
    }
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $employee = $result->fetch_assoc();
    }

    $stmt->close();
} else {
    die("Error preparing statement: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details - Menorah Resort</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa; /* Light grey background */
            color: #343a40; /* Dark text */
            font-family: 'Arial', sans-serif;
        }
        .form-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #ffffff; /* White background for form */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile {
            text-align: center;
            margin-bottom: 20px;
        }
        .employee-image {
            max-width: 150px; /* Decrease the width of the image */
            height: auto;
            border-radius: 10px;
            margin-bottom: 20px; /* Space below the image */
        }
        .form-group label {
            font-weight: bold; /* Bold labels */
            color: #28a745; /* Green labels */
        }
        .alert {
            text-align: center; /* Center align alert message */
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <div class="profile">
            <?php if ($employee['eimg']): ?>
                <img src="<?php echo htmlspecialchars($employee['eimg']); ?>" alt="Employee Image" class="employee-image">
            <?php else: ?>
                <p>No image available</p>
            <?php endif; ?>
            <h4><?php echo htmlspecialchars($employee['ename']); ?></h4>
        </div>

        <?php if ($employee): ?>
            <form>
                <div class="form-group">
                    <label for="eid">ID:</label>
                    <input type="text" class="form-control" id="eid" value="<?php echo htmlspecialchars($employee['eid']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" class="form-control" id="address" value="<?php echo htmlspecialchars($employee['address']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="appointment">Appointment:</label>
                    <input type="text" class="form-control" id="appointment" value="<?php echo htmlspecialchars($employee['appointment']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="salary">Salary:</label>
                    <input type="text" class="form-control" id="salary" value="<?php echo htmlspecialchars($employee['salary']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="text" class="form-control" id="phone" value="<?php echo htmlspecialchars($employee['phone']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="idproof">ID Proof:</label>
                    <input type="text" class="form-control" id="idproof" value="<?php echo htmlspecialchars($employee['idproof']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="role">Role:</label>
                    <input type="text" class="form-control" id="role" value="<?php echo htmlspecialchars($employee['role']); ?>" readonly>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                No details found for the logged-in user.
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
