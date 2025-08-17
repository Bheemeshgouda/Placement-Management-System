<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>AMC | Welcome</title>
    <link rel="stylesheet" type="text/css" href="css/reg.css">
    <?php include_once 'student/includes/header.php'; ?>

    <style>
        /* Full background image */
        .hero-section {
            position: relative;
            width: 100%;
            height: 100vh; /* Full height of the viewport */
            background: url('images/homepage.png') no-repeat center center;
            background-size: cover; /* Ensures the image covers the entire section */
            background-position: top center; /* Ensures the top of the image is visible, cropping the bottom */
            display: flex;
            flex-direction: column;
            align-items: flex-start; /* Aligns content to the left */
            justify-content: center; /* Centers content vertically */
            text-align: left;
            color: white;
            padding: 20px;
            margin-top: 0; /* No margin to keep the section at the top */
        }

        .hero-section h1 {
            font-size: 60px;
            font-weight: bold;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
            margin-bottom: 40px;
            margin-left: 30px; /* Left margin to push the heading slightly to the right */
            max-width: 500px; /* Limit width to prevent text from overflowing */
        }

        /* Card Group Section */
        .card-section {
            padding: 40px 20px; /* Add padding around the cards */
            background-color: #f4f4f4; /* Light background to separate it from the hero section */
        }

        .card-group {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 20px; /* Space between hero section and cards */
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 280px;
            transition: transform 0.3s;
            text-align: center;
            backdrop-filter: blur(5px);
            margin-bottom: 30px; /* Margin between cards */
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            padding: 10px;
        }

        .card-body {
            padding: 20px;
        }

        .card-body a {
            text-decoration: none;
            color: #2e7d32;
            font-size: 24px;
            font-weight: bold;
        }

        .card-body a:hover {
            text-decoration: underline;
        }

        .card-text {
            margin-top: 10px;
            font-size: 14px;
            color: #555;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 40px;
            }
            .card {
                width: 90%;
            }
        }


    </style>
</head>

<body>

    <!-- Hero Section with Background Image -->
    <div class="hero-section">
        <h1>PLACEMENT<br>MANAGEMENT<br>SYSTEM</h1>
    </div>

    <!-- Card Section Below Image -->
    <div class="card-section">
        <div class="card-group">
            <!-- Admin Card -->
            <div class="card">
                <img src="images\adminicon.png" alt="Admin">
                <div class="card-body">
                    <a href="admin/login.php">Admin</a>
                    <p class="card-text">Placement Officer</p>
                </div>
            </div>

            <!-- Student Card -->
            <div class="card">
                <img src="images\contact.png" alt="Student">
                <div class="card-body">
                    <a href="student/login.php">User</a>
                    <p class="card-text">Student</p>
                </div>
            </div>
        </div>
    </div>

    <?php include_once 'student/includes/footer.php'; ?>

</body>
</html>
