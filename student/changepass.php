<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>

    <!-- External Libraries -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
          integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm"
          crossorigin="anonymous">
    <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css"/>

    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="css/index.css">
    <link rel="stylesheet" type="text/css" href="css/change.css">

    <!-- Header Include -->
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>

    <!-- Optional base href (if needed for consistent paths) -->
    

    <style>
        #img1 {
            width: 100%;
            height: 600px;
            object-fit: cover;
            z-index: 0;
            opacity: 0.1;
            top: 0;
            left: 0;
            position: relative;
            margin-top: 200px;
        }

        #img2 {
            max-width: 500px;
            height: auto;
            top: 15vh;
            right: 5vw;
            opacity: 0.8;
            position: absolute;
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
            padding: 30px;
            margin-top: 60px;
            text-align: center;
            margin-top: -700px;
            margin-left: -900px;
        }

        form {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            /* box-shadow: 0 0 15px rgba(0,0,0,0.2); */
        }

        h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            font-weight: bold;
        }

        button.btn {
            margin-top: 10px;
            padding: 10px;
            font-size: 1rem;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            #img2 {
                display: none;
            }

            form {
                width: 100% !important;
                padding: 20px;
            }

            h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

    <img id="img1" src="../images/aboutbg.png" alt="img1">
    <img id="img2" src="../images/pass.png" alt="img2">

    <div class="content">
        <h1>Change Password</h1>
        <div class="row justify-content-center">
            <form action="changepass.inc.php" method="POST" style="width: 400px;">
                <div class="form-group">
                    <label>Enter New Password</label>
                    <input type="password" class="form-control" name="pwd1" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" class="form-control" name="pwd2" required>
                </div>
                <button type="submit" class="btn btn-block" name="change"
                        style="color: white; font-weight: bold; background: linear-gradient(to left, #4181ED, #3F4261);">
                    Change Password
                </button>
            </form>
        </div>
    </div>

    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

    <script>
        $(document).ready(function () {
            $("#add").removeClass("active");
            $("#change").addClass("active");
        });
    </script>
</body>
</html>
