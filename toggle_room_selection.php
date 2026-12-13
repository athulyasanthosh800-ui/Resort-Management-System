<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $roomid = $_POST['roomid'];
    $roomno = $_POST['roomno'];
    $price = $_POST['price'];
    $checkin = $_POST['checkin'];

    if (!isset($_SESSION['selected_rooms'])) {
        $_SESSION['selected_rooms'] = [];
    }

    $response = [
        'action' => $action,
    ];

    $total_price = 0;

    if ($action === 'add') {
        $index = count($_SESSION['selected_rooms']);
        $_SESSION['selected_rooms'][] = [
            'roomid' => $roomid,
            'roomno' => $roomno,
            'price' => $price,
            'checkin' => $checkin,
        ];
        $response['index'] = $index;
        $response['checkin'] = $checkin;
    } else if ($action === 'remove') {
        foreach ($_SESSION['selected_rooms'] as $index => $room) {
            if ($room['roomid'] == $roomid) {
                unset($_SESSION['selected_rooms'][$index]);
                $_SESSION['selected_rooms'] = array_values($_SESSION['selected_rooms']); // Re-index array
                break;
            }
        }
        $response['index'] = $roomid;
    }

    // Recalculate the total price
    foreach ($_SESSION['selected_rooms'] as $room) {
        $total_price += $room['price'];
    }

    $response['total_price'] = $total_price;

    echo json_encode($response);
}
?>
