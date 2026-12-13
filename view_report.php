
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Report - Menorah Resort</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #ffff;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            color:#157e0f;
            font-size:45px;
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
            text-align: center;
        }

        th {
            background-color: #ffff;
            color: #157e0f;
        }

        .filter-form {
            margin-bottom: 20px;
        }

        .filter-form select, .filter-form input {
            padding: 10px;
            margin-right: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .filter-form input[type="submit"] {
            background-color: #0ca809;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .filter-form input[type="submit"]:hover {
            background-color: #098b06;
        }
    </style>
</head>
<body>

    <h2>View Report</h2>

    <!-- Filter Form -->
    <form class="filter-form" action="view_report.php" method="get">
        <select name="filter" required>
            <option value="" disabled selected>Select Filter</option>
            <option value="date">Date</option>
            <option value="employee">Employee</option>
            <option value="room">Room</option>
        </select>
        <input type="text" name="value" placeholder="Enter value" required>
        <input type="submit" value="Filter">
    </form>

    <!-- Report Table -->
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Employee</th>
                <th>Room</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            
        </tbody>
    </table>

</body>
</html>