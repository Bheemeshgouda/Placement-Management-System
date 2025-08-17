<?php
require_once __DIR__ . '/../config/db_connect.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_department_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_department_id = $_SESSION['admin_department_id'];
$is_super_admin = isset($_SESSION['super_admin']) && $_SESSION['super_admin'];
$error_message = '';
$success_message = '';

// Check if faculty ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_faculty.php");
    exit();
}

$faculty_id = $_GET['id'];

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {
    // Fetch faculty details to verify department
    $stmt = $conn->prepare("SELECT department_id FROM faculty WHERE id = ?");
    $stmt->bind_param("i", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Faculty not found");
    }
    
    $faculty = $result->fetch_assoc();
    $stmt->close();

    // Restrict access for non-super-admins
    if (!$is_super_admin && $faculty['department_id'] != $admin_department_id) {
        throw new Exception("You are not authorized to delete faculty from this department");
    }

    // Handle deletion
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            throw new Exception("Invalid CSRF token");
        }

        $stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
        $stmt->bind_param("i", $faculty_id);
        if ($stmt->execute()) {
            $success_message = "Faculty deleted successfully!";
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } else {
            throw new Exception("Error deleting faculty: " . $conn->error);
        }
        $stmt->close();
    }
} catch (Exception $e) {
    $error_message = $e->getMessage();
    error_log("Delete faculty error: " . $error_message);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Faculty</title>
    <style>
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
        p {
            color: #34495e;
            text-align: center;
            margin-bottom: 20px;
        }
        button {
            width: 100%;
            padding: 15px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }
        button:hover {
            background-color: #c0392b;
        }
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
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
            h2 {
                font-size: 24px;
            }
            button {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Delete Faculty</h2>

        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="success"><?= htmlspecialchars($success_message) ?></div>
            <div class="back-link">
                <p><a href="manage_faculty.php">Back to Manage Faculty</a></p>
            </div>
        <?php else: ?>
            <p>Are you sure you want to delete this faculty member?</p>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <button type="submit">Confirm Delete</button>
            </form>
            <div class="back-link">
                <p><a href="manage_faculty.php">Cancel</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>