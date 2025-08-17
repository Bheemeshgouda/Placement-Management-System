<?php
require_once __DIR__ . '/../config/db_connect.php';

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // File upload handling
        $target_dir = __DIR__ . "/../uploads/";

        // Create directory if not exists
        if (!is_dir($target_dir)) {
            if (!mkdir($target_dir, 0755, true)) {
                throw new Exception("Failed to create upload directory");
            }
        }

        // Validate PDF file
        if (!isset($_FILES["resume"]) || $_FILES["resume"]["error"] != UPLOAD_ERR_OK) {
            throw new Exception("Please upload a valid PDF file");
        }

        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $fileInfo->file($_FILES["resume"]["tmp_name"]);

        if ($mime != 'application/pdf') {
            throw new Exception("Only PDF files are allowed");
        }

        if ($_FILES["resume"]["size"] > 2097152) {
            throw new Exception("File size exceeds 2MB limit");
        }

        // Generate unique filename
        $new_filename = uniqid() . '.pdf';
        $target_path = $target_dir . $new_filename;

        // Move uploaded file
        if (!move_uploaded_file($_FILES["resume"]["tmp_name"], $target_path)) {
            throw new Exception("Error uploading file");
        }

        // Prepare and execute SQL statement
        $stmt = $conn->prepare("INSERT INTO students 
            (name, email, password, student_id, department, cgpa, phone, resume_path) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        // Retrieve form data
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $roll_number = $_POST['student_id'];
        $department = $_POST['department'];
        $cgpa = $_POST['cgpa'];
        $phone = $_POST['phone'];
        $resume_path = "uploads/" . $new_filename;

        $stmt->bind_param(
            "sssssdss",
            $name,
            $email,
            $password,
            $roll_number,
            $department,
            $cgpa,
            $phone,
            $resume_path
        );

        if ($stmt->execute()) {
            $success_message = "Registration successful!";
            // Redirect to the login page after successful registration
            header("Location: ../student/login.php");
            exit(); // Ensure no further code is executed after the redirect
        } else {
            throw new Exception("Error: " . $conn->error);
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
    <title>Student Registration</title>
    <?php include_once __DIR__ . '/../student/includes/header.php'; ?>
    <style>
        /* Base Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;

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
            background-image: url("images/homepage.png");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 18px;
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

            input,
            select {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h2>Student Registration</h2>

        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="success"><?= htmlspecialchars($success_message) ?></div>
        <?php else: ?>
            <form method="POST" enctype="multipart/form-data">
                <!-- Name -->
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>

                <!-- Roll Number -->
                <div class="form-group">
                    <label>Student_id:</label>
                    <input type="text" name="student_id" value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>"
                        required>
                </div>

                <!-- Department -->
                <div class="form-group">
                    <label>Department:</label>
                    <select name="department" required>
                        <option value="">Select Department</option>
                        <?php
                        $departments = [
                            'CSE' => 'Computer Science',
                            'ECE' => 'Electronics',
                            'ME' => 'Mechanical',
                            'CE' => 'Civil'
                        ];
                        foreach ($departments as $key => $value) {
                            $selected = ($_POST['department'] ?? '') == $key ? 'selected' : '';
                            echo "<option value='$key' $selected>$value</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- CGPA -->
                <div class="form-group">
                    <label>CGPA:</label>
                    <input type="number" name="cgpa" step="0.01" min="0" max="10"
                        value="<?= htmlspecialchars($_POST['cgpa'] ?? '') ?>" required>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label>Phone:</label>
                    <input type="tel" name="phone" pattern="[0-9]{10}"
                        value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                </div>

                <!-- Resume Upload -->
                <div class="form-group">
                    <label>Upload Resume (PDF only, max 2MB):</label>
                    <input type="file" name="resume" accept=".pdf" required>
                </div>

                <button type="submit">Register</button>
            </form>
        <?php endif; ?>
    </div>

    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>
</body>

</html>