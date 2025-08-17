<?php
// Start the session to access student_id
session_start();

// Include the database connection
include_once __DIR__ . '/../config/db_connect.php'; // Adjust the path to where your database connection file is located

// Check if student_id is set in the session
if (!isset($_SESSION['student_id'])) {
    echo "<p class='lead text-center'>Student not logged in.</p>";
    exit;
}

// Fetch student_id from session
$student_id = $_SESSION['student_id'];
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
        /* Basic styling for the body */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

/* Container for content */
.container {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Styling the header */
h1.form-row {
    text-align: center;
    color: #333;
    font-size: 2rem;
    margin-bottom: 20px;
}

/* Styling the form */
form {
    margin-top: 20px;
}

/* Table styling */
.table {
    width: 100%;
    margin: 20px 0;
    border-collapse: collapse;
}

.table th,
.table td {
    padding: 12px;
    text-align: left;
}

.table th {
    background-color: #333;
    color: white;
    font-size: 1.1rem;
}

.table td {
    background-color:rgb(164, 85, 85);
}

.table tr:nth-child(even) td {
    background-color:rgb(162, 102, 102);
}

.table-hover tbody tr:hover {
    background-color: #ddd;
}

/* Table responsive styling */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Status column specific styling */
.table td:nth-child(6) {
    font-weight: bold;
    color: #28a745; /* Green for selected */
}

/* Message when no companies found */
.text-center {
    color: #999;
    font-size: 1rem;
    padding: 10px;
}

/* Footer styling */
footer {
    background-color: #333;
    color: white;
    text-align: center;
    padding: 10px;
    position: fixed;
    bottom: 0;
    width: 100%;
}

/* Active link in the navbar */
#select.active {
    color: #28a745;
    font-weight: bold;
}

/* Adjusting the footer's position */
footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    left: 0;
    padding: 10px 0;
}

    </style>
</head>
<body>

    <div class="container">
        <h1 class="form-row justify-content-center">View Applied Company</h1><br>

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
                        // SQL query to fetch applied companies for this student
                        $sql = "
                            SELECT c.company_name, c.role, c.package, c.min_cgpa, c.last_date, a.application_status
                            FROM applications a
                            JOIN companies c ON a.company_id = c.company_id
                            WHERE a.student_id = ? AND a.application_status = 'Selected';
                        ";

                        // Prepare the query
                        if ($stmt = $conn->prepare($sql)) {
                            $stmt->bind_param("s", $student_id);  // Bind the student_id parameter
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
                                echo '<tr><td colspan="6" class="text-center">You have not been selected for any company yet.</td></tr>';
                            }

                            $stmt->close();  // Close the prepared statement
                        } else {
                            echo "<p class='lead text-center'>Error in fetching data: " . $conn->error . "</p>";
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
            $("#select").addClass("active");
        });
    </script>
</body>
</html>
