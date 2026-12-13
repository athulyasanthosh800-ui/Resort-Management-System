<?php
session_start();

// Handle adding room to session
if (isset($_POST['add_room'])) {
    $room = [
        'roomid' => $_POST['room_id'],
        'roomno' => $_POST['room_no'],
        'price' => $_POST['price'],
        'checkin' => $_POST['checkin_date'],
    ];

    $_SESSION['selected_rooms'][] = $room;

    echo json_encode(['success' => true]);
    exit();
}

// Handle removing room from session
if (isset($_POST['remove_room'])) {
    $room_id = $_POST['room_id'];

    // Remove the room from session
    foreach ($_SESSION['selected_rooms'] as $key => $room) {
        if ($room['roomid'] == $room_id) {
            unset($_SESSION['selected_rooms'][$key]);
            break;
        }
    }

    echo json_encode(['success' => true]);
    exit();
}
?>
