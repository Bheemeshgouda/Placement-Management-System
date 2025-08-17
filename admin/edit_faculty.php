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
$faculty = null;
$departments = [];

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
    // Fetch departments
    $stmt = $conn->prepare("SELECT id, name FROM departments WHERE name != 'ALL'");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
    $stmt->close();

    // Fetch faculty details
    $stmt = $conn->prepare("
        SELECT f.id, f.name, f.email, f.department_id, f.phone, f.designation, d.name AS department_name
        FROM faculty f
        JOIN departments d ON f.department_id = d.id
        WHERE f.id = ?");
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
        throw new Exception("You are not authorized to edit faculty from this department");
    }

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            throw new Exception("Invalid CSRF token");
        }

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $department_id = $_POST['department_id'];
        $phone = trim($_POST['phone']);
        $designation = trim($_POST['designation']);

        // Validate inputs
        if (empty($name) || empty($email) || empty($department_id)) {
            throw new Exception("Name, email, and department are required");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }
        if (!$is_super_admin && $department_id != $admin_department_id) {
            throw new Exception("You can only edit faculty in your department");
        }

        // Check for duplicate email (excluding current faculty)
        $stmt = $conn->prepare("SELECT id FROM faculty WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $faculty_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            throw new Exception("Email already exists");
        }
        $stmt->close();

        // Update faculty
        $stmt = $conn->prepare("UPDATE faculty SET name = ?, email = ?, department_id = ?, phone = ?, designation = ? WHERE id = ?");
        $stmt->bind_param("ssissi", $name, $email, $department_id, $phone, $designation, $faculty_id);
        if ($stmt->execute()) {
            $success_message = "Faculty updated successfully!";
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } else {
            throw new Exception("Error updating faculty: " . $conn->error);
        }
        $stmt->close();
    }
} catch (Exception $e) {
    $error_message = $e->getMessage();
    error_log("Edit faculty error: " . $error_message);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Faculty</title>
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
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 600;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 18px;
        }
        input:focus,
        select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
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
            input, select, button {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Faculty</h2>

        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="success"><?= htmlspecialchars($success_message) ?></div>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($faculty['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($faculty['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Department:</label>
                    <select name="department_id" required>
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $dept): ?>
                            <?php if ($is_super_admin || $dept['id'] == $admin_department_id): ?>
                                <option value="<?= $dept['id'] ?>" <?= $faculty['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dept['name']) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Phone:</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($faculty['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Designation:</label>
                    <input type="text" name="designation" value="<?= htmlspecialchars($faculty['designation'] ?? '') ?>">
                </div>
                <button type="submit">Update Faculty</button>
            </form>
        <?php endif; ?>

        <div class="back-link">
            <p><a href="manage_faculty.php">Back to Manage Faculty</a></p>
        </div>
    </div>
</body>
</html>