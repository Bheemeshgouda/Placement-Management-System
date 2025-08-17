<?php
session_start();
include('../config/db_connect.php'); 

// Check if the form is submitted to change the password
if (isset($_POST['change'])) {
    // Get the current logged-in admin's admin_id from the session
    $admin_id = $_SESSION['admin_id']; // Ensure that the admin_id is stored in the session when logging in
    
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
        // Hash the new password before saving it to the database
        $hashedPwd = password_hash($pwd1, PASSWORD_DEFAULT);

        // SQL query to update the password for the logged-in admin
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

<!doctype html>
<html lang="en">
  <head>
    <?php include_once 'includes/header.php'; ?>
    
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="css/addcomp.css">
    <link rel="stylesheet" type="text/css" href="css/change.css">
    <title>Change Password</title>

    <style>
      #img1 {
        position: relative;
        z-index: 0;
        width: 100%;
        height: 100%;
      }

      .content {
        position: relative;
        z-index: 1; /* Ensure content is above the background image */
        padding: 20px;
        width: 500px;
        margin-top: -800px;
      }

      #img2 {
        position: absolute;
        z-index: 2;
        margin-left: 50%;
        margin-top: 20vh;
      }
    </style>
  </head>
  <body>
    <div>
      <img id="img2" src="../images/pass.png" width="550px">
    </div>
    <img src="../images/aboutbg.png" id="img1">
    
    <div class="content">
      <br> <br> 
      <h1 align="center" style="margin-left: 50px;">Change Password</h1> <br>
      <br><br>
      <div class="row justify-content-center">
        <form action="changepass.inc.php" method="POST">
          <?php include('../config/db_connect.php'); ?>
          <div class="center">
            <div class="form-group">
              <label>Enter Password</label>
              <input type="password" class="form-control" id="id" name="pwd1" required>
            </div>
            <div class="form-group">
              <label>Confirm Password</label>
              <input type="password" class="form-control" id="itemname" name="pwd2" required>
            </div>

            <button type="submit" class="btn" name="change" style="color: white; font-weight: bold; background: linear-gradient(to left, #4181ED, #3F4261);">Change Password</button>
          </div>
        </form>
      </div>
    </div>
    
    <?php include_once 'includes/footer.php'; ?> 

    <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    <script>
      $(document).ready(function() {
         $("#add").removeClass("active");
        $("#change").addClass("active");
      });
    </script>
  </body>
</html>
