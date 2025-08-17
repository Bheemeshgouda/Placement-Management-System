<?php
require_once __DIR__ . '/../config/db_connect.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../student/login.php");
    exit();
}

// Check if job_id is provided
if (!isset($_GET['job_id']) || !is_numeric($_GET['job_id'])) {
    header("Location: ../student/view_jobs.php");
    exit();
}

$job_id = $_GET['job_id'];
$error_message = '';
$success_message = '';
$job_data = [];
$user_data = [];

// Fetch user data (CGPA and resume)
try {
    $stmt = $conn->prepare("SELECT cgpa, resume_path FROM students WHERE id = ?");
    $stmt->bind_param("s", $_SESSION['student_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("User not found");
    }
    
    $user_data = $result->fetch_assoc();
    $stmt->close();
} catch (Exception $e) {
    $error_message = $e->getMessage();
}

// Fetch job data
try {
    $current_date = date('Y-m-d');
    $stmt = $conn->prepare("SELECT title, role, company, required_cgpa, application_deadline 
                           FROM companeis 
                           WHERE id = ? AND application_deadline >= ?");
    $stmt->bind_param("is", $job_id, $current_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Job not found or application deadline has passed");
    }
    
    $job_data = $result->fetch_assoc();
    $stmt->close();
} catch (Exception $e) {
    $error_message = $e->getMessage();
}

// Check if user has already applied
try {
    $stmt = $conn->prepare("SELECT id FROM applications WHERE student_id = ? AND job_id = ?");
    $stmt->bind_param("ii", $_SESSION['student_id'], $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $error_message = "You have already applied for this job";
    }
    
    $stmt->close();
} catch (Exception $e) {
    $error_message = $e->getMessage();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error_message)) {
    try {
        // Validate CGPA requirement
        if ($user_data['cgpa'] < $job_data['required_cgpa']) {
            throw new Exception("Your CGPA does not meet the job requirements");
        }

        // Validate resume exists
        if (empty($user_data['resume_path']) || !file_exists(__DIR__ . "/../" . $user_data['resume_path'])) {
            throw new Exception("Please upload a resume in your profile before applying");
        }

        // Insert application
        $stmt = $conn->prepare("INSERT INTO applications (student_id, job_id, resume_path, application_date, status) 
                               VALUES (?, ?, ?, NOW(), 'Pending')");
        $stmt->bind_param("iis", $_SESSION['student_id'], $job_id, $user_data['resume_path']);
        
        if ($stmt->execute()) {
            $success_message = "Application submitted successfully!";
        } else {
            throw new Exception("Error submitting application: " . $conn->error);
        }
        
        $stmt->close();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job</title>
    <style>
    /* Base Styles */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        margin: 0;
        padding: 20px;
        background-color: #f5f5f5;
    }

    .container {
        max-width: 600px;
        margin: 20px auto;
        padding: 30px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #2c3e50;
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
    }

    /* Job Details */
    .job-details {
        margin-bottom: 20px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 5px;
    }

    .job-details h3 {
        color: #34495e;
        margin-top: 0;
        font-size: 22px;
    }

    .job-details .role {
        font-size: 18px;
        color: #2ecc71;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .job-details .company {
        font-weight: 600;
        color: #3498db;
        margin: 10px 0;
    }

    .job-details .cgpa {
        color: #7f8c8d;
        margin: 10px 0;
    }

    .job-details .deadline {
        color: #e74c3c;
        font-weight: 600;
        margin: 10px 0;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #34495e;
        font-weight: 600;
    }

    .resume-info {
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .resume-info a {
        color: #3498db;
        text-decoration: none;
    }

    .resume-info a:hover {
        text-decoration: underline;
    }

    /* Button Styles */
    button {
        width: 100%;
        padding: 15px;
        background-color: #3498db;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 15px;
    }

    button:hover {
        background-color: #2980b9;
    }

    button:disabled {
        background-color: #bdc3c7;
        cursor: not-allowed;
    }

    /* Messages */
    .error {
        background-color: #fee;
        color: #e74c3c;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
        border: 1px solid #e74c3c;
        position: relative;
        padding-left: 40px;
    }

    .error::before {
        content: "❗";
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
    }

    .success {
        background-color: #e8f6ef;
        color: #2ecc71;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
        border: 1px solid #2ecc71;
        position: relative;
        padding-left: 40px;
    }

    .success::before {
        content: "✓";
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
    }

    /* Back Link */
    .back-link {
        text-align: center;
        margin-top: 20px;
    }

    .back-link a {
        color: #3498db;
        text-decoration: none;
        font-weight: 600;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            margin: 10px;
            padding: 20px;
        }

        h2 {
            font-size: 24px;
        }

        .job-details h3 {
            font-size: 18px;
        }

        .job-details .role {
            font-size: 16px;
        }

        button {
            font-size: 14px;
        }
    }
    </style>
</head>
<body>
    <div class="container">
        <h2>Apply for Job</h2>
        
        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="success"><?= htmlspecialchars($success_message) ?></div>
        <?php else: ?>
            <div class="job-details">
                <h3><?= htmlspecialchars($job_data['title']) ?></h3>
                <p class="role">Role: <?= htmlspecialchars($job_data['role']) ?></p>
                <p class="company">Company: <?= htmlspecialchars($job_data['company']) ?></p>
                <p class="cgpa">Required CGPA: <?= htmlspecialchars(number_format($job_data['required_cgpa'], 2)) ?></p>
                <p class="deadline">Application Deadline: <?= htmlspecialchars($job_data['application_deadline']) ?></p>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Your CGPA:</label>
                    <p><?= htmlspecialchars(number_format($user_data['cgpa'], 2)) ?></p>
                </div>

                <div class="form-group">
                    <label>Resume:</label>
                    <p class="resume-info">
                        Using resume from your profile: 
                        <a href="<?= htmlspecialchars($user_data['resume_path']) ?>" target="_blank">View Resume</a>
                    </p>
                </div>

                <button type="submit" <?= $error_message ? 'disabled' : '' ?>>Submit Application</button>
            </form>
        <?php endif; ?>

        <div class="back-link">
            <p><a href="view_jobs.php">Back to Jobs</a></p>
        </div>
    </div>
</body>
</html>