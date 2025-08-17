<style>
    /* FOOTER */
footer {
    background: linear-gradient(90deg, #2e7d32, #4caf50);
    color: #fff;
    padding-top: 40px;
    margin-top: 50px;
    overflow-x: hidden;
}

.footer-container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.footer-about,
.footer-links,
.footer-contact {
    flex: 1;
    min-width: 250px;
    margin-bottom: 20px;
}

.footer-about h3 {
    font-size: 24px;
    margin-bottom: 15px;
}

.footer-links h4,
.footer-contact h4 {
    font-size: 20px;
    margin-bottom: 15px;
}

.footer-links ul {
    list-style: none;
}

.footer-links ul li {
    margin-bottom: 10px;
}

.footer-links ul li a {
    color: #e8f5e9;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

.footer-links ul li a:hover {
    color: #dcedc8;
}

.footer-contact p {
    margin-bottom: 8px;
    font-size: 16px;
}

.footer-bottom {
    text-align: center;
    padding: 20px;
    background: #1b5e20;
    font-size: 15px;
}

.footer-bottom p {
    margin: 0;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        text-align: center;
    }
}

</style>
<footer>
    <div class="footer-container">
        <div class="footer-about">
            <h3>Placement System</h3>
            <p>Your trusted partner for campus placements and career growth.</p>
        </div>
        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="./dashboard.php">Home</a></li>
                <!-- <li><a href="admin/login.php">Admin</a></li> -->
                <li><a href="./login.php">Student</a></li>
                <li><a href="#">About Us</a></li>
            </ul>
        </div>
        <div class="footer-contact">
            <h4>Contact Us</h4>
            <p>Email: support@placementsystem.com</p>
            <p>Phone: +91 8660844868</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2025 Placement System. All rights reserved.</p>
    </div>
</footer>
