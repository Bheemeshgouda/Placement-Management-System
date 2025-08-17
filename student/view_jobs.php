<?php
require_once __DIR__ . '/../config/db_connect.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../student/login.php");
    exit();
}

$error_message = '';
$jobs = [];
$user_cgpa = 0;

// Fetch user CGPA
try {
    $stmt = $conn->prepare("SELECT cgpa FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $_SESSION['student_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("User not found");
    }
    
    $user_data = $result->fetch_assoc();
    $user_cgpa = $user_data['cgpa'];
    $stmt->close();
} catch (Exception $e) {
    $error_message = $e->getMessage();
}

// Fetch available jobs where CGPA requirement is met
try {
    $current_date = date('Y-m-d');
    $stmt = $conn->prepare("SELECT id, title, role, company, description, required_cgpa, application_deadline 
                           FROM companeis
                           WHERE required_cgpa <= ? AND application_deadline >= ? 
                           ORDER BY application_deadline ASC");
    $stmt->bind_param("ds", $user_cgpa, $current_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
    
    $stmt->close();
} catch (Exception $e) {
    $error_message = $e->getMessage();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Jobs</title>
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
        max-width: 800px;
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

    /* Job Card */
    .job-card {
        border: 1px solid #bdc3c7;
        border-radius: 5px;
        padding: 20px;
        margin-bottom: 20px;
        background-color: #f8f9fa;
    }

    .job-card h3 {
        color: #34495e;
        margin-top: 0;
        font-size: 22px;
    }

    .job-card .role {
        font-size: 18px;
        color: #2ecc71;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .job-card .company {
        font-weight: 600;
        color: #3498db;
        margin: 10px 0;
    }

    .job-card .description {
        color: #2c3e50;
        margin: 10px 0;
        line-height: 1.8;
        background-color: #fff;
        padding: 15px;
        border-left: 4px solid #3498db;
        border-radius: 3px;
    }

    .job-card .cgpa {
        color: #7f8c8d;
        margin: 10px 0;
    }

    .job-card .deadline {
        color: #e74c3c;
        font-weight: 600;
        margin: 10px 0;
    }

    /* Button Styles */
    .apply-button {
        display: inline-block;
        padding: 10px 20px;
        background-color: #3498db;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .apply-button:hover {
        background-color: #2980b9;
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

    .no-jobs {
        text-align: center;
        color: #7f8c8d;
        font-size: 18px;
        padding: 20px;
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

        .job-card h3 {
            font-size: 18px;
        }

        .job-card .role {
            font-size: 16px;
        }

        .job-card .description {
            padding: 10px;
        }

        .apply-button {
            font-size: 14px;
            padding: 8px 16px;
        }
    }
    </style>
</head>
<body>
    <div class="container">
        <h2>Available Jobs</h2>
        
        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <?php if (empty($jobs)): ?>
            <p class="no-jobs">No jobs available that match your CGPA (<?= htmlspecialchars(number_format($user_cgpa, 2)) ?>).</p>
        <?php else: ?>
            <?php foreach ($jobs as $job): ?>
                <div class="job-card">
                    <h3><?= htmlspecialchars($job['title']) ?></h3>
                    <p class="role">Role: <?= htmlspecialchars($job['role']) ?></p>
                    <p class="company">Company: <?= htmlspecialchars($job['company']) ?></p>
                    <div class="description"><?= htmlspecialchars($job['description']) ?></div>
                    <p class="cgpa">Required CGPA: <?= htmlspecialchars(number_format($job['required_cgpa'], 2)) ?></p>
                    <p class="deadline">Application Deadline: <?= htmlspecialchars($job['application_deadline']) ?></p>
                    <a href="apply_job.php?job_id=<?= $job['id'] ?>" class="apply-button">Apply Now</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="back-link">
            <p><a href="../student/viewcompanies1.php">Back to Dashboard</a></p>
        </div>
    </div>
</body>
</html>