<?php
include_once '../config/db_connect.php';
session_start();

if (isset($_POST['change'])) {
    // Get session student_id
    if (!isset($_SESSION['student_id'])) {
        echo "<script>alert('Session expired. Please log in again.'); window.location.href='../login.php';</script>";
        exit();
    }

    $student_id = $_SESSION['student_id'];
    $pwd1 = $_POST['pwd1'];
    $pwd2 = $_POST['pwd2'];

    // Check if passwords match
    if ($pwd1 !== $pwd2) {
        echo "<script>alert('Passwords did not match!'); window.location.href='../student/changepass.php';</script>";
        exit();
    }

    // Hash the new password securely
    $hashedPwd = password_hash($pwd1, PASSWORD_DEFAULT);

    // Update password in database
    $sql = "UPDATE students SET password = ? WHERE student_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $hashedPwd, $student_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        echo "<script>alert('Password changed successfully.'); window.location.href='../student/changepass.php';</script>";
        exit();
    } else {
        echo "<script>alert('Something went wrong. Please try again.'); window.location.href='../student/changepass.php';</script>";
        exit();
    }
} else {
    header("Location: ../student/changepass.php");
    exit();
}
?>
