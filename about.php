<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - JobPortal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7fc;
        }

        nav {
            background-color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            text-decoration: none;
        }

        .logo span {
            color: #3498db;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #34495e;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: #3498db;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .login-btn, .register-btn, .dashboard-btn, .logout-btn {
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .login-btn {
            background-color: transparent;
            border: 2px solid #3498db;
            color: #3498db;
        }

        .login-btn:hover {
            background-color: #3498db;
            color: white;
        }

        .register-btn {
            background-color: #3498db;
            color: white;
            border: 2px solid #3498db;
        }

        .register-btn:hover {
            background-color: #2980b9;
        }

        .dashboard-btn {
            background-color: #27ae60;
            color: white;
            border: 2px solid #27ae60;
        }

        .dashboard-btn:hover {
            background-color: #229954;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: 2px solid #e74c3c;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .user-name {
            color: #3498db;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .user-name i {
            font-size: 1.2rem;
        }

        .about-container {
            margin-top: 80px;
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 5%;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 20px;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .mission-section {
            padding: 80px 5%;
            background: white;
        }

        .mission-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .mission-text {
            flex: 1;
        }

        .mission-text h2 {
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .mission-text p {
            color: #7f8c8d;
            line-height: 1.8;
            margin-bottom: 20px;
            font-size: 16px;
        }

        .mission-image {
            flex: 1;
        }

        .mission-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .stats-section {
            padding: 60px 5%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .stat-item p {
            font-size: 18px;
            opacity: 0.9;
        }

        .team-section {
            padding: 80px 5%;
            background: #f8f9fa;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 50px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .team-card:hover {
            transform: translateY(-5px);
        }

        .team-image {
            height: 300px;
            overflow: hidden;
        }

        .team-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .team-info {
            padding: 25px;
            text-align: center;
        }

        .team-info h3 {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .team-info .position {
            color: #3498db;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .team-info p {
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-link {
            width: 35px;
            height: 35px;
            background: #f0f0f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #7f8c8d;
            transition: all 0.3s;
        }

        .social-link:hover {
            background: #3498db;
            color: white;
        }

        .values-section {
            padding: 80px 5%;
            background: white;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .value-card {
            text-align: center;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .value-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .value-card h3 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .value-card p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 5% 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 3rem;
            padding-top: 1rem;
            border-top: 1px solid #34495e;
            color: #bdc3c7;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .mission-content {
                flex-direction: column;
            }
            
            .hero-section h1 {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <a href="index.php" class="logo">Job<span>Portal</span></a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="jobs.php">Jobs</a>
            <a href="companies.php">Companies</a>
            <a href="about.php" class="active">About</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="auth-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="user-name">
                    <i class="fas fa-user-circle"></i> 
                    <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>
                </span>
                <?php if($_SESSION['user_type'] == 'employer'): ?>
                    <a href="employer_dashboard.php" class="dashboard-btn">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="job_seeker_dashboard.php" class="dashboard-btn">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                <?php endif; ?>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="register.php" class="register-btn">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="about-container">
        <div class="hero-section">
            <h1>About JobPortal</h1>
            <p>We're on a mission to connect talented professionals with their dream careers at the world's best companies.</p>
        </div>

        <div class="mission-section">
            <div class="mission-content">
                <div class="mission-text">
                    <h2>Our Mission</h2>
                    <p>At JobPortal, we believe that everyone deserves to find a job they love. Founded in 2020, we've grown to become one of the leading job search platforms, helping millions of job seekers find meaningful employment and assisting companies in building amazing teams.</p>
                    <p>Our platform leverages cutting-edge technology to match candidates with positions that perfectly align with their skills, experience, and career aspirations. We're not just about filling positions – we're about building careers and shaping the future of work.</p>
                    <p>With offices in New York, San Francisco, and London, we serve job seekers and employers across the globe, making the hiring process more efficient, transparent, and successful for everyone involved.</p>
                </div>
                <div class="mission-image">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Team collaboration">
                </div>
            </div>
        </div>

        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>500K+</h3>
                    <p>Job Seekers</p>
                </div>
                <div class="stat-item">
                    <h3>10K+</h3>
                    <p>Companies</p>
                </div>
                <div class="stat-item">
                    <h3>50K+</h3>
                    <p>Jobs Posted</p>
                </div>
                <div class="stat-item">
                    <h3>150+</h3>
                    <p>Countries</p>
                </div>
            </div>
        </div>

        <div class="values-section">
            <h2 class="section-title">Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Integrity</h3>
                    <p>We operate with honesty and transparency in everything we do, building trust with our users and partners.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h3>Innovation</h3>
                    <p>We continuously push boundaries to create better solutions for job seekers and employers.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🌍</div>
                    <h3>Inclusivity</h3>
                    <p>We believe in equal opportunities for all and actively work to eliminate bias in hiring.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">❤️</div>
                    <h3>Empathy</h3>
                    <p>We understand the importance of finding the right job and treat every user's journey with care.</p>
                </div>
            </div>
        </div>

        <div class="team-section">
            <h2 class="section-title">Meet Our Leadership Team</h2>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="John Smith">
                    </div>
                    <div class="team-info">
                        <h3>John Smith</h3>
                        <div class="position">CEO & Co-Founder</div>
                        <p>Former tech executive with 15+ years of experience in HR technology.</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Sarah Johnson">
                    </div>
                    <div class="team-info">
                        <h3>Sarah Johnson</h3>
                        <div class="position">CTO</div>
                        <p>Technology leader passionate about using AI to improve hiring processes.</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Michael Chen">
                    </div>
                    <div class="team-info">
                        <h3>Michael Chen</h3>
                        <div class="position">Head of Product</div>
                        <p>Product strategist focused on creating exceptional user experiences.</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About JobPortal</h3>
                <p>Connecting talented professionals with amazing companies since 2024.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact</a>
                <a href="privacy.php">Privacy Policy</a>
                <a href="terms.php">Terms of Service</a>
            </div>
            <div class="footer-section">
                <h3>For Job Seekers</h3>
                <a href="jobs.php">Browse Jobs</a>
                <a href="job_alerts.php">Job Alerts</a>
                <a href="career_advice.php">Career Advice</a>
                <a href="resume_tips.php">Resume Tips</a>
            </div>
            <div class="footer-section">
                <h3>For Employers</h3>
                <a href="post_job.php">Post a Job</a>
                <a href="browse_candidates.php">Browse Candidates</a>
                <a href="pricing.php">Pricing</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 JobPortal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>