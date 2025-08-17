<?php
session_start();
include('../config/db_connect.php');
include_once __DIR__ . '/../student/includes/header1.php'; // ✅ HEADER INCLUDED
?>

<div class="container">
<?php
if (isset($_POST['check']) && isset($_POST['company_id']) && !empty($_POST['company_id'])) {

    if (!isset($_SESSION['student_id'])) {
        echo "<p class='text-danger'>Error: You are not logged in. Please log in first.</p>";
        exit;
    }

    $company_id = $_POST['company_id'];
    $student_id = $_SESSION['student_id'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM companies WHERE company_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $company_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($res) > 0) {
        $companyData = mysqli_fetch_assoc($res);
        $companyName = $companyData['company_name'];
        $compCgpa = $companyData['min_cgpa'];

        $stmt1 = mysqli_prepare($conn, "SELECT * FROM students WHERE student_id = ?");
        mysqli_stmt_bind_param($stmt1, "s", $student_id);
        mysqli_stmt_execute($stmt1);
        $res1 = mysqli_stmt_get_result($stmt1);

        if (mysqli_num_rows($res1) > 0) {
            $studentData = mysqli_fetch_assoc($res1);
            $studCgpa = $studentData['cgpa'];

            if ($studCgpa >= $compCgpa) {
                $chance = ($studCgpa > 8.5) ? 90 : (($studCgpa > 7.5) ? 80 : 60);
                $color = ($chance == 90) ? 'bg-success' : (($chance == 80) ? 'bg-primary' : 'bg-warning');
                ?>
                <h5>Good Job, Your CGPA matches the requirement for <b><?php echo htmlspecialchars($companyName); ?></b></h5><br>
                <p class="lead">Chances of getting placed</p>
                <div class="progress">
                    <div class="progress-bar <?php echo $color; ?>" role="progressbar" style="width: <?php echo $chance; ?>%;" aria-valuenow="<?php echo $chance; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $chance; ?>%</div>
                </div><br><br>
                <p class="lead">Apply now!</p>
                <p class="medium text-danger"><i class="fas fa-exclamation-circle"></i> Make sure your CGPA is updated in your <b><u><a href="../student/editprofile.php" class="text-danger">Edit Profile</a></u></b> section!</p>
                <a href="../student/apply.inc.php?comp_id=<?php echo urlencode($company_id); ?>" class="btn">Apply</a>
                <?php
            } else {
                ?>
                <h5>Your CGPA doesn't meet the minimum requirement for <b><?php echo htmlspecialchars($companyName); ?></b></h5><br>
                <p class="lead">Chances of getting placed</p>
                <div class="progress">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">50%</div>
                </div><br><br>
                <p class="lead">Sorry, you are not eligible!</p>
                <p class="medium text-danger"><i class="fas fa-exclamation-circle"></i> Please update your CGPA in the <b><u><a href="../student/editprofile.php" class="text-danger">Edit Profile</a></u></b> section!</p>
                <button class="btn-disabled" disabled>Apply</button>
                <?php
            }
        } else {
            echo "<p class='text-danger'>Student record not found.</p>";
        }
    } else {
        echo "<p class='text-danger'>Selected company not found in database.</p>";
    }

} else {
    echo "<p class='text-danger'>Company not selected or form not submitted correctly.</p>";
}
?>
</div>

<?php include_once __DIR__ . '/../student/includes/footer.php'; // ✅ FOOTER INCLUDED ?>

<style>
    /* General container styling */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f4;
    color: #333;
    line-height: 1.6;
    padding: 20px;
}

/* Container for the eligibility check result */
.container {
    max-width: 600px;
    margin: 0 auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

/* Heading styles */
h5 {
    font-size: 1.5rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
    text-align: center;
}

/* Lead paragraph styling */
.lead {
    font-size: 1.2rem;
    font-weight: 500;
    color: #555;
    margin-bottom: 10px;
    text-align: center;
}

/* Progress bar container */
.progress {
    height: 25px;
    background-color: #e9ecef;
    border-radius: 5px;
    overflow: hidden;
    margin: 0 auto;
    max-width: 500px;
}

/* Progress bar styling */
.progress-bar {
    height: 100%;
    font-size: 1rem;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: width 0.6s ease;
}

/* Custom background colors for progress bar (complementing Bootstrap) */
.bg-success {
    background-color: #28a745 !important;
}

.bg-primary {
    background-color: #007bff !important;
}

.bg-warning {
    background-color: #ffc107 !important;
}

.bg-danger {
    background-color: #dc3545 !important;
}

/* Warning/error text styling */
.text-danger {
    color: #dc3545 !important;
    font-size: 1rem;
    margin-top: 15px;
    text-align: center;
}

.text-danger a {
    color: #dc3545;
    text-decoration: underline;
}

.text-danger a:hover {
    color: #a71d2a;
}

/* Apply button styling */
.btn {
    display: inline-block;
    padding: 10px 20px;
    font-size: 1rem;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    border-radius: 5px;
    transition: opacity 0.3s ease;
    background: linear-gradient(to left, #F55197, #EE891A);
    color: white;
    border: none;
    width: 150px;
    margin: 10px auto;
    display: block;
}

.btn:hover {
    opacity: 0.9;
    color: white;
}

/* Disabled button styling */
.btn-disabled {
    background: linear-gradient(to left, #F55197, #EE891A);
    opacity: 0.6;
    cursor: not-allowed;
    color: white;
    font-weight: bold;
    padding: 10px 20px;
    border-radius: 5px;
    width: 150px;
    text-align: center;
    margin: 10px auto;
    display: block;
}

/* Icon styling for warning */
.fas.fa-exclamation-circle {
    margin-right: 5px;
}

/* Responsive design */
@media (max-width: 576px) {
    .container {
        padding: 15px;
    }

    h5 {
        font-size: 1.2rem;
    }

    .lead {
        font-size: 1rem;
    }

    .progress {
        height: 20px;
    }

    .btn, .btn-disabled {
        width: 120px;
        padding: 8px 15px;
        font-size: 0.9rem;
    }
}
</style>
