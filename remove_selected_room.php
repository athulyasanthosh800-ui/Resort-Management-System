<?php
session_start();

if (isset($_POST['availability'])) {
    $index = $_POST['availability'];

    if (isset($_SESSION['selected_rooms'][$availability])) {
        unset($_SESSION['selected_rooms'][$availability]);
        $_SESSION['selected_rooms'] = array_values($_SESSION['selected_rooms']);
    }
}
?>
