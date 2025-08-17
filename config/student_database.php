CREATE DATABASE college_placement;
USE college_placement;

-- Students Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    roll_number VARCHAR(50) UNIQUE NOT NULL,
    department VARCHAR(50) NOT NULL,
    cgpa DECIMAL(4,2) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    resume_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Companies Table
CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    location VARCHAR(255),
    contact_email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jobs Table
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    role VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    required_cgpa DECIMAL(4,2) NOT NULL,
    application_deadline DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

-- Job Applications Table
CREATE TABLE job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    job_id INT NOT NULL,
    resume_path VARCHAR(255) NOT NULL,
    application_date DATETIME NOT NULL,
    status ENUM('Pending', 'Selected', 'Rejected') DEFAULT 'Pending',
    status_updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    UNIQUE (student_id, job_id)
);

-- Notifications Table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    job_application_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (job_application_id) REFERENCES job_applications(id) ON DELETE CASCADE
);



admin_login

<?php
// Enable error reporting for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Check if admin is already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

// Include database connection
try {
    require_once __DIR__ . '/../config/db_connect.php';
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Error: Unable to connect to the database.");
}

$error_message = '';
$departments = ['CSE', 'ME', 'ECE', 'CE']; // Predefined departments

// Generate CSRF token (optional, remove if not needed)
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        // Validate CSRF token (optional)
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            throw new Exception("Invalid CSRF token");
        }

        // Safely retrieve POST data
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $department = isset($_POST['department']) ? $_POST['department'] : '';

        // Validate inputs
        if (empty($email) || empty($password) || empty($department)) {
            throw new Exception("All fields are required");
        }
        if (!in_array($department, $departments)) {
            throw new Exception("Invalid department selected");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Fetch admin details
        // $stmt = $conn->prepare("SELECT id, name, email, password, department FROM admins WHERE email = ? AND department = ?");
        // if (!$stmt) {
        //     throw new Exception("Prepare failed: " . $conn->error);
        // }
        // $stmt->bind_param("ss", $email, $department);
        // if (!$stmt->execute()) {
        //     throw new Exception("Execute failed: " . $stmt->error);
        // }
        // $result = $stmt->get_result();

        // if ($result->num_rows === 0) {
        //     throw new Exception("Invalid email, password, or department");
        // }

        // $admin = $result->fetch_assoc();

        // // Verify password
        // if (password_verify($password, $admin['password'])) {
        //     // Set session variables
        //     $_SESSION['admin_id'] = $admin['id'];
        //     $_SESSION['admin_name'] = $admin['name'];
        //     $_SESSION['admin_email'] = $admin['email'];
        //     $_SESSION['admin_department'] = $admin['department'];
            
        //     // Check for super-admin (optional)
        //     if ($admin['department'] === 'ALL') {
        //         $_SESSION['super_admin'] = true;
        //     }

        //     // Regenerate CSRF token
        //     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        //     header("Location: admin_dashboard.php");
        //     exit();
        // } else {
        //     throw new Exception("Invalid email, password, or department");
        // }



        // In the POST handling section, update the query
$stmt = $conn->prepare("SELECT id, name, email, password, department_id FROM admins WHERE email = ? AND department_id = (SELECT id FROM departments WHERE name = ?)");
$stmt->bind_param("ss", $email, $department);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    throw new Exception("Invalid email, password, or department");
}

$admin = $result->fetch_assoc();

