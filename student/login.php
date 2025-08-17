<?php
require_once __DIR__ . '/../config/db_connect.php';

session_start();
$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Prepare and execute SQL statement to fetch user
        $stmt = $conn->prepare("SELECT student_id, name, email, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("Invalid email or password.");
        }

        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set correct session variables
            $_SESSION['student_id'] = $user['student_id']; // This is important to match dashboard.php
            $_SESSION['student_name'] = $user['name'];
            $_SESSION['student_email'] = $user['email'];

            $stmt->close();
            $conn->close();

            // Redirect immediately after setting session
            header("Location: ../student/dashboard.php");
            exit();
        } else {
            throw new Exception("Invalid email or password.");
        }
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <?php include_once __DIR__ . '/../student/includes/header.php'; ?>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
    body {
        background-color: #f5f5f5;
        padding: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-container {
    background-color: #ffffff;
    padding: 40px 30px;
    border-radius: 10px;
    box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    margin-top: -500px;
    margin-left: 150px;
}

/* Heading */
.form-container h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 25px;
    font-weight: bold;
}

/* Form Groups */
.form-group {
    margin-bottom: 20px;
}

/* Label */
.form-group label {
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
    color: #34495e;
}

/* Inputs */
.form-control {
    width: 100%;
    padding: 12px 15px;
    font-size: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    transition: 0.3s;
}

/* Input Focus */
.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 6px rgba(52, 152, 219, 0.5);
    outline: none;
}

/* Submit Button */
button[type="submit"] {
    width: 100%;
    background-color: #3498db;
    color: #ffffff;
    padding: 12px;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.3s ease;
}

/* Button Hover */
button[type="submit"]:hover {
    background-color: #2980b9;
}

/* Error Message */
.alert {
    margin-bottom: 15px;
    padding: 10px;
    font-size: 14px;
}

/* Register Link */
.register-link {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
}

.register-link a {
    color: #3498db;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.register-link a:hover {
    color: #2980b9;
}

.img {
    width: 100%;
    height: 500px;
}
    </style>
</head>
<body>
    <img class="img" src="../images/training.png" alt="img">
<div class="form-container">
    <h2>Student Login</h2>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="register-link">
        <p>Don't have an account? <a href="register.php">Register Here</a></p>
    </div>
</div>

<?php include_once __DIR__ . '/../student/includes/footer.php'; ?>
<script src="../assets/js/bootstrap.min.js"></script>
</body>
</html>
