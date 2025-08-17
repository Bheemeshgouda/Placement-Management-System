<?php
session_start();
include_once '../config/db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php'); // or your login page
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feed</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <?php include_once __DIR__ . '/includes/header.php'; ?>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        #img1 {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }
        .content {
            margin: 80px 20px 20px 20px;
            width: 700px;
        }
        .feed-box {
            width: 700px;
            max-width: 100%;
            height: 400px;
            overflow-y: auto;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
        }
        textarea {
            width: 600px;
            padding: 10px;
            resize: vertical;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }
        .btn-post {
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            padding: 10px 20px;
            border: none;
        }
        .btn-post:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<img src="../images/feed.png" id="img1">

<div class="container content">
    <h1 class="text-center mb-4">Feed</h1>

    <!-- Post a new message -->
    <form action="feed.inc.php" method="POST">
        <textarea name="message" rows="3" placeholder="Write something..." required></textarea><br>
        <button type="submit" name="post" class="btn-post">Post</button>
    </form>

    <br><br>

    <!-- Display feed messages -->
    <div class="feed-box">
        <?php
        // Fetch all posts
        $sql = "SELECT * FROM feed ORDER BY date DESC, time DESC";
        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                // Fetch admin name
                $admin_id = $row['admin_id'];
                $admin_sql = "SELECT admin_name FROM admins WHERE admin_id = '$admin_id'";
                $admin_res = mysqli_query($conn, $admin_sql);
                $admin_row = mysqli_fetch_assoc($admin_res);
                $admin_name = $admin_row ? $admin_row['admin_name'] : 'Unknown Admin';
                ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title"><i class="far fa-user-circle"></i> <?php echo htmlspecialchars($admin_name); ?></h6>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                        <p><small><?php echo htmlspecialchars($row['date']) . ' ' . htmlspecialchars($row['time']); ?></small></p>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No posts yet.</p>";
        }
        ?>
    </div>

</div>
<?php include_once __DIR__ . '/includes/footer.php'; ?>
<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
