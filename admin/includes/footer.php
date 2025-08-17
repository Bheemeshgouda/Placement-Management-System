<style>
.footer {
    background: linear-gradient(135deg, #1e3a8a, #38bdf8); /* Navy blue to sky blue */
    color: #ffffff;
    padding: 30px 0 15px;
    font-family: 'Segoe UI', sans-serif;
    position: relative;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.footer-content {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between; /* Evenly distribute sections */
    gap: 20px;
}

.footer-section {
    flex: 1;
    min-width: 250px; /* Prevent sections from being too narrow */
    margin-bottom: 20px;
    padding: 0 10px;
    display: flex;
    flex-direction: column;
    align-items: center; /* Center content for mobile */
    text-align: center;
}

.footer-title {
    color: #22d3ee; /* Cyan for titles */
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 15px;
    position: relative;
    padding-bottom: 8px;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%); /* Center underline */
    width: 30px;
    height: 2px;
    background: #22d3ee;
}

.footer-links {
    list-style: none;
    padding: 0;
    width: 100%; /* Ensure links take full width */
}

.footer-links li {
    margin-bottom: 8px;
    transition: transform 0.2s ease;
}

.footer-links li:hover {
    transform: translateX(5px);
}

.footer-links a {
    color: #f1f5f9;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: color 0.3s ease;
    justify-content: center; /* Center links for mobile */
}

.footer-links a:hover {
    color: #22d3ee;
}

.footer-contact p {
    margin: 6px 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    justify-content: center; /* Center contact info for mobile */
}

.footer-social {
    display: flex;
    gap: 12px;
    margin-top: 15px;
    justify-content: center; /* Center social icons */
}

.footer-social a {
    color: #f1f5f9;
    font-size: 1.3rem;
    transition: transform 0.3s ease;
}

.footer-social a:hover {
    color: #22d3ee;
    transform: translateY(-3px);
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    margin-top: 20px;
    padding-top: 15px;
    text-align: center;
}

.footer-bottom p {
    font-size: 0.85rem;
    margin: 0;
}

.footer-bottom .text-muted {
    color: #e5e7eb !important;
    margin-top: 6px;
}

.footer-bottom .fa-heart {
    color: #22d3ee;
}

/* Responsive Design */
@media (min-width: 768px) {
    .footer-content {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .footer-section {
        align-items: flex-start; /* Left-align for desktop */
        text-align: left;
    }
    .footer-links a, .footer-contact p {
        justify-content: flex-start; /* Left-align links and contact for desktop */
    }
    .footer-social {
        justify-content: flex-start; /* Left-align social icons for desktop */
    }
    .footer-title::after {
        left: 0; /* Underline aligned to left for desktop */
        transform: none;
    }
}

@media (max-width: 767px) {
    .footer-section {
        margin-bottom: 25px;
    }
    .footer-title {
        font-size: 1.2rem;
    }
}
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<footer class="footer">
    <div class="footer-container">
        <div class="footer-content">
            <!-- About Section -->
            <div class="footer-section">
                <h3 class="footer-title">Placement Portal</h3>
                <p>A dedicated platform connecting students with top companies, fostering career growth and professional development.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3 class="footer-title">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="./index.php"><i class="fas fa-arrow-right"></i>Dashboard</a></li>
                    <li><a href="./viewcompany.php"><i class="fas fa-arrow-right"></i>Companies</a></li>
                    <li><a href="./companiesapplied.php"><i class="fas fa-arrow-right"></i>Applications</a></li>
                    <li><a href="./index.php"><i class="fas fa-arrow-right"></i>Profile</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-section">
                <h3 class="footer-title">Contact Us</h3>
                <div class="footer-contact">
                    <p><i class="fas fa-map-marker-alt"></i>Belagavi, India</p>
                    <p><i class="fas fa-envelope"></i>support@placementportal.com</p>
                    <p><i class="fas fa-phone"></i>+91 8660844868</p>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bottom">
            <p>© 2025 Placement Portal. All rights reserved.</p>
            <p class="text-muted">Designed with <i class="fas fa-heart"></i> for students</p>
        </div>
    </div>
</footer>