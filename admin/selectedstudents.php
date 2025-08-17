<?php
include_once 'includes/header.php';
include_once __DIR__ . '/../config/db_connect.php'; // DB connection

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

    // Insert notification (updated to match your notification table structure)
    $message = "Your application status has been updated to: $new_status";
    $insert_notif = "INSERT INTO notifications (student_id, message, read_status, created_at) 
                     VALUES ('$student_id', '$message', 'Unread', NOW())";
    mysqli_query($conn, $insert_notif);

    echo "<script>alert('Status updated and notification sent!'); window.location.href='selectedstudents.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Selected Students</title>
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
