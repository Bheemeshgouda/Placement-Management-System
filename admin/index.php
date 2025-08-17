<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/login.php");
    exit();
}
$admin_id = $_SESSION['admin_id'];
include_once __DIR__ . '/../config/db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed</title>
    <link rel="stylesheet" type="text/css" href="css/addcomp.css">
    <?php include_once __DIR__ . '/../admin/includes/header.php'; ?>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        #background-img {
            position: relative;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        #feed-icon {
            position: absolute;
            right: 5%;
            top: 20vh;
            width: 550px;
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
            margin: 100px auto;
            width: 700px;
            text-align: center;
            margin-top: -700px;
            margin-left: 50px;
        }

        h1 {
            font-size: 30px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
        }

        .pre-scrollable {
            overflow-y: auto;
            max-height: 400px;
            margin-bottom: 30px;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            padding: 15px;
            margin-bottom: 15px;
            text-align: left;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .card-text {
            font-size: 16px;
            color: #555;
            margin-top: 10px;
        }

        .card-body small {
            color: #777;
            font-size: 14px;
        }

        form {
            margin-top: 20px;
        }

        textarea.form-control {
            width: 100%;
            height: 120px;
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px;
            font-size: 16px;
            resize: none;
        }

        button.btn {
            width: 150px;
            background: linear-gradient(to left, #4181ED, #3F4261);
            border: none;
            padding: 10px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button.btn:hover {
            background-color: #355085;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 10px;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        @media (max-width: 768px) {
            .content {
                width: 90%;
            }

            #feed-icon {
                width: 300px;
            }
        }
    </style>
</head>
<body>

    <img id="background-img" src="../images/feed.png" alt="Background Image">
    <img id="feed-icon" src="../images/feedicon.png" alt="Feed Icon">

    <div class="content">
        <h1>FEED</h1>
        <div class="pre-scrollable">
            <div class="card">
                <div class="card-body">
                    <?php
                        $sql = "SELECT * FROM feed ORDER BY date DESC, time DESC";
                        $res = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($res) > 0) {
                            while ($row = mysqli_fetch_assoc($res)) {
                                $admin_id = $row['admin_id'];
                                $admin_sql = "SELECT admin_name FROM admins WHERE admin_id = '$admin_id'";
                                $admin_res = mysqli_query($conn, $admin_sql);
                                $admin_row = mysqli_fetch_assoc($admin_res);
                    ?>
                        <h6 class="card-title"><i class="far fa-user-circle"></i> <?php echo htmlspecialchars($admin_row['admin_name']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($row['message']); ?></p>
                        <small><?php echo htmlspecialchars($row['date']); ?></small>
                        <hr>
                    <?php
                            }
                        }
                    ?>
                </div>
            </div>
        </div>

        <form action="feed.inc.php" method="POST">
            <div class="form-group">
                <textarea class="form-control" name="message" placeholder="Post a Comment..."></textarea>
            </div>
            <div class="form-group">
                <button type="submit" class="btn" name="post">Post</button>
            </div>
        </form>
    </div>

    <?php include_once 'includes/footer.php'; ?>

    <script type="text/javascript" src="includes/jquery31.js"></script>
    <script>
        $(document).ready(function() {
            $("#add").removeClass("active");
            $("#cat").addClass("active");
        });
    </script>
</body>
</html>
