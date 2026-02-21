<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobPortal - Find Your Dream Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
        }

        /* Header Styles */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .logo span {
            color: #3498db;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #3498db;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-login {
            color: #3498db;
            border: 2px solid #3498db;
            background: transparent;
        }

        .btn-login:hover {
            background: #3498db;
            color: white;
        }

        .btn-register {
            background: #3498db;
            color: white;
            border: 2px solid #3498db;
        }

        .btn-register:hover {
            background: #2980b9;
            border-color: #2980b9;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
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

        .btn-dashboard {
            background: #2ecc71;
            color: white;
            border: 2px solid #2ecc71;
        }

        .btn-dashboard:hover {
            background: #27ae60;
            border-color: #27ae60;
        }

        .btn-logout {
            background: #e74c3c;
            color: white;
            border: 2px solid #e74c3c;
        }

        .btn-logout:hover {
            background: #c0392b;
            border-color: #c0392b;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 8rem 5% 4rem;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        /* Search Bar */
        .search-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 0.5rem;
            display: flex;
            gap: 0.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .search-input {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
        }

        .search-input:focus {
            outline: none;
        }

        .search-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .search-btn:hover {
            background: #2980b9;
        }

        /* Featured Jobs Section */
        .featured-jobs {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 5%;
        }

        .section-title {
            text-align: center;
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 2rem;
        }

        .job-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .job-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .job-card:hover {
            transform: translateY(-5px);
        }

        .company-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .job-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .company-name {
            color: #7f8c8d;
            margin-bottom: 1rem;
        }

        .job-tags {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .tag {
            background: #e8f4fd;
            color: #3498db;
            padding: 0.3rem 0.8rem;
            border-radius: 5px;
            font-size: 0.9rem;
        }

        .salary {
            color: #27ae60;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .apply-btn {
            display: inline-block;
            background: transparent;
            color: #3498db;
            border: 2px solid #3498db;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .apply-btn:hover {
            background: #3498db;
            color: white;
        }

        /* Categories Section */
        .categories {
            background: white;
            padding: 4rem 5%;
        }

        .category-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .category-card {
            text-align: center;
            padding: 2rem;
            background: #f8fafc;
            border-radius: 10px;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: #2c3e50;
            display: block;
        }

        .category-card:hover {
            background: #3498db;
            color: white;
            transform: scale(1.05);
        }

        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .category-name {
            font-size: 1.2rem;
            font-weight: 500;
        }

        /* Footer */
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
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Job<span>Portal</span></a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="jobs.php">Jobs</a>
                <a href="companies.php">Companies</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
                <div class="auth-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <span class="user-name">
                            <i class="fas fa-user-circle"></i> 
                            <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>
                        </span>
                        <?php if($_SESSION['user_type'] == 'employer'): ?>
                            <a href="employer_dashboard.php" class="btn btn-dashboard">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        <?php else: ?>
                            <a href="job_seeker_dashboard.php" class="btn btn-dashboard">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-login">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="register.php" class="btn btn-register">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section with Search -->
        <section class="hero">
            <h1>Find Your Dream Job Today</h1>
            <p>Thousands of jobs available from top companies</p>
            <form action="jobs.php" method="GET" class="search-container">
                <input type="text" name="keyword" class="search-input" placeholder="Job title, keywords, or company">
                <input type="text" name="location" class="search-input" placeholder="Location">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i> Search Jobs
                </button>
            </form>
        </section>

        <!-- Featured Jobs -->
        <section class="featured-jobs">
            <h2 class="section-title">Featured Jobs</h2>
            <div class="job-grid">
                <?php
                // Fetch featured jobs from database
                $featured_query = "SELECT j.*, u.full_name as company_name 
                                 FROM jobs j 
                                 JOIN users u ON j.employer_id = u.id 
                                 WHERE j.status = 'active' AND j.expiry_date >= CURDATE() 
                                 ORDER BY j.posted_date DESC LIMIT 4";
                $featured_result = mysqli_query($conn, $featured_query);
                
                if($featured_result && mysqli_num_rows($featured_result) > 0):
                    while($job = mysqli_fetch_assoc($featured_result)):
                        $initial = strtoupper(substr($job['company_name'], 0, 1));
                ?>
                <div class="job-card">
                    <div class="company-logo"><?php echo $initial; ?></div>
                    <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                    <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
                    <div class="job-tags">
                        <span class="tag"><?php echo ucfirst(str_replace('_', ' ', $job['job_type'])); ?></span>
                        <span class="tag"><?php echo htmlspecialchars($job['location'] ?: 'Remote'); ?></span>
                        <?php if($job['category']): ?>
                        <span class="tag"><?php echo htmlspecialchars($job['category']); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if($job['salary_min'] && $job['salary_max']): ?>
                    <div class="salary">
                        $<?php echo number_format($job['salary_min']); ?> - $<?php echo number_format($job['salary_max']); ?>
                    </div>
                    <?php endif; ?>
                    <a href="job_details.php?id=<?php echo $job['id']; ?>" class="apply-btn">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <!-- Static fallback jobs if no jobs in database -->
                <div class="job-card">
                    <div class="company-logo">T</div>
                    <div class="job-title">Senior Frontend Developer</div>
                    <div class="company-name">TechCorp Inc.</div>
                    <div class="job-tags">
                        <span class="tag">Full-time</span>
                        <span class="tag">Remote</span>
                        <span class="tag">React</span>
                    </div>
                    <div class="salary">$120k - $150k</div>
                    <a href="job_details.php?id=1" class="apply-btn">View Details</a>
                </div>

                <div class="job-card">
                    <div class="company-logo">G</div>
                    <div class="job-title">UX Designer</div>
                    <div class="company-name">Creative Studio</div>
                    <div class="job-tags">
                        <span class="tag">Full-time</span>
                        <span class="tag">Hybrid</span>
                        <span class="tag">Figma</span>
                    </div>
                    <div class="salary">$90k - $110k</div>
                    <a href="job_details.php?id=2" class="apply-btn">View Details</a>
                </div>

                <div class="job-card">
                    <div class="company-logo">A</div>
                    <div class="job-title">Product Manager</div>
                    <div class="company-name">Innovation Labs</div>
                    <div class="job-tags">
                        <span class="tag">Full-time</span>
                        <span class="tag">On-site</span>
                        <span class="tag">Tech</span>
                    </div>
                    <div class="salary">$130k - $160k</div>
                    <a href="job_details.php?id=3" class="apply-btn">View Details</a>
                </div>

                <div class="job-card">
                    <div class="company-logo">D</div>
                    <div class="job-title">Data Scientist</div>
                    <div class="company-name">DataWorks</div>
                    <div class="job-tags">
                        <span class="tag">Full-time</span>
                        <span class="tag">Remote</span>
                        <span class="tag">Python</span>
                    </div>
                    <div class="salary">$140k - $170k</div>
                    <a href="job_details.php?id=4" class="apply-btn">View Details</a>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="categories">
            <h2 class="section-title">Browse by Category</h2>
            <div class="category-grid">
                <?php
                // Fetch categories from database
                $cat_query = "SELECT * FROM categories ORDER BY name LIMIT 6";
                $cat_result = mysqli_query($conn, $cat_query);
                
                if($cat_result && mysqli_num_rows($cat_result) > 0):
                    while($category = mysqli_fetch_assoc($cat_result)):
                ?>
                <a href="jobs.php?category=<?php echo urlencode($category['name']); ?>" class="category-card">
                    <div class="category-icon">
                        <i class="fas <?php echo $category['icon'] ?? 'fa-folder'; ?>"></i>
                    </div>
                    <div class="category-name"><?php echo htmlspecialchars($category['name']); ?></div>
                </a>
                <?php 
                    endwhile;
                else:
                ?>
                <a href="jobs.php?category=Technology" class="category-card">
                    <div class="category-icon">💻</div>
                    <div class="category-name">Technology</div>
                </a>
                <a href="jobs.php?category=Design" class="category-card">
                    <div class="category-icon">🎨</div>
                    <div class="category-name">Design</div>
                </a>
                <a href="jobs.php?category=Marketing" class="category-card">
                    <div class="category-icon">📊</div>
                    <div class="category-name">Marketing</div>
                </a>
                <a href="jobs.php?category=Finance" class="category-card">
                    <div class="category-icon">💰</div>
                    <div class="category-name">Finance</div>
                </a>
                <a href="jobs.php?category=Healthcare" class="category-card">
                    <div class="category-icon">🏥</div>
                    <div class="category-name">Healthcare</div>
                </a>
                <a href="jobs.php?category=Education" class="category-card">
                    <div class="category-icon">📚</div>
                    <div class="category-name">Education</div>
                </a>
                <?php endif; ?>
            </div>
        </section>
    </main>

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

    <?php if(isset($_SESSION['user_id'])): ?>
    <!-- Add this script to handle active user state -->
    <script>
        // You can add any JavaScript for logged-in users here
        console.log('User is logged in');
    </script>
    <?php endif; ?>
</body>
</html>