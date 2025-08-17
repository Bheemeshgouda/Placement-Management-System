<?php
session_start(); // Start the session before any output

// Ensure the student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php"); // redirect to login if not logged in
    exit();
}

include_once __DIR__ . '/../config/db_connect.php'; // Include DB connection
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
        /* (All your existing CSS goes here as-is) */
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
                            <th scope="col">Application ID</th>
                            <th scope="col">Company Name</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Get logged-in student ID from session
                        $student_id = $_SESSION['student_id'];

                        // Optional debug
                        // echo "<pre>Logged in Student ID: " . $student_id . "</pre>";

                        // Fetch applications only for this student
                        $sql = "
                            SELECT a.application_id, c.company_name, s.name, a.application_status 
                            FROM applications a
                            JOIN companies c ON a.company_id = c.company_id
                            JOIN students s ON a.student_id = s.student_id
                            WHERE a.student_id = ?;
                        ";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $student_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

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
