<style>
    
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* HEADER */
header {
    width: 100%;
    background: linear-gradient(90deg, #4caf50, #2e7d32);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

.logo h2 {
    font-size: 26px;
    font-weight: 700;
    color: #fff;
}

.logo span {
    color: #c8e6c9;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 30px;
}

.nav-links li a {
    text-decoration: none;
    color: #e8f5e9;
    font-weight: 500;
    font-size: 18px;
    transition: color 0.3s;
}

.nav-links li a:hover {
    color: #dcedc8;
}

.login-button a {
    padding: 8px 20px;
    background-color: #ffffff;
    color: #2e7d32;
    text-decoration: none;
    border-radius: 20px;
    font-weight: 600;
    transition: background-color 0.3s, color 0.3s;
}

.login-button a:hover {
    background-color: #c8e6c9;
    color: #1b5e20;
}

.hamburger {
    display: none;
    font-size: 28px;
    color: #ffffff;
    cursor: pointer;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .nav-links,
    .login-button {
        display: none;
        width: 100%;
    }

    .hamburger {
        display: block;
    }

    .nav-links.active {
        display: flex;
        flex-direction: column;
        background: #2e7d32;
        width: 100%;
        margin-top: 10px;
        border-radius: 8px;
        padding: 10px 0;
    }

    .nav-links.active li {
        text-align: center;
        padding: 10px 0;
    }

    .login-button.active {
        display: block;
        margin-top: 10px;
        text-align: center;
        width: 100%;
    }
}

</style>
<header>
    <div class="container">
        <div class="logo">
            <h2>Placement<span>System</span></h2>
        </div>
        <nav>
            <ul class="nav-links" id="navLinks">
                <li><a href="#">Home</a></li>
                <li><a href="admin/login.php">Admin</a></li>
                <li><a href="student/login.php">Student</a></li>
                <li><a href="#">About Us</a></li>
            </ul>
        </nav>
        <div class="login-button" id="loginButton">
            <a href="#">Login</a>
        </div>
        <div class="hamburger" onclick="toggleMenu()">☰</div>
    </div>
</header>

<script>
function toggleMenu() {
    document.getElementById('navLinks').classList.toggle('active');
    document.getElementById('loginButton').classList.toggle('active');
}
</script>

