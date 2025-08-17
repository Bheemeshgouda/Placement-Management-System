<?php
require_once __DIR__ . '/../config/db_connect.php';
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../student/login.php");
    exit();
}

$error_message = '';
$notifications = [];

// Mark notification as read
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mark_read'])) {
    try {
        $stmt = $conn->prepare("UPDATE notifications SET read_status = 1 WHERE student_id = ? AND notification_id = ?");
        $stmt->bind_param("si", $_SESSION['student_id'], $_POST['notification_id']);
        $stmt->execute();
        $stmt->close();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

// Fetch notifications for the logged-in student
try {
    $stmt = $conn->prepare("
        SELECT n.notification_id, n.message, n.read_status, n.created_at,
               n.application_id, a.student_id, a.company_id, a.application_status, a.applied_on,
               c.company_name, c.role, c.package, c.min_cgpa, c.website, c.telephone, c.address,
               s.name AS student_name
        FROM notifications n
        LEFT JOIN applications a ON n.application_id = a.application_id
        LEFT JOIN companies c ON a.company_id = c.company_id
        LEFT JOIN students s ON a.student_id = s.student_id
        WHERE a.student_id = ? AND a.application_status IN ('Selected', 'Rejected')
        ORDER BY n.created_at DESC
    ");
    $stmt->bind_param("s", $_SESSION['student_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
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
    <title>Notifications</title>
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

    /* Notification Card */
    .notification-card {
        border: 1px solid #bdc3c7;
        border-radius: 5px;
        padding: 20px;
        margin-bottom: 20px;
        background-color: #f8f9fa;
        position: relative;
    }

    .notification-card.unread {
        background-color: #e8f6ef;
        border-left: 4px solid #2ecc71;
    }

    .notification-card h3 {
        color: #34495e;
        margin-top: 0;
        font-size: 20px;
    }

    .notification-card .company {
        font-weight: 600;
        color: #3498db;
        margin: 5px 0;
    }

    .notification-card .role {
        font-size: 16px;
        color: #2ecc71;
        font-weight: 600;
        margin: 5px 0;
    }

    .notification-card .message {
        color: #2c3e50;
        margin: 10px 0;
        background-color: #fff;
        padding: 10px;
        border-left: 4px solid #3498db;
        border-radius: 3px;
    }

    .notification-card .status {
        font-weight: 600;
        margin: 5px 0;
    }

    .notification-card .status.selected {
        color: #2ecc71;
    }

    .notification-card .status.rejected {
        color: #e74c3c;
    }

    .notification-card .date {
        color: #7f8c8d;
        font-size: 14px;
        margin: 5px 0;
    }

    /* Mark Read Button */
    .mark-read-button {
        display: inline-block;
        padding: 8px 15px;
        background-color: #3498db;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .mark-read-button:hover {
        background-color: #2980b9;
    }

    .mark-read-button:disabled {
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

    .no-notifications {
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

        .notification-card h3 {
            font-size: 18px;
        }

        .notification-card .role {
            font-size: 14px;
        }

        .mark-read-button {
            font-size: 12px;
            padding: 6px 12px;
        }
    }
    </style>
</head>
<body>
    <div class="container">
        <h2>Notifications</h2>
        
        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <?php if (empty($notifications)): ?>
            <p class="no-notifications">No new notifications for selected or rejected applications.</p>
        <?php else: ?>
            <?php foreach ($notifications as $notification): ?>
                <div class="notification-card <?= $notification['read_status'] ? '' : 'unread' ?>">
                    <h3>Notification</h3>
                    <p class="company">Company: <?= htmlspecialchars($notification['company_name']) ?></p>
                    <p class="role">Role: <?= htmlspecialchars($notification['role']) ?></p>
                    <p class="message"><?= htmlspecialchars($notification['message']) ?></p>
                    <p class="status <?= strtolower($notification['application_status']) ?>">
                        Status: <?= htmlspecialchars($notification['application_status']) ?>
                    </p>
                    <p class="date">Updated: <?= htmlspecialchars($notification['created_at']) ?></p>
                    <?php if (!$notification['read_status']): ?>
                        <form method="POST">
                            <input type="hidden" name="notification_id" value="<?= $notification['notification_id'] ?>">
                            <button type="submit" name="mark_read" class="mark-read-button">Mark as Read</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="back-link">
            <p><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </div>
</body>
</html>
