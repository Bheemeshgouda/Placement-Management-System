<?php
// Preventing session_start() errors
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

//include_once __DIR__ . '/../config/db_connect.php'; // Corrected the path




$servername = "localhost";
$username = "root";
$password = "";
$dbname = "placement-project";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}




$notification_count = 0;
$student_id = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : null;

if ($student_id) {
  $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM notifications WHERE student_id = ? AND read_status = 0");
  $stmt->bind_param("s", $student_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $notification_count = $result->fetch_assoc()['count'];
}
?>

<!-- Include Bootstrap 5 and Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- Include Bootstrap 5 and Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  .navbar-custom {
    background: #ffffff;
    padding: 10px 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
    background: rgb(184, 181, 181);
    padding: 6px 15px;
    border-radius: 8px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    color: #333;
  }

  .user-dropdown:hover {
    background: #f8f9fa;
  }

  .dropdown-menu {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        <li class="nav-item"><a class="nav-link active" href="../student/dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="../student/viewapply.php">Apply</a></li>
        <li class="nav-item"><a class="nav-link" href="../student/companiesapplied.php">View Applications</a></li>
        <li class="nav-item"><a class="nav-link" href="../student/viewcompanies1.php">View Companies</a></li>
        <li class="nav-item"><a class="nav-link" href="../student/selected.php">Selected Companies</a></li>
        <li class="nav-item"><a class="nav-link" href="../student/help.php">Help</a></li>
      </ul>

      <!-- Notification Bell -->
      <div class="dropdown me-3">
        <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown"
          aria-expanded="false">
          <i href="../student/viewcompanies1.php" class="bi bi-bell-fill" style="font-size: 1.5rem; color: #333;"></i>
          <?php if ($notification_count > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?php echo $notification_count; ?>
            </span>
          <?php endif; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown"
          style="width: 300px; max-height: 300px; overflow-y: auto;">
          <?php
          if ($student_id) {
            $stmt = $conn->prepare("SELECT message, created_at FROM notifications WHERE student_id = ? ORDER BY created_at DESC LIMIT 5");
            $stmt->bind_param("s", $student_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
              while ($notif = $result->fetch_assoc()) {
                echo '<li class="dropdown-item small">' . htmlspecialchars($notif['message']) .
                  '<br><small class="text-muted">' . $notif['created_at'] . '</small></li>';
              }
            } else {
              echo '<li class="dropdown-item text-muted">No new notifications</li>';
            }
          }
          ?>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li><a class="dropdown-item text-center" href="all_notifications.php">View All</a></li>
        </ul>
      </div>

      <!-- Dynamic Username with Dropdown -->
      <div class="dropdown">
        <div class="user-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle"></i>
          <?php
          if (isset($_SESSION['student_name'])) {
            echo htmlspecialchars($_SESSION['student_name']);
          } else {
            echo 'User';
          }
          ?>
          <i class="bi bi-caret-down-fill"></i>
        </div>
        <ul class="dropdown-menu">
          <li>
            <a class="dropdown-item" href="../student/editprofile.php">
              <i class="bi bi-pencil-square me-2"></i> Edit Profile
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="../student/changepass.php">
              <i class="bi bi-key me-2"></i> Change Password
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="../index-main.php">
              <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
          </li>
        </ul>

      </div>

    </div>
  </div>
</nav>

<!-- Add Bootstrap JS (including Popper.js for dropdown functionality) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>