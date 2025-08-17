<?php
// Start the session
session_start();

// Include database connection
include_once __DIR__ . '/../config/db_connect.php';

// Check if the form is submitted
if (isset($_POST['register'])) {

    // Get form data
    $admin_name = mysqli_real_escape_string($conn, $_POST['admin_name']);
    $department_name = mysqli_real_escape_string($conn, $_POST['department_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Handle profile picture upload
    $profile_picture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $profile_picture_name = $_FILES['profile_picture']['name'];
        $profile_picture_tmp = $_FILES['profile_picture']['tmp_name'];
        $profile_picture = 'uploads/' . $profile_picture_name;
        move_uploaded_file($profile_picture_tmp, $profile_picture);
    }

    // Check if the email already exists
    $email_check_query = "SELECT * FROM admins WHERE email = '$email'";
    $result = mysqli_query($conn, $email_check_query);
    if (mysqli_num_rows($result) > 0) {
        // Email already exists
        $_SESSION['error'] = 'Email is already taken!';
        header('Location: admin_register.php');
        exit();
    }

    // Insert data into the database
    $insert_query = "INSERT INTO admins (admin_name, department_name, email, password, profile_picture) 
                     VALUES ('$admin_name', '$department_name', '$email', '$hashed_password', '$profile_picture')";

    if (mysqli_query($conn, $insert_query)) {
        // Successfully inserted the data
        $_SESSION['success'] = 'Admin registered successfully!';
        header('Location: login.php');
    } else {
        // Error inserting the data
        $_SESSION['error'] = 'Error registering the admin!';
        header('Location: admin_register.php');
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <?php include_once __DIR__ . '/../admin/includes/header.php'; ?>
    <style>
        /* General Page Styling */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
}

.container {
    width: 50%;
    margin: 0 auto;
    padding: 20px;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    margin-top: 50px;
}

/* Heading Style */
h2 {
    font-size: 28px;
    color: #333;
    margin-bottom: 20px;
    text-align: center;
}

/* Form Styling */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Form Inputs */
.form-group {
    margin-bottom: 15px;
}

label {
    font-size: 16px;
    color: #333;
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="file"] {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus {
    border-color: #4181ED;
    outline: none;
}

/* Button Styling */
button {
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    color: white;
    background-color: #4181ED;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #355085;
}

button:focus {
    outline: none;
}

/* Error and Success Message Styling */
p {
    font-size: 16px;
    color: #d9534f;
    text-align: center;
}

p.success {
    color: #5bc0de;
    font-size: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        width: 90%;
    }
}

    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Registration</h2>

        <!-- Display error or success messages -->
        <?php
        if (isset($_SESSION['error'])) {
            echo "<p style='color: red;'>".$_SESSION['error']."</p>";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "<p style='color: green;'>".$_SESSION['success']."</p>";
            unset($_SESSION['success']);
        }
        ?>

        <form action="admin_register.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="admin_name">Admin Name:</label>
                <input type="text" id="admin_name" name="admin_name" required>
            </div>
            <div class="form-group">
                <label for="department_name">Department Name:</label>
                <input type="text" id="department_name" name="department_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="profile_picture">Profile Picture:</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            </div>
            <button type="submit" name="register">Register</button>
        </form>
    </div>
    <?php include_once __DIR__ . '/../admin/includes/footer.php'; ?>
</body>
</html>
