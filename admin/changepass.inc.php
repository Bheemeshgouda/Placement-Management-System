<?php
// Including database connection
include('../config/db_connect.php'); 
session_start();  

// Check if the form is submitted to change the password
if (isset($_POST['change'])) {
    // Get the current logged-in admin's username (or admin_id from the session)
    $admin_id = $_SESSION['admin_id']; // Assuming admin_id is stored in the session
    
    // Get the entered passwords
    $pwd1 = $_POST['pwd1'];
    $pwd2 = $_POST['pwd2'];

    // Check if both passwords match
    if ($pwd1 != $pwd2) {
        ?>
        <script>
            alert("Passwords didn't match!!");
            window.location.replace("changepass.php");
        </script>
        <?php
    } else {
        // Hash the new password before saving
        $hashedPwd = password_hash($pwd1, PASSWORD_DEFAULT);

        // SQL query to update the password for the current admin
        $sql = "UPDATE admins SET password='$hashedPwd' WHERE admin_id='$admin_id'";

        // Execute the query
        if (mysqli_query($conn, $sql)) {
            ?>
            <script>
                alert("Password has been changed successfully");
                window.location.replace("changepass.php");
            </script>
            <?php
        } else {
            ?>
            <script>
                alert("Error updating password. Please try again.");
                window.location.replace("changepass.php");
            </script>
            <?php
        }
    }
}
?>