// Verify password
if (password_verify($password, $admin['password'])) {
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_department_id'] = $admin['department_id'];
    if ($admin['department_id'] == (SELECT id FROM departments WHERE name = 'ALL')) {
        $_SESSION['super_admin'] = true;
    }
    header("Location: admin_dashboard.php");
    exit();
}

        $stmt->close();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        error_log("Login error: " . $error_message);
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .form-container {
            max-width: 500px;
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
        input[type="email"],
        input[type="password"],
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
            .form-container {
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
    <div class="form-container">
        <h2>Admin Login</h2>
        
        <?php if ($error_message): ?>
            <div class="error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Department:</label>
                <select name="department" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= htmlspecialchars($dept) ?>" <?= isset($_POST['department']) && $_POST['department'] === $dept ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit">Login</button>
        </form>

        <div class="back-link">
            <p><a href="admin_register.php">Register New Admin</a></p>
        </div>
    </div>
</body>
</html>







applyit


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
    //header("Location: view_jobs.php");
    exit();
}

$job_id = $_GET['job_id'];
$error_message = '';
$success_message = '';
$job_data = [];
$user_data = [];

// Fetch user data (CGPA and resume)
try {
    $stmt = $conn->prepare("SELECT cgpa, resume_path FROM students WHERE student_id = ?");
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
                           FROM companies 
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

            <div class="resume-info">
                <p>Your CGPA: <?= htmlspecialchars($user_data['cgpa']) ?></p>
                <p>Your Resume: <a href="<?= htmlspecialchars($user_data['resume_path']) ?>" target="_blank">View Resume</a></p>
            </div>
            
            <form method="POST" action="check_inc.php">
                <button type="submit" <?= ($user_data['cgpa'] < $job_data['required_cgpa'] || empty($user_data['resume_path'])) ? 'disabled' : '' ?>>Apply</button>
            </form>
            
            <div class="back-link">
                <a href="view_jobs.php">Back to Job Listings</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
 




check.inc     #2980b9

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for a Company</title>
    
    <!-- External Resources -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../css/index.css">
    
    <!-- Header -->
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>
    
    <style>
        /* Fixed banner image */
        #img1 {
            position:relative;
            top: 0;
            left: 0;
            width: 100%;
            height: 200px; /* Reduced height */
            z-index: 0;
            object-fit: cover;
        }

        /* Side graphic */
        #img2 {
            position: absolute;
            right: 0;
            top: 220px; /* Adjusted position below banner */
            width: 50%;
            max-width: 600px;
            z-index: 1;
            opacity: 0.8;
        }

        /* Main content area */
        .content {
            position: relative;
            z-index: 2;
            margin-top: 0px; /* Space below banner */
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .progress-container {
            width: 0;
            max-width: 0;
            margin: 25px 0;
        }
        .container {
            width: 540px;
            margin-left: 100px;
        }

        .btn-apply {
            width: 150px; 
            color: white; 
            font-weight: bold; 
            background: linear-gradient(to left, #F55197, #EE891A);
            border: none;
            padding: 12px 25px;
        }
    </style>
</head>
<body>
    <!-- Banner Image -->
    <img src="../images/apply.png" id="img1" alt="Application Banner">

    <!-- Side Graphic -->
    <img id="img2" src="../images/graph1.svg" alt="Statistics Graph">

    <div class="container">
        <div class="content">
            <h2 class="mb-4"><u>Apply For a Company</u></h2>
            
            <!-- Add the missing form -->
            <form method="POST" class="mb-5">
                <div class="form-group">
                    <label for="companyInput">Company Name</label>
                    <input type="text" class="form-control" id="companyInput" name="company" 
                           placeholder="Enter company name" required>
                </div>
                <button type="submit" class="btn-apply">Check Eligibility</button>
            </form>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['company'])) {
                // ... [keep the existing PHP code] ...
            ?>
                        <div class="eligibility-result mt-4">
                            <!-- ... [keep the existing result display] ... -->
                        </div>
            <?php
                }
            
            ?>
        </div>
    </div>

    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

    <script>
        $(document).ready(function() {
            // Update active menu item
            $("#home").removeClass("active");
            $("#apply").addClass("active");
            
            // Dynamic height adjustment
            function adjustLayout() {
                const headerHeight = $('header').outerHeight() || 0;
                $('#img1').height(headerHeight + 100);
                $('#img2').css('top', headerHeight + 120);
            }
            
            $(window).on('resize', adjustLayout);
            adjustLayout();
        });
    </script>
</body>
</html>



admin/studentsselected.php  #2980b9

<?php
include_once 'includes/header.php';
include_once __DIR__ . '/../config/db_connect.php'; // assuming this is your DB connection

