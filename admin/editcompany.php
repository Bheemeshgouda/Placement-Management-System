<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once 'includes/header.php';
include_once __DIR__ . '/../config/db_connect.php'; // Include your database connection

if (isset($_GET['id'])) {
    $company_id = $_GET['id'];
    $sql = "SELECT * FROM companies WHERE company_id = ?";
    
    // Prepare the statement
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind parameters and execute
        mysqli_stmt_bind_param($stmt, "i", $company_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $company = mysqli_fetch_assoc($result);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input and update company details
    $company_name = mysqli_real_escape_string($conn, $_POST['cname']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $package = mysqli_real_escape_string($conn, $_POST['package']);
    $min_cgpa = mysqli_real_escape_string($conn, $_POST['min_cgpa']);
    $last_date = mysqli_real_escape_string($conn, $_POST['last_date']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $ctype = mysqli_real_escape_string($conn, $_POST['ctype']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $telephone = mysqli_real_escape_string($conn, $_POST['telephone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Update query with prepared statement
    $update_sql = "UPDATE companies SET company_name=?, role=?, package=?, min_cgpa=?, last_date=?, website=?, ctype=?, status=?, telephone=?, address=? WHERE company_id=?";
    
    if ($stmt = mysqli_prepare($conn, $update_sql)) {
        // Bind parameters and execute
        mysqli_stmt_bind_param($stmt, "ssdsdsssssi", $company_name, $role, $package, $min_cgpa, $last_date, $website, $ctype, $status, $telephone, $address, $company_id);
        if (mysqli_stmt_execute($stmt)) {
            // Display success message via JavaScript alert
            echo "<script type='text/javascript'>alert('Updated Successfully');</script>";
            // Optionally, redirect after the alert
            echo "<script type='text/javascript'>window.location.href = 'viewcompany.php';</script>";
            exit(); // Ensure no further code is executed
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Company</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }
        form {
            background-color: #ffffff;
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="number"], input[type="date"], input[type="tel"], select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        button {
            width: 100%;
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Edit Company</h1>
    <form action="editcompany.php?id=<?php echo $company['company_id']; ?>" method="POST">
        <label>Company Name:</label>
        <input type="text" name="cname" value="<?php echo $company['company_name']; ?>" required><br>
        <label>Role:</label>
        <input type="text" name="role" value="<?php echo $company['role']; ?>" required><br>
        <label>Package:</label>
        <input type="number" name="package" value="<?php echo $company['package']; ?>" required><br>
        <label>Min CGPA:</label>
        <input type="number" name="min_cgpa" value="<?php echo $company['min_cgpa']; ?>" required><br>
        <label>Last Date:</label>
        <input type="date" name="last_date" value="<?php echo $company['last_date']; ?>" required><br>
        <label>Website:</label>
        <input type="text" name="website" value="<?php echo $company['website']; ?>" required><br>
        <label>Industry Type:</label>
        <select name="ctype" required>
            <option value="IT" <?php echo ($company['ctype'] == 'IT') ? 'selected' : ''; ?>>IT</option>
            <option value="BPO" <?php echo ($company['ctype'] == 'BPO') ? 'selected' : ''; ?>>BPO</option>
        </select><br>
        <label>Status:</label>
        <select name="status" required>
            <option value="Active" <?php echo ($company['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
            <option value="Inactive" <?php echo ($company['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
        </select><br>
        <label>Phone:</label>
        <input type="tel" name="telephone" value="<?php echo $company['telephone']; ?>" required><br>
        <label>Address:</label>
        <textarea name="address" required><?php echo $company['address']; ?></textarea><br>
        <button type="submit">Update Company</button>
    </form>
</body>
</html>
