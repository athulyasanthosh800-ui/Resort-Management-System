<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms</title>
    <style>
        /* Basic Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff; 
            color: green; 
        }
        h1 {
            color: darkgreen; 
            text-align: center; 
            font-size: 2em; 
        }
        .add-room-container {
            text-align: right;
            margin-right: 10%;
        }
        .add-room {
            display: inline-block;
            margin: 20px 0; 
            width: 50px;
            height: 50px;
            background-color: green;
            color: white;
            text-align: center;
            border-radius: 50%;
            font-size: 2em;
            text-decoration: none;
            line-height: 50px;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #e7f3e7; 
            font-weight: bold; 
        }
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
            padding-top: 60px;
        }
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border: 1px solid #888;
            width: 40%;
            max-width: 600px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 4px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background-color: green;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Manage Rooms</h1>

    <div class="add-room-container">
        <a href="addroom.php" class="add-room">&#43;</a>
    </div>

    <?php
    $servername = "localhost";  
    $username = "root";         
    $password = "";             
    $dbname = "menorah";        

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST['update'])) {
        $roomid = $_POST['roomid'];
        $roomno = $_POST['roomno'];
        $roomtype = $_POST['roomtype'];
        $price = $_POST['price'];
        $status = $_POST['status'];
        $facilities = $_POST['facilities'];
        $capacity = $_POST['capacity'];

        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if ($_FILES["image"]["tmp_name"]) {
            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if ($check !== false) {
                if ($_FILES["image"]["size"] > 5000000) {
                    echo "Sorry, your file is too large.";
                    $uploadOk = 0;
                }
                if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
                    echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                    $uploadOk = 0;
                }
                if ($uploadOk == 1 && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $imagePath = $target_file;
                }
            } else {
                echo "File is not an image.";
                $uploadOk = 0;
            }
        } else {
            $imagePath = $_POST['existing_image'];
        }

        $update_sql = $conn->prepare("UPDATE rooms SET roomno = ?, roomtype = ?, price = ?, facilities = ?, status = ?, image = ?, capacity = ? WHERE roomid = ?");
        $update_sql->bind_param("ssdsssii", $roomno, $roomtype, $price, $facilities, $status, $imagePath, $capacity, $roomid);

        if ($update_sql->execute()) {
            echo "<p>Room updated successfully.</p>";
        } else {
            echo "<p>Error: " . $update_sql->error . "</p>";
        }
        $update_sql->close();
    }

    $result = $conn->query("SELECT * FROM rooms");

    if ($result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>Room No</th>
                    <th>Room Type</th>
                    <th>Facilities</th>
                    <th>Capacity</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['roomno']}</td>
                    <td>{$row['roomtype']}</td>
                    <td>{$row['facilities']}</td>
                    <td>{$row['capacity']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['status']}</td>
                    <td><img src='{$row['image']}' alt='Room Image' style='width: 100px; height: auto;'></td>
                    <td>
                        <button onclick='openEditModal({$row['roomid']}, \"{$row['roomno']}\", \"{$row['roomtype']}\", {$row['price']}, \"{$row['status']}\", \"{$row['facilities']}\", \"{$row['image']}\", {$row['capacity']})'>Edit</button>
                    </td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No rooms found.</p>";
    }

    $conn->close();
    ?>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <span onclick="closeEditModal()" style="cursor:pointer">&times;</span>
            <h2>Edit Room</h2>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="roomid" id="roomid">
                <input type="hidden" name="existing_image" id="existing_image">

                <label for="roomno">Room No:</label>
                <input type="text" id="roomno" name="roomno" required>

                <label for="roomtype">Room Type:</label>
                <input type="text" id="roomtype" name="roomtype" required>

                <label for="price">Price:</label>
                <input type="number" step="0.01" id="price" name="price" required>

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Available">Available</option>
                    <option value="Booked">Booked</option>
                    <option value="Maintenance">Maintenance</option>
                </select>

                <label for="facilities">Facilities:</label>
                <textarea id="facilities" name="facilities"></textarea>

                <label for="capacity">Capacity:</label>
                <input type="number" id="capacity" name="capacity" required>

                <label for="image">Image:</label>
                <input type="file" id="image" name="image">

                <input type="submit" name="update" value="Update Room">
            </form>
        </div>
    </div>

    <script>
        function openEditModal(roomid, roomno, roomtype, price, status, facilities, image, capacity) {
            document.getElementById('roomid').value = roomid;
            document.getElementById('roomno').value = roomno;
            document.getElementById('roomtype').value = roomtype;
            document.getElementById('price').value = price;
            document.getElementById('status').value = status;
            document.getElementById('facilities').value = facilities;
            document.getElementById('capacity').value = capacity;
            document.getElementById('existing_image').value = image;

            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            }
        };
    </script>
</body>
</html>
