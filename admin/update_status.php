<?php
    include_once __DIR__ . '/../config/db_connect.php'; // Include database connection

    if (isset($_POST['student_id']) && isset($_POST['status'])) {
        $student_id = $_POST['student_id'];
        $status = $_POST['status'];

        // Update the student's status
        $update_sql = "UPDATE students SET status = '$status' WHERE student_id = '$student_id'";

        if (mysqli_query($conn, $update_sql)) {
            // After updating, create a notification for the student
            $message = "Your application status has been updated to: $status";
            $notification_sql = "INSERT INTO notifications (student_id, message) VALUES ('$student_id', '$message')";
            if (mysqli_query($conn, $notification_sql)) {
                echo "Status updated and notification sent!";
                header("Location: viewstudents.php");
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
?>