// Handle status update form submission
if (isset($_POST['update_status'])) {
    $application_id = $_POST['application_id'];
    $new_status = $_POST['new_status'];

    // Update the application status
    $update_sql = "UPDATE applications SET application_status = '$new_status' WHERE application_id = '$application_id'";
    mysqli_query($conn, $update_sql);

    // Fetch the student_id to send notification
    $student_sql = "SELECT student_id FROM applications WHERE application_id = '$application_id'";
    $student_res = mysqli_query($conn, $student_sql);
    $student_row = mysqli_fetch_assoc($student_res);
    $student_id = $student_row['student_id'];

    // Insert notification
    $message = "Your application status has been updated to: $new_status";
    $insert_notif = "INSERT INTO notifications (student_id, message, status, timestamp) 
                     VALUES ('$student_id', '$message', 'Unread', NOW())";
    mysqli_query($conn, $insert_notif);

    echo "<script>alert('Status updated and notification sent!'); window.location.href='view_companies.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Applications</title>
</head>
<body>
<div class="container">
    <h1 class="form-row justify-content-center" style="margin-left: 100px;">View Company Applications</h1><br>
    <div class="table-responsive">
    <table class="table table-hover table-borderless table-dark">
      <thead>
        <tr>
          <th>Application ID</th>
          <th>Company Name</th>
          <th>Student Name</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
            // Fetch applications with student and company details
            $sql = "SELECT applications.application_id, students.name AS student_name, companies.company_name, applications.application_status 
                    FROM applications 
                    JOIN students ON applications.student_id = students.student_id 
                    JOIN companies ON applications.company_id = companies.company_id";

            $res = mysqli_query($conn, $sql);
            if(mysqli_num_rows($res) > 0) {
              while ($row = mysqli_fetch_assoc($res)) {
                  echo '<tr>';
                  echo '<td>'.$row['application_id'].'</td>';
                  echo '<td>'.$row['company_name'].'</td>';
                  echo '<td>'.$row['student_name'].'</td>';
                  echo '<td>'.$row['application_status'].'</td>';
                  echo '<td>
                        <form method="POST" action="">
                          <input type="hidden" name="application_id" value="'.$row['application_id'].'">
                          <select name="new_status" required>
                              <option value="">--Select--</option>
                              <option value="Selected">Selected</option>
                              <option value="Rejected">Rejected</option>
                          </select>
                          <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                        </form>
                        </td>';
                  echo '</tr>';
              }
            } else {
                echo "<tr><td colspan='5'>No applications found.</td></tr>";
            }
        ?>
      </tbody>
    </table>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
</body>
</html>

header1.php   #
<!-- Include Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.navbar-custom {
    background: #ffffff; /* Pure White */
    padding: 10px 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Small shadow for depth */
}

.navbar-nav .nav-link {
    color: #555;
    font-weight: 500;
    margin-right: 20px;
    transition: color 0.3s;
}

.navbar-nav .nav-link:hover {
    color: #000;
}

.user-dropdown {
    background:rgb(184, 181, 181);
    padding: 6px 15px;
    border-radius: 8px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    cursor: pointer;
    color: #333;
}

.user-dropdown:hover {
    background: #f8f9fa;
}

.dropdown-menu {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.dropdown-menu a {
    color: #333;
    font-weight: 500;
    padding: 10px 15px;
    text-decoration: none;
}

.dropdown-menu a:hover {
    background-color: #f8f9fa;
}
</style>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid">
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="viewapply.php">Apply</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="companiesapplied.php">View Applications</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="viewcompanies1.php">View Companies</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="selected.php">Selected Companies</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="help.php">Help</a>
        </li>
      </ul>

      <!-- Dynamic Username with Dropdown -->
      <div class="dropdown">
        <div class="user-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle"></i> 
          <?php 
            if (isset($_SESSION['student_name'])) {
              echo htmlspecialchars($_SESSION['student_name']); // Display the student name
            } else {
              echo 'User'; // Default if the session variable is not set
            }
          ?> 
          <i class="bi bi-caret-down-fill"></i>
        </div>

        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>
          <li><a class="dropdown-item" href="logout.php">Logout</a></li>
        </ul>
      </div>

    </div>
  </div>
</nav>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">




companiesapplied student #

<?php
session_start(); // Start the session at the very top before any output
include_once __DIR__ . '/../config/db_connect.php'; // include your DB connection file
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
        }

        /* Header */
        h1 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-top: 30px;
            text-transform: uppercase;
        }

        /* Table Styling */
        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            margin-left: auto;
            /* Center the table horizontally */
            margin-right: auto;
            /* Center the table horizontally */
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: center;
        }

        .table th {
            background-color: #333;
            color: white;
            font-size: 1.1rem;
        }

        .table td {
            background-color: #fff;
            font-size: 1rem;
            color: #555;
        }

        .table-hover tbody tr:hover {
            background-color: #f2f2f2;
        }

        .table-borderless td,
        .table-borderless th {
            border: none;
        }

        .table-dark th {
            background-color: #212121;
        }

        .table-dark td {
            background-color: #424242;
            color: white;
        }

        /* Responsive Table */
        .table-responsive {
            overflow-x: auto;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            .table th,
            .table td {
                padding: 8px;
                font-size: 0.9rem;
            }
        }

        /* Form and Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        form .form-row {
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            position: relative;
            width: 100%;
            bottom: 0;
        }

        footer a {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Active Link Color */
        #home.active {
            color: #f7a700;
        }

        #view.active {
            color: #f7a700;
        }

        /* Styling for "No applied companies" message */
        .text-center {
            text-align: center;
            font-size: 1.2rem;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1 class="form-row justify-content-center">View Applied Companies</h1> <br>
        <form>
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-dark">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Company Name</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Get student ID from the session
                        $student_id = $_SESSION['student_id'];

                        // SQL Query to fetch applied companies based on student_id
                        $sql = "
                    SELECT a.application_id, c.company_name, s.name, a.application_status 
                    FROM applications a
                    JOIN companies c ON a.company_id = c.company_id
                    JOIN students s ON a.student_id = s.student_id
                    WHERE a.student_id = ?;
                ";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $student_id); // Bind the student_id to the query
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Check if any applied companies are found
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . $row['application_id'] . '</td>';
                                echo '<td>' . htmlspecialchars($row['company_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['application_status']) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="4" class="text-center">No applied companies found.</td></tr>';
                        }
                        $stmt->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>

    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

    <script>
        $(document).ready(function () {
            $("#home").removeClass("active");
            $("#view").addClass("active");
        });
    </script>
</body>

</html>


viewcompanies1 student  #

<?php
session_start();  // Start the session to get student_id
include_once __DIR__ . '/../config/db_connect.php';  // Include DB connection

// Ensure the session is started and student_id is available
if (!isset($_SESSION['student_id'])) {
    die("Student ID not found in session.");
}

$student_id = $_SESSION['student_id'];  // Fetch student ID from session

// Query to fetch company details based on student's applied companies
$sql = "
    SELECT c.company_name, c.role, c.package, c.min_cgpa, c.last_date, a.application_status 
    FROM applications a
    JOIN companies c ON a.company_id = c.company_id
    WHERE a.student_id = ?;
";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View Applied Companies</title>
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>
    <style>
        /* General page styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Header styling */
h1 {
    font-size: 28px;
    color: #333;
    text-align: center;
    margin-bottom: 20px;
}

/* Table styling */
.table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

.table th, .table td {
    padding: 15px;
    text-align: left;
    border: 1px solid #ddd;
    font-size: 16px;
}

.table th {
    background-color: #343a40;
    color: #fff;
}

.table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

.table tbody tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}

.table td {
    color: white;
}

/* Form and button styles */
form {
    margin-top: 20px;
}

button {
    background-color: #28a745;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #218838;
}

/* Footer styling */
footer {
    text-align: center;
    padding: 10px;
    background-color: #343a40;
    color: white;
    margin-top: 40px;
}

/* Styling for active menu */
#viewcomp.active {
    font-weight: bold;
    color: #28a745;
}

    </style>
