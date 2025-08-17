<?php
    session_start();
    include('../config/db_connect.php');// Make sure your DB connection file is correctly included

    if (!isset($_SESSION['student_id'])) {
        header("Location: login.php");
        exit();
    }

    $student_id = $_SESSION['student_id'];
    $sql = "SELECT * FROM students WHERE student_id = '$student_id'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <style>
        /* Global styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        #img2 {
            position: fixed;
            z-index: 0; /* Keep it behind content */
            margin-left: 55%;
            margin-top: 13vh;
        }

        #img1 {
            position: fixed;
            z-index: -1; /* Put this behind everything */
        }

        .content {
            position: relative;
            z-index: 1; /* Bring the content in front of images */
            margin-top: -800px; /* Adjust as needed */
            margin-left: 20px;
            max-width: 700px;
            margin-right: auto;
            padding: 20px;
            background-color: #fff;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
            border-radius: 8px;
        }

        /* Form container */
        h1 {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .form-group label {
            font-size: 16px;
            color: #333;
            margin-bottom: 5px;
        }

        .form-control {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fafafa;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #4181ED;
            outline: none;
        }

        button[type="submit"] {
            padding: 12px 20px;
            font-size: 18px;
            border: none;
            color: white;
            font-weight: bold;
            background: linear-gradient(to left, #4181ED, #3F4261);
            border-radius: 5px;
            cursor: pointer;
            width: 50%;
            margin: 20px auto;
            display: block;
            transition: background 0.3s ease;
        }

        button[type="submit"]:hover {
            background: linear-gradient(to right, #4181ED, #3F4261);
        }

        /* File input styling */
        input[type="file"] {
            padding: 10px;
            background-color: #fafafa;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        /* Responsive Styles */
        @media screen and (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }

            .form-group {
                width: 100%;
            }

            button[type="submit"] {
                width: 80%;
            }
        }

        @media screen and (max-width: 480px) {
            h1 {
                font-size: 24px;
            }
            button[type="submit"] {
                width: 100%;
            }
        }
    </style>
    <?php include_once 'includes/header1.php'; ?>
</head>
<body>
    <img id="img2" src="../images/editicon.png" width="650px" style="position: absolute; z-index: 0; margin-left: 55%; margin-top: 13vh;">
    <img src="../images/edit.png" id="img1" style="position: relative; z-index: -1;">

    <div class="content">
        <h1>Edit Profile</h1>
        <form action="../student/edit.inc.php" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Student ID</label>
                    <input type="text" class="form-control" name="student_id" value="<?= $row['student_id']; ?>" readonly>
                </div>
                <div class="form-group col-md-6">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name" value="<?= $row['name']; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" value="<?= $row['email']; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>Phone</label>
                    <input type="text" class="form-control" name="phone" value="<?= $row['phone']; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Department</label>
                    <input type="text" class="form-control" name="department" value="<?= $row['department']; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>CGPA</label>
                    <input type="text" class="form-control" name="cgpa" value="<?= $row['cgpa']; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-12">
                    <label>Resume (PDF only)</label><br>
                    <input type="file" name="resume">
                    <?php if (!empty($row['resume_path'])): ?>
                        <br><small>Current: <a href="<?= $row['resume_path']; ?>" target="_blank">View Resume</a></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row justify-content-center">
                <button type="submit" class="btn col-md-6" name="edit">Update Profile</button>
            </div>

        </form>
    </div>
    <?php include_once 'includes/footer.php'; ?>
</body>
</html>

