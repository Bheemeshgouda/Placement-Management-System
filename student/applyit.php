<?php 
session_start();
include('../config/db_connect.php'); // DB connection
include_once '../student/includes/header1.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Apply for Company</title>
    
    <!-- Bootstrap and jQuery -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js"></script>
    <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="css/index.css">
</head>
<body>


<!-- Background Images -->
<div>
    <img id="img2" src="../images/applyicon.png" width="600px" style="position: fixed; z-index: 1; margin-left: 55%; margin-top: 10vh;">
</div>
<img src="../images/apply.png" id="img1" style="position: fixed;">

<!-- Main Content -->
<div class="content" style="margin-top: 100px; margin-left: 100px;">
    <h2>Apply For an IT Company</h2>
</div>

<!-- Application Form -->
<form action="check.inc.php" method="POST" style="margin-top: 50px; margin-left: 100px;">
    <div class="form-group col-md-4">
        <label for="company">Select a Company</label>
        <select class="custom-select" name="company_id" required>
            <option value="" disabled selected>Choose a Company</option>
            <?php 
            $sql = "SELECT * FROM companies WHERE ctype = 'IT' AND status = 'Active'";
            $res = mysqli_query($conn, $sql);
            if (mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    echo '<option value="' . $row['company_id'] . '">' . $row['company_name'] . '</option>';
                }
            } else {
                echo '<option value="">No Companies Available</option>';
            }
            ?>
        </select>
    </div>
    
    <div class="form-group col-md-4">
        <input class="btn" type="submit" name="check" value="Check Eligibility" style="width: 200px; color: white; font-weight: bold; background: linear-gradient(to left, #F55197, #EE891A);"> 
    </div>
</form>

<?php include_once '../student/includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $("#home").removeClass("active");
    $("#apply").addClass("active");
});
</script>

</body>
</html>