</head>
<body>

    <div class="container">
        <h1 class="form-row justify-content-center" style="margin-left: 100px;">View Applied Companies</h1> <br>
        <form>
        <div class="table-responsive">
            <table class="table table-hover table-borderless table-dark">
                <thead>
                    <tr>
                        <th scope="col">Company Name</th>
                        <th scope="col">Role</th>
                        <th scope="col">Package</th>
                        <th scope="col">Min CGPA</th>
                        <th scope="col">Last Date</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Prepare the query
                    if ($stmt = $conn->prepare($sql)) {
                        $stmt->bind_param("i", $student_id);  // Bind the student_id parameter
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Check if any companies are found
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['company_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['role']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['package']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['min_cgpa']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['last_date']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['application_status']) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6" class="text-center">No companies applied yet.</td></tr>';
                        }

                        $stmt->close();  // Close the prepared statement
                    } else {
                        echo "Error in preparing the query: " . $conn->error;
                    }
                    ?>
                </tbody>
            </table>
        </div>
        </form>
    </div>

    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

    <script>
        $(document).ready(function() {
            $("#home").removeClass("active");
            $("#viewcomp").addClass("active");
        });
    </script>
</body>
</html>


student dashboard #
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('../config/db_connect.php');

// Check if the student is logged in
if (!isset($_SESSION['student_id'])) {
  header('Location: login.php');  // Redirect to login if not logged in
  exit();  // Stop further execution
}

