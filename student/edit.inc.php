<?php
session_start();
include('../config/db_connect.php'); // Make sure this connects to your 'placement' DB

if (isset($_POST['edit'])) {
    $student_id = $_POST['student_id'];  // Change to student_id based on your table
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $cgpa = $_POST['cgpa'];
    
    // Prepare the SQL update statement
    $sql = "UPDATE students SET 
                name = ?, 
                email = ?, 
                phone = ?, 
                department = ?, 
                cgpa = ? 
            WHERE student_id = ?";

    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        echo "SQL error!";
        exit();
    } else {
        // Bind the parameters to the SQL query
        mysqli_stmt_bind_param($stmt, "ssssss", 
            $name, $email, $phone, $department, $cgpa, $student_id);
        
        // Execute the query
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // Redirect back with success message
        header("Location: ../student/editprofile.php?update=success");
        exit();
    }
} else {
    header("Location: ../student/editprofile.php");
    exit();
}
?>
