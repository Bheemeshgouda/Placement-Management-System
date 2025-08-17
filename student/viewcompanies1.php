<?php
session_start();  // Start the session
include_once __DIR__ . '/../config/db_connect.php';  // DB connection

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    die("Error: Student not logged in. Please login first.");
}

$student_id = $_SESSION['student_id'];  // Get student ID from session

// SQL: Get companies this specific student has applied to
$sql = "
    SELECT 
        c.company_name, 
        c.role, 
        c.package, 
        c.min_cgpa, 
        c.last_date, 
        a.application_status,
        a.applied_on
    FROM applications a
    INNER JOIN companies c ON a.company_id = c.company_id
    WHERE a.student_id = ?
    ORDER BY a.applied_on DESC;
";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Applied Companies</title>
    <?php include_once __DIR__ . '/../student/includes/header1.php'; ?>
    <style>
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

        h1 {
            font-size: 28px;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .table th, .table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 15px;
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
        }

        #viewcomp.active {
            font-weight: bold;
            color: #28a745;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Companies You've Applied To</h1>
    <p style="color: gray; text-align: center;">Logged in as Student ID: <?php echo htmlspecialchars($student_id); ?></p>

    <table class="table">
        <thead>
            <tr>
                <th>Company Name</th>
                <th>Role</th>
                <th>Package</th>
                <th>Min CGPA</th>
                <th>Last Date</th>
                <th>Applied On</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $student_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['company_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['role']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['package']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['min_cgpa']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['last_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['applied_on']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['application_status']) . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="7" style="text-align: center;">No applications found.</td></tr>';
                }

                $stmt->close();
            } else {
                echo '<tr><td colspan="7">SQL error: ' . $conn->error . '</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../student/includes/footer.php'; ?>

<script>
    $(document).ready(function () {
        $("#home").removeClass("active");
        $("#viewcomp").addClass("active");
    });
</script>

</body>
</html>
