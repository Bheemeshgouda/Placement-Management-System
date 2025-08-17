
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Feed</title>
    <link rel="stylesheet" type="text/css" href="css/index.css">
    <?php include_once 'includes/header1.php'; ?>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

#img2 {
    position: absolute;
    top: 18vh;
    left: 60%;
    width: 550px;
    z-index: 1;
    margin-left: -600px;
}

.content {
    position: relative;
    z-index: 2;
    /* padding: 20px; */
    margin-left: 5%;
    margin-right: 5%;
    margin-top: -500px; /*Overlaps the image slightly */
}

h1 {
    /* text-align: center ; */
    color: rgb(50, 47, 47);
    margin-bottom: 20px;
    margin-left: 300px ;
}

.card {
    background-color: #ffffff;
    border-radius: 10px;
    /* box-shadow: 0px 2px 8px rgba(0,0,0,0.1); */
    padding: 20px;
    margin-bottom: 15px;
}

.card-title {
    font-size: 18px;
    font-weight: bold;
    color: #007bff;
}

.card-text {
    font-size: 16px;
    color: #212529;
    margin-top: 10px;
}

small {
    color: #6c757d;
}

hr {
    border-top: 1px solid #dee2e6;
    margin-top: 20px;
    margin-bottom: 20px;
}

.pre-scrollable {
    overflow-y: auto;
    padding-right: 15px;
    background-color: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
}

/* .footer {
    margin-top: 500px;
    z-index: 1;
} */
    </style>
</head>
<body>
    <div>
        <img id="img2" src="../images/feedicon.png" width="550px" style="position: absolute; position: absolute; z-index: 1; margin-left: 0; margin-top: 12vh;">
    </div>
    <img src="../images/feed.png" id="img1" style="position: relative; height: 600px; width: 100%;">

    <div class="content" style="margin-top: -550px; margin-left: 10px;">
        <h1 class="form-row">FEED</h1>
        <br>
        <div class="pre-scrollable" style="width: 750px; height: 400px; scroll-behavior: auto;">
            <div style="max-height: 90vh;">
                <div class="card" style="border: none;">
                    <div class="card-body">
                        <?php
                        $sql = "SELECT f.message, f.date, f.time, a.admin_name 
                        FROM feed f 
                        JOIN admins a ON f.admin_id = a.admin_id 
                        ORDER BY f.date DESC, f.time DESC;";
                $res = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        ?>
                        <h5 class="card-title">
                            <i class="far fa-user-circle"></i>&nbsp;<?php echo htmlspecialchars($row['admin_name']); ?>
                        </h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['message']); ?></p>
                        <p><small><?php echo $row['date'] . ' ' . $row['time']; ?></small></p>
                        <hr>
                        <?php
                    }
                } else {
                    echo "<p>No feed messages yet.</p>";
                }
                
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="footer">
    <?php include_once 'includes/footer.php'; ?>
    </div>
    <script type="text/javascript" src="includes/jquery31.js"></script>
    <script>
        $(document).ready(function () {
            $("#add").removeClass("active");
            $("#cat").addClass("active");
        });
    </script>
</body>
</html>
