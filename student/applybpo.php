<?php
session_start();
include_once __DIR__ . '/../config/db_connect.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
$student_id = $_SESSION['student_id'];

// Fetch student's CGPA
$stmt = $conn->prepare("SELECT cgpa FROM students WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$student_cgpa = $student['cgpa'] ?? 0;
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for BPO Company</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
       /* Reset & Base Styles */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

header {
    z-index: 10;
}

/* Banner and Graphics */
#main-banner {
    width: 100%;
    max-height: 550px;
    object-fit: cover;
    opacity: 0.9;
}

#side-graphic {
    position: absolute;
    top: 180px;
    right: 20px;
    width: 40%;
    max-width: 400px;
    opacity: 0.8;
    z-index: 1;
}

/* Content Wrapper */
.content-wrapper {
    position: relative;
    z-index: 2;
    padding: 30px 20px 100px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    margin-top: -400px;
    margin-left: 150px;
    width: 500px;
}

/* Application Form */
.application-form {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 10px;
    padding: 30px;
    max-width: 500px;
}

.form-title {
    color: #2c3e50;
    border-bottom: 3px solid #3498db;
    padding-bottom: 10px;
    margin-bottom: 25px;
    font-weight: bold;
    font-size: 24px;
}

/* Button Styling */
.btn-apply,
input[type="submit"].btn {
    background: linear-gradient(45deg, #F55197, #EE891A);
    color: white;
    font-weight: bold;
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    width: 100%;
    transition: transform 0.3s ease;
}

.btn-apply:hover,
input[type="submit"].btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 81, 151, 0.3);
}

/* Form Select */
.custom-select {
    padding: 0px;
    border-radius: 5px;
    align-content: center;
}

/* Responsive */
@media (max-width: 768px) {
    #side-graphic {
        display: none;
    }

    .application-form {
        margin: 0 auto;
        width: 90%;
    }

    .content-wrapper {
        padding: 20px;
        margin-top: 0;
        align-items: center;
        margin-left: 0;
        width: 100%;
    }

    #main-banner {
        height: 200px;
    }
}

    </style>
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>
</head>

<body>

    <!-- Main Banner -->
    <img src="../images/apply.png" id="main-banner" alt="Application Banner">
    <img src="../images/applyicon.png" id="side-graphic" alt="Application Graphic">

    <!-- Content -->
    <div class="content-wrapper">
        <div class="application-form">
            <h2 class="form-title">Apply for BPO Company</h2>

            <form action="check.inc.php" method="POST" style="margin-top: 50px; margin-left: 0px;">
                <div class="form-group col-md-12" style="width:600px">
                    <label for="company">Select a Company</label>
                    <select class="custom-select" name="company_id" required>
                        <option value="" disabled selected>Choose a Company</option>
                        <?php
                        $sql = "SELECT * FROM companies WHERE ctype = 'BPO' AND status = 'Active'";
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
                    <input class="btn" type="submit" name="check" value="Check Eligibility"
                        style="width: 200px; color: white; font-weight: bold; background: linear-gradient(to left, #F55197, #EE891A);">
                </div>
            </form>
        </div>
    </div>

    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script>
        $(document).ready(function () {
            // Highlight active menu
            $("#home").removeClass("active");
            $("#apply").addClass("active");
        });
    </script>

</body>

</html>