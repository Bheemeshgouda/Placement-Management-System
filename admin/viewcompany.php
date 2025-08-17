<?php
    include_once 'includes/header.php';
    include_once __DIR__ . '/../config/db_connect.php'; // Include your database connection

    // Query to fetch all companies
    $sql = "SELECT * FROM companies";  // Update with your table name
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View Companies</title>
    <link rel="stylesheet" type="text/css" href="css/viewcomp.css">
    <style>
    /* General page styling */
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f1f5f9; /* Light blue-gray background */
    margin: 0;
    padding: 0;
    color: #1e3a8a; /* Navy blue for text */
}

/* Content container */
.content {
    max-width: 1400px; /* Slightly wider for larger tables */
    margin: 30px auto;
    padding: 0 15px;
}

/* Heading styling */
h1 {
    font-size: 2.2rem;
    font-weight: 600;
    color: #1e3a8a;
    text-align: center;
    margin-bottom: 40px;
    position: relative;
}

h1::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background: #22d3ee; /* Cyan underline */
    margin: 12px auto;
    border-radius: 2px;
}

/* Table styling */
.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #ffffff;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
}

.table thead {
    background: linear-gradient(135deg, #1e3a8a, #38bdf8); /* Navy to sky blue */
    color: #ffffff;
}

.table th {
    padding: 16px;
    font-size: 1rem;
    font-weight: 700;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody tr {
    border-bottom: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.table tbody tr:nth-child(even) {
    background: #f8fafc; /* Light gray for alternating rows */
}

.table tbody tr:hover {
    background: #e0f2fe; /* Light cyan on hover */
    transform: translateY(-1px); /* Subtle lift effect */
}

.table td {
    padding: 14px 16px;
    font-size: 0.95rem;
    color: #1e3a8a;
    vertical-align: middle;
}

/* Action links styling */
.table td a {
    color: #22d3ee; /* Cyan for links */
    text-decoration: none;
    font-weight: 500;
    padding: 5px 10px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.table td a:hover {
    color: #ffffff;
    background: #1e3a8a; /* Navy blue on hover */
}

.table td a:not(:last-child)::after {
    content: ' |';
    color: #e5e7eb;
    margin: 0 8px;
}

/* Responsive design */
@media (max-width: 768px) {
    .content {
        margin: 20px auto;
        padding: 0 10px;
    }

    h1 {
        font-size: 1.8rem;
    }

    .table {
        display: block;
        overflow-x: auto;
        white-space: nowrap; /* Prevent text wrapping */
    }

    .table th, .table td {
        font-size: 0.9rem;
        padding: 12px;
    }
}

@media (max-width: 576px) {
    h1 {
        font-size: 1.6rem;
    }

    .table th, .table td {
        font-size: 0.85rem;
        padding: 10px;
    }

    .table td a {
        padding: 3px 6px;
    }
}
    </style>
</head>
<body>
    <div class="content">
        <h1 class="form-row justify-content-center">View Companies</h1> <br>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Company ID</th>
                    <th>Company Name</th>
                    <th>Role</th>
                    <th>Package</th>
                    <th>Min CGPA</th>
                    <th>Last Date</th>
                    <th>Website</th>
                    <th>Industry Type</th>
                    <th>Status</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // Loop through each company and display it in a table row
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>" . $row['company_id'] . "</td>
                                <td>" . $row['company_name'] . "</td>
                                <td>" . $row['role'] . "</td>
                                <td>" . $row['package'] . "</td>
                                <td>" . $row['min_cgpa'] . "</td>
                                <td>" . $row['last_date'] . "</td>
                                <td>" . $row['website'] . "</td>
                                <td>" . $row['ctype'] . "</td>
                                <td>" . $row['status'] . "</td>
                                <td>" . $row['telephone'] . "</td>
                                <td>" . $row['address'] . "</td>
                                <td>
                                    <a href='editcompany.php?id=" . $row['company_id'] . "'>Edit</a> | 
                                    <a href='deletecompany.php?id=" . $row['company_id'] . "'>Delete</a>
                                </td>
                              </tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>
    <?php include_once 'includes/footer.php'; ?>
</body>
</html>
