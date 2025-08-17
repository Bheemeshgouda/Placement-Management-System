<?php
require_once __DIR__ . '/../config/db_connect.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: student_login.php");
    exit();
}

$error_message = '';
$success_message = '';
$user_data = [];

// Fetch user data
try {
    $stmt = $conn->prepare("SELECT name, email, roll_number, department, cgpa, phone, resume_path FROM students WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $target_dir = __DIR__ . "/../uploads/";
        $name = $_POST['name'];
        $email = $_POST['email'];
        $department = $_POST['department'];
        $cgpa = $_POST['cgpa'];
        $phone = $_POST['phone'];
        $resume_path = $user_data['resume_path'];

        // Handle password update if provided
        $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

        // Handle resume upload if provided
        if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] == UPLOAD_ERR_OK) {
            // Validate PDF file
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $fileInfo->file($_FILES["resume"]["tmp_name"]);
            
            if ($mime != 'application/pdf') {
                throw new Exception("Only PDF files are allowed");
            }

            if ($_FILES["resume"]["size"] > 2097152) {
                throw new Exception("File size exceeds 2MB limit");
            }

            // Create directory if not exists
            if (!is_dir($target_dir)) {
                if (!mkdir($target_dir, 0755, true)) {
                    throw new Exception("Failed to create upload directory");
                }
            }

            // Generate unique filename
            $new_filename = uniqid() . '.pdf';
            $target_path = $target_dir . $new_filename;

            // Move uploaded file
            if (!move_uploaded_file($_FILES["resume"]["tmp_name"], $target_path)) {
                throw new Exception("Error uploading file");
            }

            // Delete old resume if exists
            if (file_exists(__DIR__ . "/../" . $user_data['resume_path'])) {
                unlink(__DIR__ . "/../" . $user_data['resume_path']);
            }

            $resume_path = "Uploads/" . $new_filename;
        }

        // Prepare update query
        $query = "UPDATE students SET name = ?, email = ?, department = ?, cgpa = ?, phone = ?, resume_path = ?";
        $params = [$name, $email, $department, $cgpa, $phone, $resume_path];
        $types = "ssssds";

        if ($password) {
            $query .= ", password = ?";
            $params[] = $password;
            $types .= "s";
        }

        $query .= " WHERE id = ?";
        $params[] = $_SESSION['user_id'];
        $types .= "i";

        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $success_message = "Profile updated successfully!";
            // Update session data
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            // Refresh user data
            $user_data['name'] = $name;
            $user_data['email'] = $email;
            $user_data['department'] = $department;
            $user_data['cgpa'] = $cgpa;
            $user_data['phone'] = $phone;
            $user_data['resume_path'] = $resume_path;
        } else {
            throw new Exception("Error updating profile: " . $conn->error);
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
    <title>View Profile</title>
    <style>
    /* Base Styles */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        margin: 0;
        padding: 20px;
        background-color: #f5f5f5;
    }

    .form-container {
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

    /* Form Groups */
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
    input[type="password"],
    input[type="number"],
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

    input:focus,
    select:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
    }

    /* File Upload */
    input[type="file"] {
        padding: 8px;
        background: #f8f9fa;
        border: 1px dashed #bdc3c7;
        width: 100%;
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

    /* Department Dropdown */
    select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 18px;
    }

    /* Read-only field */
    .readonly {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }

    /* Resume Link */
    .resume-link {
        margin-top: 10px;
        display: block;
        color: #3498db;
        text-decoration: none;
    }

    .resume-link:hover {
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-container {
            margin: 10px;
            padding: 20px;
        }

        h2 {
            font-size: 24px;
        }

        input, select {
            font-size: 14px;
        }
    }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>View/Edit Profile</h2>
        
        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="success"><?= htmlspecialchars($success_message) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <!-- Name -->
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user_data['name'] ?? '') ?>" required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user_data['email'] ?? '') ?>" required>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label>New Password (leave blank to keep current):</label>
                <input type="password" name="password">
            </div>

            <!-- Roll Number (Read-only) -->
            <div class="form-group">
                <label>Roll Number:</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($user_data['roll_number'] ?? '') ?>" readonly>
            </div>

            <!-- Department -->
            <div class="form-group">
                <label>Department:</label>
                <select name="department" required>
                    <option value="">Select Department</option>
                    <?php
                    $departments = ['CSE' => 'Computer Science', 
                                   'ECE' => 'Electronics',
                                   'ME' => 'Mechanical',
                                   'CE' => 'Civil'];
                    foreach ($departments as $key => $value) {
                        $selected = ($user_data['department'] ?? '') == $key ? 'selected' : '';
                        echo "<option value='$key' $selected>$value</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- CGPA -->
            <div class="form-group">
                <label>CGPA:</label>
                <input type="number" name="cgpa" step="0.01" min="0" max="10" 
                       value="<?= htmlspecialchars($user_data['cgpa'] ?? '') ?>" required>
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label>Phone:</label>
                <input type="tel" name="phone" pattern="[0-9]{10}" 
                       value="<?= htmlspecialchars($user_data['phone'] ?? '') ?>" required>
            </div>

            <!-- Resume -->
            <div class="form-group">
                <label>Upload New Resume (PDF only, max 2MB):</label>
                <input type="file" name="resume" accept=".pdf">
                <?php if ($user_data['resume_path']): ?>
                    <a href="<?= htmlspecialchars($user_data['resume_path']) ?>" class="resume-link" target="_blank">View Current Resume</a>
                <?php endif; ?>
            </div>

            <button type="submit">Update Profile</button>
        </form>
        <div class="register-link">
            <p><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </div>
</body>
</html>