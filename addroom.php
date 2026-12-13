<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Room</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: green;
        }
        h1 {
            color: darkgreen;
            text-align: center;
            font-size: 2em;
        }
        form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 20px auto;
        }
        label {
            margin-top: 5px;
            display: block;
            font-size: 1.1em;
        }
        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 3px;
            margin-top: 1px;
            border: 1px solid #ccc;
            border-radius: 2px;
            font-size: 1.1em;
        }
        input[type="submit"] {
            background-color: green;
            color: white;
            border: none;
            padding: 5px;
            border-radius: 1px;
            cursor: pointer;
            margin-top: 5px;
            font-size: 1.1em;
        }
        input[type="submit"]:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
    <h1>Add a New Room</h1>

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "menorah";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $roomno = $_POST['roomno'];
        $roomtype = $_POST['roomtype'];
        $price = $_POST['price'];
        $status = $_POST['status'];
        $facilities = $_POST['facilities'];
        $capacity = $_POST['capacity'];
        
        $image = $_FILES['image']['name'];
        $target_dir = "uploads/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $target_file = $target_dir . basename($image);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check === false) {
            echo "<p>File is not an image.</p>";
            $uploadOk = 0;
        }

        if ($_FILES['image']['size'] > 500000) {
            echo "<p>Sorry, your file is too large.</p>";
            $uploadOk = 0;
        }

        if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            echo "<p>Sorry, only JPG, JPEG, PNG & GIF files are allowed.</p>";
            $uploadOk = 0;
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $insert_sql = $conn->prepare("INSERT INTO rooms (roomno, roomtype, price, status, facilities, image, capacity) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $insert_sql->bind_param("ssdsssi", $roomno, $roomtype, $price, $status, $facilities, $target_file, $capacity);

                if ($insert_sql->execute()) {
                    echo "<p>Room added successfully.</p>";
                } else {
                    echo "<p>Error: " . $insert_sql->error . "</p>";
                }

                $insert_sql->close();
            } else {
                echo "<p>Sorry, there was an error uploading your file.</p>";
            }
        }
    }

    $conn->close();
    ?>
    
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="roomno">Room No:</label>
        <input type="text" id="roomno" name="roomno" pattern="^[a-zA-Z0-9\s]+$" required><br><br>

        <label for="roomtype">Room Type:</label>
        <input type="text" id="roomtype" name="roomtype" pattern="^[a-zA-Z\s]+$" required><br><br>

        <label for="price">Price:</label>
        <input type="number" step="0.01" id="price" name="price" required><br><br>

        <label for="facilities">Facilities:</label>
        <input type="text" id="facilities" name="facilities" required><br><br>

        <label for="status">Status:</label>
        <select id="status" name="status" required>
            <option value="Available">Available</option>
            <option value="Not Available">Not Available</option>
        </select><br><br>

        <label for="capacity">Capacity:</label>
        <input type="number" id="capacity" name="capacity" min="1" required><br><br>

        <label for="image">Image:</label>
        <input type="file" id="image" name="image" accept="image/*" required><br><br>

        <input type="submit" value="Add Room">
    </form>
</body>
</html>
