<?php
// Start the session to access session variables
session_start();

// Check if student_id is set in the session
if (!isset($_SESSION['student_id'])) {
    // If student_id is not set, redirect to login page or show an error
    echo "<p class='lead text-center'>You must be logged in to view this page.</p>";
    exit; // Stop execution
}

// Fetch student_id from session
$student_id = $_SESSION['student_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Help</title>
    <!-- <link rel="stylesheet" type="text/css" href="css/addcomp.css"> -->
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>
    <style>
        /* Basic styling for the body */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Container for the page content */
        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Styling for the main heading */
        h1.form-row {
            text-align: center;
            color: #333;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        /* Styling for the section titles (h3) */
        h3 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        /* Image styling */
        .img-thumbnail {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            width: 100%;
            max-width: 1200px;
            height: auto;
        }

        /* Space between images and paragraphs */
        p {
            margin-bottom: 20px;
        }

        /* Adjust the margins for each section */
        .container h3 {
            margin-top: 40px;
        }

        /* Footer styling */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        /* Active link styling in the navbar */
        #help.active {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1 class="form-row justify-content-center" style="margin-left: 100px;">Help</h1> <br>
        <br> <br>
        <h3>1. Homepage</h3> <br>
        <img src="../images/SS/home.png" alt="" width="1200px" class="img-thumbnail">
        <p></p><br> <p><br></p>
        <h3>2. Apply for a Company</h3> <br>
        <img src="../images/SS/applynow.png" alt="" width="1200px" class="img-thumbnail">
        <p></p><br> <p><br></p>
        <h3>3. Select Job Category</h3> <br>
        <img src="../images/SS/select.png" alt="" width="1200px" class="img-thumbnail">
        <p></p><br> <p><br></p>
        <h3>4. Click on Apply</h3> <br>
        <img src="../images/SS/apply.png" alt="" width="1200px" class="img-thumbnail">
        <p></p><br> <p><br></p>
        <h3>5. Click on a Company</h3> <br>
        <img src="../images/SS/company.png" alt="" width="1200px" class="img-thumbnail">
        <p></p><br> <p><br></p>
        <h3>6. Update your Status</h3> <br>
        <img src="../images/SS/status.png" alt="" width="1200px" class="img-thumbnail">
    </div>
    <br><br>
    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>
    <script>
        $(document).ready(function() {
            $("#home").removeClass("active");
            $("#help").addClass("active");
        });
    </script>
</body>
</html>
