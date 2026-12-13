<?php
include 'con.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ename = $_POST['ename'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $appointment = $_POST['appointment'];
    $salary = $_POST['salary'];
    $phone = $_POST['phone'];
    $idproof = $_POST['idproof'];
    $role = $_POST['role'];

    // Image upload handling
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
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO employe (ename, password, address, appointment, salary, phone, idproof, role, eimg) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdssss", $ename, $password, $address, $appointment, $salary, $phone, $idproof, $role, $target_file);

        if ($stmt->execute()) {
            echo "New employee added successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="password"], input[type="date"], input[type="number"], input[type="file"], select {
            margin-bottom: 5px;
            padding: 4px;
            border: 1px solid #ddd;
            border-radius: 2px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #2aa015;
            color: white;
            padding: 4px;
            border: none;
            border-radius: 2px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        a {
            text-decoration: none;
            color: #007bff;
            display: block;
            text-align: left;
            margin-top: 5px;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Add New Employee</h1>
    <form action="employe.php" method="post" enctype="multipart/form-data">
        <label for="eimg">Employee Image:</label>
        <input type="file" id="eimg" name="eimg" accept="image/*" required>
        
        <label for="ename">Employee Name:</label>
        <input type="text" id="ename" name="ename" required>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required>
        
        <label for="appointment">Appointment Date:</label>
        <input type="date" id="appointment" name="appointment" required>
        
        <label for="salary">Salary:</label>
        <input type="number" id="salary" name="salary" required>
        
        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" required>
        
        <label for="idproof">ID Proof:</label>
        <input type="text" id="idproof" name="idproof" required>
        
        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="admin">Admin</option>
            <option value="employee">Employee</option>
        </select>
        
        <input type="submit" value="Register">
    </form>
</div>
</body>
</html>
