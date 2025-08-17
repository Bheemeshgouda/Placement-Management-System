<?php
// Include database connection file
include_once __DIR__ . '/../config/db_connect.php'; // Ensure this file handles DB connection

if (isset($_POST['add'])) {
    // Collecting form data
    $cname = $_POST['cname'];
    $role = $_POST['role'];
    $package = $_POST['package'];
    $min_cgpa = $_POST['min_cgpa'];
    $last_date = $_POST['last_date'];
    $website = $_POST['website'];
    $ctype = $_POST['ctype'];
    $status = $_POST['status'];
    $telephone = $_POST['telephone'];
    $address = $_POST['address'];

    // Validating input
    if (empty($cname) || empty($role) || empty($package) || empty($min_cgpa) || empty($last_date) || empty($website) || empty($ctype) || empty($status) || empty($telephone) || empty($address)) {
        // Redirect to form with error message
        header("Location: add_company.php?error=" . urlencode("Please fill in all fields."));
        exit();
    }

    // Insert into database for the company
    $sql = "INSERT INTO companies (company_name, role, package, min_cgpa, last_date, website, ctype, status, telephone, address) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters to the SQL query
        $stmt->bind_param("ssdsdsssss", $cname, $role, $package, $min_cgpa, $last_date, $website, $ctype, $status, $telephone, $address);

        // Execute query and check if successful
        if ($stmt->execute()) {
            // Get the last inserted company id
            $company_id = $stmt->insert_id;

            // Fetch students with sufficient CGPA and their emails
            $sql = "SELECT student_id, name, email, cgpa FROM students WHERE cgpa >= ?";
            if ($stmt_students = $conn->prepare($sql)) {
                $stmt_students->bind_param("d", $min_cgpa); // Bind minimum CGPA
                $stmt_students->execute();
                $result_students = $stmt_students->get_result();

                while ($student = $result_students->fetch_assoc()) {
                    // Send portal notification
                    $notification_message = "New job opening at $cname for the role of $role. Apply now!";
                    $notification_sql = "INSERT INTO notifications (student_id, message, read_status, created_at) 
                                         VALUES (?, ?, 0, NOW())";

                    if ($notification_stmt = $conn->prepare($notification_sql)) {
                        $notification_stmt->bind_param("ss", $student['student_id'], $notification_message);
                        $notification_stmt->execute();
                    }

                    // Send email notification
                    $to = $student['email'];
                    $subject = "📢 New Job Opportunity at $cname";
                    $message = "Hello " . $student['name'] . ",\n\n"
                             . "Great news! A new job opening is available at $cname for the role of $role.\n"
                             . "📦 Package: ₹$package LPA\n"
                             . "📊 Minimum CGPA: $min_cgpa\n"
                             . "🗓️ Last Date to Apply: $last_date\n\n"
                             . "Visit the portal to apply now.\n\n"
                             . "Best regards,\nPlacement Cell";

                    $headers = "From: mrcool21022002@gmail.com"; // Use a valid sender email

                    // Send the email
                    mail($to, $subject, $message, $headers);
                }
                $stmt_students->close();
            }

            // Redirect to success page
            header("Location: viewcompany.php?success=" . urlencode("Company added successfully and notifications sent to eligible students!"));
            exit();
        } else {
            // Redirect to form with error message
            header("Location: add_companies.php?error=" . urlencode("Error adding company: " . $stmt->error));
            exit();
        }

        $stmt->close();
    } else {
        // Redirect to form with error message
        header("Location: add_companies.php?error=" . urlencode("Error preparing query: " . $conn->error));
        exit();
    }
}

// Close database connection
$conn->close();
?>