// Fetch student details using prepared statement to prevent SQL injection
$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("s", $student_id);  // Assuming student_id is an integer
$stmt->execute();
$student_result = $stmt->get_result();

if ($student_result->num_rows > 0) {
    $student = $student_result->fetch_assoc();
} else {
    echo "Student not found!";
    exit();
}

// Close the statement after use
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
        }

        /* Container for the image and text */
        .container {
            width: 100%; /* Set width to 100% to take full width */
            height: 60vh; /* Set height to a percentage of the viewport */
            background-image: url('../images/feed.png'); /* Set background image */
            background-size: cover; /* Ensure the image covers the entire container */
            background-position: center; /* Center the background image */
            background-repeat: no-repeat; /* Prevent the image from repeating */
            position: relative; /* Required for absolute positioning of the text */
        }

        /* Left-aligned text overlapping the image */
        h2, .uu {
            position: absolute; /* Position the text absolutely */
            top: 30%; /* Adjust the position of the text vertically */
            left: 5%; /* Move the text to the left side */
            transform: translateX(0); /* Keep text aligned to the left */
            color: white; /* White text for contrast */
            font-size: 20px; /* Adjust text size */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); /* Add text shadow for better readability */
        }

        h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .uu {
            font-size: 16px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>

    <!-- Image between header and footer -->
    <div class="container">
        <!-- Text overlapping the image on the left side -->
        <h2>Welcome, <?php echo htmlspecialchars($student['name']); ?>!</h2>
    </div>

    <!-- Footer -->
    <?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

    <script src="../assets/js/bootstrap.min.js"></script>
</body>
</html>


admin header #

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background: #0d6efd;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            color: #ffffff !important;
        }
        .nav-link {
            color: #ffffff !important;
            font-size: 1rem;
            margin-right: 15px;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #d1ecf1 !important;
            text-decoration: underline;
        }
        .dropdown-menu {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        .dropdown-item {
            color: #212529;
            transition: background-color 0.3s ease;
        }
        .dropdown-item:hover {
            background-color: #f1f1f1;
        }
        .container {
            margin-top: 50px;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        h2 {
            font-weight: 700;
            color: #0d6efd;
        }
        p {
            font-size: 1.1rem;
            color: #555;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Admin Panel</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <!-- Company Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="companyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Company
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="addcompanies.php">Add Company</a></li>
                        <li><a class="dropdown-item" href="viewcompany.php">Manage Company</a></li>
                    </ul>
                </li>

                <!-- Students Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="studentsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Students
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="viewstudents.php">View Students</a></li>
                        <li><a class="dropdown-item" href="companiesapplied.php">Companies Applied</a></li>
                        <li><a class="dropdown-item" href="selectedstudents.php">Selected Students</a></li>
                    </ul>
                </li>

            </ul>

            <ul class="navbar-nav mb-2 mb-lg-0">
                <!-- Admin Profile Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminProfileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Admin  <?php //echo htmlspecialchars($admin_id); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="changepass.php">Change Password</a></li>
                        <li><a class="dropdown-item" href="help.php">Help</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../index-main.php">Logout</a></li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>

<!-- Page Content -->

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


