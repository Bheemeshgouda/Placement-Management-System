<?php
// Include the database connection file
include_once __DIR__ . '/../config/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View Students</title>
    <?php include_once 'includes/header.php'; ?>
</head>
<body>
    <div class="container" style="z-index: 2;">
        <h1 class="form-row justify-content-center">View Students</h1> <br>
        <form>
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-dark">
                    <thead>
                        <tr>
                            <th scope="col">Student Name</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Student ID</th>
                            <th scope="col">Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            // Ensure that the database connection is established
                            if (!$conn) {
                                die("Connection failed: " . mysqli_connect_error());
                            }

                            $sql = "SELECT * FROM students";
                            $res = mysqli_query($conn, $sql);
                            if ($res && mysqli_num_rows($res) > 0) {
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo '<tr>';
                                    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                    echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                                    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                    echo '<td>' . htmlspecialchars($row['student_id']) . '</td>';
                                    echo '<td>' . htmlspecialchars($row['department']) . '</td>';
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center">No student records found.</td></tr>';
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
    <?php include_once 'includes/footer.php'; ?>
</body>
</html>
