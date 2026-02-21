<?php
session_start();
require_once 'config.php';

// Get filter parameters
$job_type = isset($_GET['job_type']) ? $_GET['job_type'] : '';
$experience = isset($_GET['experience']) ? $_GET['experience'] : '';
$location = isset($_GET['location']) ? $_GET['location'] : '';
$min_salary = isset($_GET['min_salary']) ? (int)$_GET['min_salary'] : 0;
$max_salary = isset($_GET['max_salary']) ? (int)$_GET['max_salary'] : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'recent';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$query = "SELECT j.*, u.full_name as company_name, u.id as employer_id,
          (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as application_count
          FROM jobs j 
          JOIN users u ON j.employer_id = u.id 
          WHERE j.status = 'active' AND j.expiry_date >= CURDATE()";

// Apply filters
if(!empty($job_type)) {
    $query .= " AND j.job_type = '$job_type'";
}

if(!empty($experience)) {
    $query .= " AND j.experience_level = '$experience'";
}

if(!empty($location)) {
    $query .= " AND j.location LIKE '%$location%'";
}

if($min_salary > 0) {
    $query .= " AND j.salary_min >= $min_salary";
}

if($max_salary > 0) {
    $query .= " AND j.salary_max <= $max_salary";
}

if(!empty($search)) {
    $query .= " AND (j.title LIKE '%$search%' OR j.description LIKE '%$search%' OR j.category LIKE '%$search%')";
}

// Apply sorting
switch($sort) {
    case 'salary_high':
        $query .= " ORDER BY j.salary_max DESC";
        break;
    case 'salary_low':
        $query .= " ORDER BY j.salary_min ASC";
        break;
    case 'oldest':
        $query .= " ORDER BY j.posted_date ASC";
        break;
    default: // recent
        $query .= " ORDER BY j.posted_date DESC";
}

// Get total count for pagination
$count_query = $query;
$count_result = mysqli_query($conn, $count_query);
$total_jobs = mysqli_num_rows($count_result);
$total_pages = ceil($total_jobs / $limit);

// Add limit for current page
$query .= " LIMIT $offset, $limit";
$result = mysqli_query($conn, $query);

// Get filter counts for sidebar
$type_counts = [];
$type_result = mysqli_query($conn, "SELECT job_type, COUNT(*) as count FROM jobs WHERE status = 'active' GROUP BY job_type");
while($row = mysqli_fetch_assoc($type_result)) {
    $type_counts[$row['job_type']] = $row['count'];
}

$location_counts = [];
$loc_result = mysqli_query($conn, "SELECT location, COUNT(*) as count FROM jobs WHERE status = 'active' AND location IS NOT NULL GROUP BY location ORDER BY count DESC LIMIT 5");
while($row = mysqli_fetch_assoc($loc_result)) {
    $location_counts[$row['location']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs - JobPortal</title>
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

        .jobs-container {
            margin-top: 80px;
            padding: 40px 5%;
            display: flex;
            gap: 30px;
        }

        /* Filters Sidebar */
        .filters-sidebar {
            width: 280px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: fit-content;
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .filter-header h3 {
            color: #2c3e50;
        }

        .clear-filters {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        .filter-section {
            margin-bottom: 25px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 20px;
        }

        .filter-section h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .filter-option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            cursor: pointer;
        }

        .filter-option input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .filter-option label {
            color: #7f8c8d;
            cursor: pointer;
            flex: 1;
        }

        .filter-option span {
            color: #95a5a6;
            font-size: 13px;
        }

        .salary-range {
            padding: 10px 0;
        }

        .salary-inputs {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .salary-inputs input {
            width: 50%;
            padding: 8px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
        }

        /* Jobs Main Content */
        .jobs-main {
            flex: 1;
        }

        .jobs-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .jobs-header h1 {
            color: #2c3e50;
            font-size: 28px;
        }

        .jobs-header p {
            color: #7f8c8d;
        }

        .sort-select {
            padding: 8px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            background: white;
            cursor: pointer;
        }

        .jobs-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .job-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            gap: 20px;
            transition: transform 0.3s;
        }

        .job-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(52, 152, 219, 0.1);
        }

        .job-logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: white;
        }

        .job-details {
            flex: 1;
        }

        .job-title {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .job-title h3 {
            font-size: 20px;
            color: #2c3e50;
        }

        .job-type {
            padding: 4px 12px;
            background-color: #e8f0fe;
            color: #3498db;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .company-name {
            color: #7f8c8d;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .job-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #95a5a6;
            flex-wrap: wrap;
        }

        .job-meta i {
            margin-right: 5px;
        }

        .job-description {
            color: #34495e;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .job-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .salary {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }

        .salary span {
            font-size: 14px;
            font-weight: normal;
            color: #7f8c8d;
        }

        .apply-btn {
            padding: 10px 25px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .apply-btn:hover {
            background-color: #2980b9;
        }

        .tags {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .tag {
            padding: 4px 12px;
            background-color: #f0f0f0;
            color: #7f8c8d;
            border-radius: 20px;
            font-size: 12px;
        }

        .featured-badge {
            padding: 4px 12px;
            background-color: #f1c40f;
            color: #2c3e50;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: white;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2c3e50;
        }

        .page-btn:hover, .page-btn.active {
            background-color: #3498db;
            color: white;
        }

        .search-box {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
        }

        .search-box input:focus {
            outline: none;
            border-color: #3498db;
        }

        .search-box button {
            padding: 12px 25px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .no-jobs {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
            color: #7f8c8d;
        }

        .no-jobs i {
            font-size: 50px;
            margin-bottom: 15px;
            color: #ddd;
        }

        footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 5% 1rem;
            margin-top: 50px;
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
            .jobs-container {
                flex-direction: column;
            }
            
            .filters-sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <nav>
        <a href="index.php" class="logo">Job<span>Portal</span></a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="jobs.php" class="active">Jobs</a>
            <a href="companies.php">Companies</a>
            <a href="about.php">About</a>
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

    <div class="jobs-container">
        <!-- Filters Sidebar -->
        <div class="filters-sidebar">
            <div class="filter-header">
                <h3>Filters</h3>
                <a href="jobs.php" class="clear-filters">Clear all</a>
            </div>

            <form method="GET" action="jobs.php" id="filter-form">
                <div class="filter-section">
                    <h4>Job Type</h4>
                    <?php
                    $job_types = ['full_time' => 'Full-time', 'part_time' => 'Part-time', 'contract' => 'Contract', 'internship' => 'Internship'];
                    foreach($job_types as $value => $label):
                        $count = isset($type_counts[$value]) ? $type_counts[$value] : 0;
                    ?>
                    <div class="filter-option">
                        <input type="checkbox" name="job_type" value="<?php echo $value; ?>" id="<?php echo $value; ?>"
                               <?php echo $job_type == $value ? 'checked' : ''; ?>>
                        <label for="<?php echo $value; ?>"><?php echo $label; ?></label>
                        <span>(<?php echo $count; ?>)</span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="filter-section">
                    <h4>Location</h4>
                    <?php foreach($location_counts as $loc => $count): ?>
                    <div class="filter-option">
                        <input type="checkbox" name="location" value="<?php echo htmlspecialchars($loc); ?>" 
                               id="loc-<?php echo md5($loc); ?>"
                               <?php echo $location == $loc ? 'checked' : ''; ?>>
                        <label for="loc-<?php echo md5($loc); ?>"><?php echo htmlspecialchars($loc); ?></label>
                        <span>(<?php echo $count; ?>)</span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="filter-section">
                    <h4>Salary Range</h4>
                    <div class="salary-inputs">
                        <input type="number" name="min_salary" placeholder="Min" value="<?php echo $min_salary ?: ''; ?>">
                        <input type="number" name="max_salary" placeholder="Max" value="<?php echo $max_salary ?: ''; ?>">
                    </div>
                </div>

                <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                <input type="hidden" name="page" value="1">
                
                <button type="submit" class="apply-btn" style="width: 100%;">Apply Filters</button>
            </form>
        </div>

        <!-- Jobs List -->
        <div class="jobs-main">
            <form method="GET" action="jobs.php" class="search-box">
                <input type="text" name="search" placeholder="Search jobs by title, company, or keywords..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>

            <div class="jobs-header">
                <div>
                    <h1>Latest Jobs</h1>
                    <p>Showing <?php echo min($limit, $total_jobs); ?> of <?php echo $total_jobs; ?> jobs</p>
                </div>
               <select class="sort-select" onchange="window.location.href='jobs.php?sort='+this.value<?php echo $search ? '+\'&search=\'+encodeURIComponent(\''.addslashes($search).'\')' : ''; ?>">
    <option value="recent" <?php echo $sort == 'recent' ? 'selected' : ''; ?>>Most Recent</option>
    <option value="salary_high" <?php echo $sort == 'salary_high' ? 'selected' : ''; ?>>Highest Salary</option>
    <option value="salary_low" <?php echo $sort == 'salary_low' ? 'selected' : ''; ?>>Lowest Salary</option>
    <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
</select>
            </div


            <div class="jobs-list">
                <?php if($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($job = mysqli_fetch_assoc($result)): 
                        $initial = strtoupper(substr($job['title'], 0, 1));
                        $is_featured = ($job['id'] % 5 == 0); // Random featured jobs
                    ?>
                    <div class="job-card">
                        <div class="job-logo"><?php echo $initial; ?></div>
                        <div class="job-details">
                            <div class="job-title">
                                <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                                <?php if($is_featured): ?>
                                    <span class="featured-badge">Featured</span>
                                <?php else: ?>
                                    <span class="job-type"><?php echo ucfirst(str_replace('_', ' ', $job['job_type'])); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="company-name">
                                <i class="fas fa-building"></i> <?php echo htmlspecialchars($job['company_name']); ?> 
                                • <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location'] ?: 'Remote'); ?>
                            </div>
                            <div class="job-meta">
                                <span><i class="fas fa-clock"></i> <?php echo ucfirst(str_replace('_', ' ', $job['job_type'])); ?></span>
                                <span><i class="fas fa-calendar"></i> Posted <?php echo time_elapsed_string($job['posted_date']); ?></span>
                                <span><i class="fas fa-users"></i> <?php echo $job['application_count']; ?> applicants</span>
                            </div>
                            <div class="job-description">
                                <?php echo substr(htmlspecialchars($job['description']), 0, 200) . '...'; ?>
                            </div>
                            <?php if($job['category']): ?>
                            <div class="tags">
                                <span class="tag"><?php echo htmlspecialchars($job['category']); ?></span>
                                <?php if($job['experience_level']): ?>
                                <span class="tag"><?php echo htmlspecialchars($job['experience_level']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            <div class="job-footer">
                                <div class="salary">
                                    <?php if($job['salary_min'] && $job['salary_max']): ?>
                                        $<?php echo number_format($job['salary_min']); ?> - $<?php echo number_format($job['salary_max']); ?> <span>/ year</span>
                                    <?php else: ?>
                                        Salary Negotiable
                                    <?php endif; ?>
                                </div>
                                <a href="job_details.php?id=<?php echo $job['id']; ?>" class="apply-btn">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-jobs">
                        <i class="fas fa-briefcase"></i>
                        <h3>No jobs found</h3>
                        <p>Try adjusting your search or filters to find more jobs.</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($total_pages > 1): ?>
            <div class="pagination">
                <?php for($i = 1; $i <= min($total_pages, 5); $i++): ?>
                    <a href="?page=<?php echo $i; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?><?php echo $sort ? '&sort='.$sort : ''; ?>" 
                       class="page-btn <?php echo $page == $i ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                <?php if($total_pages > 5): ?>
                    <span>...</span>
                    <a href="?page=<?php echo $total_pages; ?>" class="page-btn"><?php echo $total_pages; ?></a>
                <?php endif; ?>
                <?php if($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>" class="page-btn">→</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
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