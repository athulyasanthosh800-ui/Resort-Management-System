<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Selection and Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
            max-width: 800px;
            width: 100%;
            text-align: center;
        }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; text-align: left; }
        input[type="date"], select, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
        }
        button {
            cursor: pointer;
            font-weight: bold;
            background-color: #6e8efb;
            color: #fff;
            border: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        #saveBooking {
            margin-top: 20px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Select Available Rooms</h2>
        <form id="bookingForm" onsubmit="return false;">
            <div class="form-group">
                <label for="date">Select Date:</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="roomType">Room Type:</label>
                <select id="roomType" name="roomType" required>
                    <option value="balcony">Balcony</option>
                    <option value="normal">Normal</option>
                </select>
            </div>
            <button type="button" onclick="fetchAvailableRooms()">Check Availability</button>
        </form>

        <div id="availableRoomsContainer"></div>

        <h3>Selected Rooms</h3>
        <table id="selectedRoomsTable">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Facilities</th>
                    <th>Price</th>
                    <th>Capacity</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <button id="saveBooking" onclick="saveBooking()">Save Booking</button>
    </div>

    <script>
        let selectedRooms = [];

        async function fetchAvailableRooms() {
            const date = document.getElementById('date').value;
            const roomType = document.getElementById('roomType').value;

            if (!date || !roomType) {
                alert('Please select both a date and a room type.');
                return;
            }

            try {
                const response = await fetch("availability.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: `check_availability=true&date=${date}&room_type=${roomType}`
                });

                if (!response.ok) throw new Error("Failed to fetch available rooms.");
                const rooms = await response.json();

                const availableRoomsContainer = document.getElementById('availableRoomsContainer');
                availableRoomsContainer.innerHTML = '';
                selectedRooms = [];

                if (rooms.length === 0) {
                    availableRoomsContainer.innerHTML = `<p>No rooms available for the selected date and type.</p>`;
                    return;
                }

                rooms.forEach(room => {
                    const roomOption = document.createElement('div');
                    roomOption.innerHTML = ` 
                        <label>
                            <input type="checkbox" onchange="toggleRoomSelection(this, ${room.roomid}, '${room.roomno}', '${room.facilities}', ${room.price}, ${room.capacity})">
                            Room ${room.roomno} - ${room.facilities} - $${room.price}
                        </label>
                    `;
                    availableRoomsContainer.appendChild(roomOption);
                });
            } catch (error) {
                alert(error.message);
            }
        }

        function toggleRoomSelection(checkbox, roomid, roomno, facilities, price, capacity) {
            const tableBody = document.getElementById('selectedRoomsTable').querySelector('tbody');
            const saveBookingButton = document.getElementById('saveBooking');

            if (checkbox.checked) {
                selectedRooms.push({ roomid, roomno, facilities, price, capacity });

                const row = document.createElement('tr');
                row.id = `room-${roomid}`;
                row.innerHTML = `
                    <td>${roomno}</td>
                    <td>${facilities}</td>
                    <td>${price}</td>
                    <td>${capacity}</td>
                `;
                tableBody.appendChild(row);
            } else {
                selectedRooms = selectedRooms.filter(room => room.roomid !== roomid);
                const row = document.getElementById(`room-${roomid}`);
                if (row) tableBody.removeChild(row);
            }

            saveBookingButton.style.display = selectedRooms.length > 0 ? 'block' : 'none';
        }

        async function saveBooking() {
            const date = document.getElementById('date').value;

            if (!date || selectedRooms.length === 0) {
                alert('Please select a date and at least one room.');
                return;
            }

            try {
                const response = await fetch("save_booking.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ date, rooms: selectedRooms })
                });

                if (!response.ok) throw new Error("Failed to save booking.");
                const result = await response.json();

                if (result.success) {
                    alert('Booking saved successfully! Redirecting...');
                    window.location.href = "register.php"; // Redirect to register.php
                } else {
                    alert('Failed to save booking. Please try again.');
                }
            } catch (error) {
                alert(error.message);
            }
        }
    </script>
</body>
</html>
