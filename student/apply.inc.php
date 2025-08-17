<?php
session_start();
include('../config/db_connect.php');

// Debug: Show session and GET data (optional, remove in production)
echo "<pre>";
echo "SESSION:\n";
print_r($_SESSION);
echo "GET:\n";
print_r($_GET);
echo "</pre>";

// Check if student is logged in and company ID is provided
if (isset($_SESSION['student_id']) && isset($_GET['comp_id']) && !empty($_SESSION['student_id']) && !empty($_GET['comp_id'])) {
    $student_id = $_SESSION['student_id'];
    $company_id = $_GET['comp_id'];

    // Check if the student has already applied for the company
    $check_sql = "SELECT * FROM applications WHERE student_id = ? AND company_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "si", $student_id, $company_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('You have already applied for this company.'); window.location.href='../student/viewapply.php';</script>";
    } else {
        $status = 'Applied';
        $applied_on = date("Y-m-d");

        // Debug info
        echo "Student ID: " . $student_id . "<br>";
        echo "Company ID: " . $company_id . "<br>";
        echo "Status: " . $status . "<br>";
        echo "Applied On: " . $applied_on . "<br>";

        // Insert application
        $sql = "INSERT INTO applications (student_id, company_id, application_status, applied_on) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "siss", $student_id, $company_id, $status, $applied_on);
        $res = mysqli_stmt_execute($stmt);

        if (!$res) {
            echo "<script>alert('Apply unsuccessful. Error: " . mysqli_error($conn) . "'); window.location.href='../student/viewapply.php';</script>";
        } else {
            echo "<script>alert('You have successfully applied for the company!'); window.location.href='../student/viewapply.php';</script>";
        }
        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($check_stmt);
    mysqli_close($conn);

} else {
    echo "<script>alert('Invalid request or you are not logged in.'); window.location.href='../student/login.php';</script>";
}
?>
