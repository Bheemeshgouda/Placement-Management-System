<?php
session_start();
include('../config/db_connect.php');
include_once __DIR__ . '/../student/includes/header1.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: ../student/login.php');
    exit();
}
$student_id = $_SESSION['student_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Companies Applied</title>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        crossorigin="anonymous">
    <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="css/index.css">
    <style>
        body {
            position: relative;
            min-height: 100vh;
        }

        #img2 {
            width: 500px;
            margin-top: 30px;
            margin-bottom: 30px;
            float: right;
            margin-right: 50px;
        }

        .content {
            padding: 50px;
            overflow: hidden;
            /* to clear float */
        }
    </style>
</head>

<body <div>
    <img id="img1" src="../images/mybg4.png"
        style="position: absolute; position: absolute; z-index: -1; margin-left: 0; margin-top: 0vh;" width="100%"
        height="1000px">
    </div>

    <div class="content">
        <div class="form-row mb-4">
            <div class="form-text">
                <h1 style="margin-left: 30px;">Companies Applied</h1>
            </div>
            &nbsp;
            <div class="form-text">
                <a href="category.php" class="btn btn-sm btn-danger" style="margin-left: 30px;">Apply Now</a>
            </div>
        </div>

        <?php
        $sql = "SELECT applications.application_id, applications.application_status, companies.company_name 
                FROM applications 
                INNER JOIN companies ON applications.company_id = companies.company_id
                WHERE applications.student_id = '$student_id' 
                AND applications.application_status != 'Selected' 
                AND applications.application_status != 'Rejected'";

        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                ?>
                <form>
                    <ul style="list-style: square; margin-left: 40px;">
                        <li class="lead">
                            <a href="viewcompanies.php?id=<?php echo $row['application_id']; ?>" class="text-dark">
                                <?php echo htmlspecialchars($row['company_name']); ?>
                            </a>
                        </li>
                    </ul>
                </form>
                <?php
            }
        } else {
            ?>
            <form>
                <p class="lead" style="margin-left: 30px;">You haven't applied for any companies!</p>
            </form>
            <?php
        }
        ?>

        <!-- Now put the image after all the company listings -->
        <div style="text-align: center;">
            <img id="img2" src="../images/applyicon.png" alt="Apply Icon">
        </div>

    </div>

    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

    <script>
        $(document).ready(function () {
            $("#home").removeClass("active");
            $("#apply").addClass("active");
        });
    </script>

</body>

</html>