<?php
    include_once __DIR__ . '/../config/db_connect.php'; // Include database connection

    if (isset($_GET['id'])) {
        $company_id = $_GET['id'];

        // Delete query
        $delete_sql = "DELETE FROM companies WHERE company_id = '$company_id'";

        if (mysqli_query($conn, $delete_sql)) {
            echo "Company deleted successfully.";
            header("Location: viewcompany.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
?>
