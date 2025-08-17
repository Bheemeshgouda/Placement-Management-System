<?php
require_once __DIR__ . '/../config/db_connect.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: student_login.php");
    exit();
}

$error_message = '';
$applications = [];

// Fetch user's job applications with job details
try {
    $stmt = $conn->prepare("
        SELECT ja.id, ja.job_id, ja.resume_path, ja.application_date, ja.status, 
               j.title, j.role, j.company, j.required_cgpa, j.application_deadline
        FROM job_applications ja
        JOIN jobs j ON ja.job_id = j.id
        WHERE ja.student_id = ?
        ORDER BY ja.application_date DESC
    ");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $applications[] = $row;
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
    <title>Application Status</title>
    <style>
    /* Base Styles */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
 >body {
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

    /* Application Card */
    .application-card {
        border: 1px solid #bdc3c7;
        border-radius: 5px;
        padding: 20px;
        margin-bottom: 20px;
        background-color: #f8f9fa;
    }

    .application-card h3 {
        color: #34495e;
        margin-top: 0;
    }

    .application-card .role {
        font-size: 18px;
        color: #2ecc71;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .application-card .company {
        font-weight: 600;
        color: #3498db;
        margin: 10px 0;
    }

    .application-card .cgpa {
        color: #7f8c8d;
        margin: 10px 0;
    }

    .application-card .deadline {
        color: #e74c3c;
        font-weight: 600;
        margin: 10px 0;
    }

    .application-card .status {
        font-weight: 600;
        margin: 10px 0;
    }

    .application-card .status.pending {
        color: #f1c40f;
    }

    .application-card .status.selected {
        color: #2ecc71;
    }

    .application-card .status.rejected {
        color: #e74c3c;
    }

    .application-card .resume-link {
        color: #3498db;
        text-decoration: none;
    }

    .application-card .resume-link:hover {
        text-decoration: underline;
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

    .no-applications {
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
    @media (max-width: 768px ) {
        .container {
            margin: 10px;
            padding: 20px;
        }

        h2 {
            font-size: 24px;
        }

        .application-card h3 {
            font-size: 18px;
        }

        .application-card .role {
            font-size: 16px;
        }
    }
    }
    </style>
</head>
<body>
    <div class="container">
        <h2>Application Status</h2>
        
        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <?php if (empty($applications)): ?>
            <p class="no-applications">You have not applied to any jobs yet.</p>
        <?php else: ?>
            <?php foreach ($applications as $application): ?>
                <div class="application-card">
                    <h3><?= htmlspecialchars($application['title']) ?></h3>
                    <p class="role">Role: <?= htmlspecialchars($application['role']) ?></p>
                    <p class="company">Company: <?= htmlspecialchars($application['company']) ?></p>
                    <p class="cgpa">Required CGPA: <?= htmlspecialchars(number_format($application['required_cgpa'], 2)) ?></p>
                    <p class="deadline">Application Deadline: <?= htmlspecialchars($application['application_deadline']) ?></p>
                    <p class="status <?= strtolower($application['status']) ?>">
                        Status: <?= htmlspecialchars($application['status']) ?>
                    </p>
                    <p>
                        Resume: 
                        <a href="<?= htmlspecialchars($application['resume_path']) ?>" class="resume-link" target="_blank">
                            View Resume
                        </a>
                    </p>
                    <p>Application Date: <?= htmlspecialchars($application['application_date']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="back-link">
            <p><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </div>
</body>
</html>