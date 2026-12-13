<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Menorah Resort</title>
    <style>
        body {
            font-family: Georgia, 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
        }

        nav.sidebar {
            width: 250px;
            background-color: #ffffff;
            color: #208305;
            display: flex;
            flex-direction: column;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        nav.sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
        }

        nav.sidebar a {
            padding: 10px;
            font-family: Geneva, sans-serif;
            color: #157e0f;
            font-size: 20px;
            margin-bottom: 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        nav.sidebar a:hover {
            background-color: #cccccc;
        }

        nav.sidebar form {
            margin-top: auto;
            display: flex;
            justify-content: center;
        }

        nav.sidebar button {
            background-color: #165212;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        nav.sidebar button:hover {
            background-color: #049e19;
        }

        .content {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
    <script>
        function loadContent(url) {
            document.querySelector('iframe[name="content-frame"]').src = url;
        }
    </script>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar">
    <h2>Employee Dashboard</h2>
    
    <a href="#" onclick="loadContent('view_employe.php')">
        Employee
    </a>

    <a href="#" onclick="loadContent('view_rooms.php')">
        Room
    </a>

    <a href="#" onclick="loadContent('attendances.php')">
        Attendance
    </a>

    <!-- Booking link that loads get_todays_bookings.php -->
    <a href="#" onclick="loadContent('get_todays_bookings.php')">
        Booking
    </a>

    <form action="front.html" method="post">
        <button type="submit">LOG OUT</button>
    </form>
</nav>

<!-- Content area -->
<div class="content">
    <!-- Default page set here -->
    <iframe name="content-frame" src="view_employe.php"></iframe>
</div>

</body>
</html>
