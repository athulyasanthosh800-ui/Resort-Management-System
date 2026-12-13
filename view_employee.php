<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "menorah";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$edit_employee = null;
$search_query = '';

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->begin_transaction();

    try {
        $sql = "DELETE FROM attendance WHERE eid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();

        $sql = "DELETE FROM employe WHERE eid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            echo "Employee deleted successfully.";
        } else {
            throw new Exception("Error deleting employee: " . $conn->error);
        }
        $stmt->close();

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        echo $e->getMessage();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle editing
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql = "SELECT * FROM employe WHERE eid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $edit_employee = $result->fetch_assoc();
    }

    $stmt->close();
}

// Handle update
if (isset($_POST['update'])) {
    $eid = $_POST['eid'];
    $ename = $_POST['ename'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $appointment = $_POST['appointment'];
    $salary = $_POST['salary'];
    $phone = $_POST['phone'];
    $idproof = $_POST['idproof'];
    $role = $_POST['role'];

    // Image upload handling
    $target_file = null;
    if ($_FILES['eimg']['name']) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["eimg"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is an actual image
        $check = getimagesize($_FILES["eimg"]["tmp_name"]);
        if ($check === false) {
            echo "File is not an image.";
            $uploadOk = 0;
        }

        // Check file size (limit to 2MB)
        if ($_FILES["eimg"]["size"] > 2000000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }

        if ($uploadOk == 1 && move_uploaded_file($_FILES["eimg"]["tmp_name"], $target_file)) {
            // File uploaded successfully
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }

    // Update employee data
    if ($target_file) {
        $sql = "UPDATE employe SET ename=?, address=?, password=?, appointment=?, salary=?, phone=?, idproof=?, role=?, eimg=? WHERE eid=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssi", $ename, $address, $password, $appointment, $salary, $phone, $idproof, $role, $target_file, $eid);
    } else {
        $sql = "UPDATE employe SET ename=?, address=?, password=?, appointment=?, salary=?, phone=?, idproof=?, role=? WHERE eid=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $ename, $address, $password, $appointment, $salary, $phone, $idproof, $role, $eid);
    }

    if ($stmt->execute()) {
        echo "Employee updated successfully.";
    } else {
        echo "Error updating employee: " . $conn->error;
    }

    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle search by eid
if (isset($_POST['search'])) {
    $search_query = $_POST['search_query'];
}

// Fetch employees with search functionality
$sql = "SELECT * FROM employe WHERE eid LIKE ?";
$stmt = $conn->prepare($sql);
$search_term = "%$search_query%";
$stmt->bind_param("s", $search_term);
$stmt->execute();
$result = $stmt->get_result();

$employe = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $employe[] = $row;
    }
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Employees - Menorah Resort</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 20px;
        background-color: #ffffff; /* Change background to white */
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2aa015;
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
        background-color: #28a745; /* Change header background to green */
        color: #ffffff; /* Change header text color to white */
    }



        .actions {
            display: flex;
            gap: 10px;
        }

        .actions button {
            padding: 5px 10px;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .edit-button {
            background-color: #28a745;
        }

        .edit-button:hover {
            background-color: #218838;
        }

        .delete-button {
            background-color: #dc3545;
        }

        .delete-button:hover {
            background-color: #c82333;
        }

        .add-button-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }

        .add-button {
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .add-button:hover {
            background-color: #218838;
        }

        .search-container {
            margin-bottom: 20px;
            text-align: left;
        }

        .search-container input[type="text"] {
            padding: 5px;
            margin-right: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .search-container input[type="submit"] {
            padding: 5px 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-container input[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 10px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border: 1px solid #888;
            width: 40%;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        h2.modal-header {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>View Employees</h2>

    <div class="search-container">
        <form method="POST">
            <input type="text" name="search_query" placeholder="Search by ID..." value="<?php echo htmlspecialchars($search_query); ?>">
            <input type="submit" name="search" value="Search">
        </form>
    </div>

    <div class="add-button-container">
        <a class="add-button" href="employe.php">Add Employee</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Password</th>
                <th>Appointment</th>
                <th>Salary</th>
                <th>Phone</th>
                <th>ID Proof</th>
                <th>Role</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($employe)): ?>
                <?php foreach ($employe as $employee): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($employee['eid']); ?></td>
                        <td><?php echo htmlspecialchars($employee['ename']); ?></td>
                        <td><?php echo htmlspecialchars($employee['address']); ?></td>
                        <td><?php echo htmlspecialchars($employee['password']); ?></td>
                        <td><?php echo htmlspecialchars($employee['appointment']); ?></td>
                        <td><?php echo htmlspecialchars($employee['salary']); ?></td>
                        <td><?php echo htmlspecialchars($employee['phone']); ?></td>
                        <td><?php echo htmlspecialchars($employee['idproof']); ?></td>
                        <td><?php echo htmlspecialchars($employee['role']); ?></td>
                        <td>
                            <?php if ($employee['eimg']): ?>
                                <img src="<?php echo htmlspecialchars($employee['eimg']); ?>" alt="Employee Image" style="width:50px;height:50px;">
                            <?php else: ?>
                                No image
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <button class="edit-button" onclick="openModal(<?php echo $employee['eid']; ?>, '<?php echo htmlspecialchars($employee['ename']); ?>', '<?php echo htmlspecialchars($employee['address']); ?>', '<?php echo htmlspecialchars($employee['password']); ?>', '<?php echo htmlspecialchars($employee['appointment']); ?>', '<?php echo htmlspecialchars($employee['salary']); ?>', '<?php echo htmlspecialchars($employee['phone']); ?>', '<?php echo htmlspecialchars($employee['idproof']); ?>', '<?php echo htmlspecialchars($employee['role']); ?>', '<?php echo htmlspecialchars($employee['eimg']); ?>')">Edit</button>
                            <a href="?delete_id=<?php echo $employee['eid']; ?>" onclick="return confirm('Are you sure you want to delete this employee?');">
                                <button class="delete-button">Delete</button>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="11">No employees found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Edit Employee Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 class="modal-header">Edit Employee</h2>
            <form id="editForm" method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="eid" id="eid">
                <label for="ename">Name:</label><br>
                <input type="text" id="ename" name="ename" required><br><br>
                <label for="address">Address:</label><br>
                <input type="text" id="address" name="address" required><br><br>
                <label for="password">Password:</label><br>
                <input type="text" id="password" name="password" required><br><br>
                <label for="appointment">Appointment:</label><br>
                <input type="text" id="appointment" name="appointment" required><br><br>
                <label for="salary">Salary:</label><br>
                <input type="text" id="salary" name="salary" required><br><br>
                <label for="phone">Phone:</label><br>
                <input type="text" id="phone" name="phone" required><br><br>
                <label for="idproof">ID Proof:</label><br>
                <input type="text" id="idproof" name="idproof" required><br><br>
                <label for="role">Role:</label><br>
                <input type="text" id="role" name="role" required><br><br>
                <label for="eimg">Employee Image:</label><br>
                <input type="file" id="eimg" name="eimg"><br><br>
                <input type="submit" name="update" value="Update">
            </form>
        </div>
    </div>

    <script>
        function openModal(eid, ename, address, password, appointment, salary, phone, idproof, role, eimg) {
            document.getElementById('eid').value = eid;
            document.getElementById('ename').value = ename;
            document.getElementById('address').value = address;
            document.getElementById('password').value = password;
            document.getElementById('appointment').value = appointment;
            document.getElementById('salary').value = salary;
            document.getElementById('phone').value = phone;
            document.getElementById('idproof').value = idproof;
            document.getElementById('role').value = role;
            document.getElementById('editModal').style.display = "block";
        }

        function closeModal() {
            document.getElementById('editModal').style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('editModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>