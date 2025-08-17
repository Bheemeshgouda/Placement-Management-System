<?php
session_start();
include_once __DIR__ . '/../config/db_connect.php';

if (isset($_POST['post'])) {
    $admin_id = $_SESSION['admin_id'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Get current date and time
    $date = date('Y-m-d');
    $time = date('H:i:s');

    // Insert into feed table
    $sql = "INSERT INTO feed (admin_id, message, date, time) VALUES ('$admin_id', '$message', '$date', '$time')";

    if (mysqli_query($conn, $sql)) {
        header("Location: feed.php");  // redirect back to feed page
        exit();
    } else {
        echo "Error posting your message.";
    }
} else {
    header("Location: feed.php");  // if directly accessing feed.inc.php, go back
    exit();
}
?>
