<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Periti Technica Admin Dashboard - Manage your services, projects, and gallery">
    <title>Admin Dashboard | Periti Technica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-bg: #1c2333;
            --body-bg: #eff3f8;
            --card-bg: #ffffff;
            
            --text-dark: #1f2937;
            --text-grey: #9ca3af;
            --text-muted: #6b7280;
            
            --accent-blue-bg: #e0f2fe;
            --accent-blue-text: #0284c7;
            
            --accent-purple-bg: #f3e8ff;
            --accent-purple-text: #9333ea;
            
            --accent-red-bg: #fee2e2;
            --accent-red-text: #dc2626;
            
            --accent-green-bg: #d1fae5;
            --accent-green-text: #059669;
            
            --sidebar-width: 260px;
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
            transition: var(--transition);
        }

        /* Dark Mode */
        body.dark-mode {
            --body-bg: #0f172a;
            --card-bg: #1e293b;
            --text-dark: #f1f5f9;
            --text-muted: #94a3b8;
        }

        body.dark-mode #topbar {
            color: #f1f5f9;
        }

        body.dark-mode .stat-card {
            background: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.1);
        }

        body.dark-mode .activity-card,
        body.dark-mode .quick-stats-card {
            background: var(--card-bg);
        }

        /* Skip Link for Accessibility */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: #000;
            color: white;
            padding: 8px;
            text-decoration: none;
            z-index: 9999;
        }
        .skip-link:focus {
            top: 0;
        }

        /* === Sidebar === */
        #sidebar {
            position: fixed;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: #fff;
            transition: var(--transition);
            z-index: 1000;
            left: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.05);
        }
        
        #sidebar.collapsed { 
            transform: translateX(-100%);
        }
        
        .sidebar-brand {
            padding: 1.5rem 2rem;
            font-size: 1.2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            color: white;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .sidebar-brand i {
            color: white;
        }
        
        .sidebar-nav { 
            padding: 0; 
            flex-grow: 1; 
        }
        
        .nav-item {
            position: relative;
        }
        
        .nav-link {
            color: #94a3b8;
            padding: 1rem 2rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            font-weight: 500;
            font-size: 0.95rem;
            border-left: 3px solid transparent;
        }
        
        .nav-link:hover {
            color: #f1f5f9;
            background: rgba(255,255,255,0.05);
        }
        
        .nav-link:focus {
            outline: 2px solid #38bdf8;
            outline-offset: -2px;
        }
        
        .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.08);
            border-left: 3px solid #38bdf8;
        }
        
        .nav-link i { 
            width: 25px; 
            font-size: 1.1rem;
            margin-right: 10px;
        }
        
        .logout-container {
            padding: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .logout-btn {
            color: #ef4444;
            text-decoration: none;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: 0.2s;
        }
        .logout-btn:hover { color: #ff7878; }

        /* === Content Area === */
        #content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
            width: calc(100% - var(--sidebar-width));
            padding: 20px 40px;
        }
        
        #content.expanded { 
            margin-left: 0; 
            width: 100%; 
        }
        
        /* === Topbar === */
        #topbar {
            background: transparent;
            padding: 1rem 0;
            margin-bottom: 2rem;
        }

        .welcome-text h4 {
            font-weight: 700;
            margin-bottom: 0.2rem;
            color: var(--text-dark);
        }
        .welcome-text p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1rem;
        }
        .breadcrumb-item a {
            color: var(--text-muted);
            text-decoration: none;
        }
        .breadcrumb-item.active {
            color: var(--text-dark);
        }

        /* Avatar */
        .user-profile {
            background: white;
            padding: 5px 15px 5px 5px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        
        body.dark-mode .user-profile {
            background: var(--card-bg);
        }
        
        .avatar-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
        }

        /* Notification Badge */
        .notification-btn {
            position: relative;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* === Clean Cards === */
        .stat-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: none;
            height: 100%;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .card-info {
            display: flex;
            flex-direction: column;
        }

        .card-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 10px;
        }

        .card-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
            line-height: 1.2;
        }

        .trend-badge {
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }
        .trend-up { color: #10b981; }
        .trend-down { color: #ef4444; }
        .trend-neutral { color: var(--text-muted); }

        /* Icon Boxes */
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .icon-blue { background-color: var(--accent-blue-bg); color: var(--accent-blue-text); }
        .icon-purple { background-color: var(--accent-purple-bg); color: var(--accent-purple-text); }
        .icon-red { background-color: var(--accent-red-bg); color: var(--accent-red-text); }
        .icon-green { background-color: var(--accent-green-bg); color: var(--accent-green-text); }

        /* Activity Card */
        .activity-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            margin-top: 2rem;
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .activity-header h5 {
            font-weight: 600;
            margin: 0;
            color: var(--text-dark);
        }

        .activity-item {
            display: flex;
            align-items: start;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* Quick Stats */
        .quick-stats-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            margin-top: 2rem;
        }

        .quick-stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .quick-stat-item:last-child {
            border-bottom: none;
        }

        .quick-stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .quick-stat-value {
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Progress Bar */
        .progress-custom {
            height: 8px;
            border-radius: 10px;
            background: rgba(0,0,0,0.05);
            margin-top: 0.5rem;
        }

        .progress-custom .progress-bar {
            border-radius: 10px;
        }

        /* Toast Notification */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        /* Loading Spinner */
        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 2rem auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.active { transform: translateX(0); }
            #content { margin-left: 0; width: 100%; padding: 20px; }
            .welcome-text h4 { font-size: 1.2rem; }
            .welcome-text p { font-size: 0.8rem; }
            .stat-card { margin-bottom: 1rem; }
        }
    </style>
</head>
<body>
    <!-- Skip Navigation Link -->
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Toast Container -->
    <div class="toast-container">
        <div id="notificationToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    Action completed successfully!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar" role="navigation" aria-label="Main navigation">
            <div class="sidebar-brand">
    <div class="d-flex align-items-center">
        
        <!-- YOUR LOGO -->
        <img src="../assets/images/logo.png" 
             alt="Logo" 
             style="height:40px; width:auto; margin-right:10px; border-radius:6px;">
        
        <span>Periti_Technica</span>
    </div>
</div>


            <ul class="sidebar-nav list-unstyled">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active" aria-current="page">
                        <i class="fas fa-th-large" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_services.php" class="nav-link">
                        <i class="fas fa-concierge-bell" aria-hidden="true"></i>
                        <span>Services</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_projects.php" class="nav-link">
                        <i class="fas fa-project-diagram" aria-hidden="true"></i>
                        <span>Projects</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_gallery.php" class="nav-link">
                        <i class="fas fa-images" aria-hidden="true"></i>
                        <span>Gallery</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="analytics.php" class="nav-link">
                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                        <span>Analytics</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="settings.php" class="nav-link">
                        <i class="fas fa-cog" aria-hidden="true"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
            
          
        </div>

        <!-- Main Content -->
        <div id="content">
            <nav id="topbar" class="navbar navbar-expand navbar-light">
                <div class="d-flex align-items-center w-100 justify-content-between">
                    
                    <div class="d-flex align-items-center">
                        <button id="sidebarToggle" class="btn btn-link text-dark me-3 d-md-none" aria-label="Toggle sidebar" aria-expanded="false" aria-controls="sidebar">
                            <i class="fa fa-bars fa-lg" aria-hidden="true"></i>
                        </button>
                        
                        <div class="welcome-text">
                            <h4>Welcome Back, Admin!</h4>
                            <p>Here's what's happening with your site today.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <button class="btn btn-link text-muted me-2 notification-btn position-relative" aria-label="Notifications">
                            <i class="far fa-bell" aria-hidden="true"></i>
                            <span class="notification-badge">3</span>
                        </button>
                        
                        <button id="darkModeToggle" class="btn btn-link text-muted me-2" aria-label="Toggle dark mode">
                            <i class="far fa-moon" aria-hidden="true"></i>
                        </button>
                        
                      <div class="dropdown user-profile">
    <a class="d-flex align-items-center text-decoration-none dropdown-toggle" 
       href="#" 
       id="dropdownUser" 
       data-bs-toggle="dropdown" 
       aria-expanded="false">

        <!-- USER AVATAR -->
        <img src="assets/images/user.jpg" 
             alt="User Avatar" 
             class="avatar-img rounded-circle">

        <!-- USER DETAILS -->
        <div class="ms-2 d-none d-lg-block text-dark" style="line-height: 1.2;">
            <span class="d-block fw-bold" style="font-size: 0.9rem;">Admin User</span>
            <span class="d-block text-muted" style="font-size: 0.75rem;">Administrator</span>
        </div>
    </a>

    <!-- DROPDOWN MENU -->
    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="dropdownUser">
        <li><a class="dropdown-item" href="profile.php">
            <i class="fas fa-user me-2"></i> Edit Profile
        </a></li>

        <li><a class="dropdown-item" href="settings.php">
            <i class="fas fa-cog me-2"></i> Settings
        </a></li>

        <li><hr class="dropdown-divider"></li>

        <li><a class="dropdown-item text-danger" href="logout.php">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a></li>
    </ul>
</div>
<style>
    .avatar-img {
    width: 40px;
    height: 40px;
    object-fit: cover;
}

</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

                    </div>
                </div>
            </nav>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.getElementById("darkModeToggle");
    const body = document.body;

    // Load saved mode
    if (localStorage.getItem("theme") === "dark") {
        body.classList.add("dark-mode");
    }

    toggleBtn.addEventListener("click", function () {
        body.classList.toggle("dark-mode");

        // Save preference
        if (body.classList.contains("dark-mode")) {
            localStorage.setItem("theme", "dark");
        } else {
            localStorage.setItem("theme", "light");
        }
    });
});
</script>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>

            <main id="main-content">
                <!-- Stats Cards Row -->
                <div class="row g-4">
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card" onclick="window.location.href='manage_services.php'" role="button" tabindex="0" aria-label="View services">
                            <div class="card-info">
                                <span class="card-label">Total Services</span>
                                <span class="card-number">24</span>
                                <span class="trend-badge trend-up">
                                    <i class="fas fa-arrow-up me-1" aria-hidden="true"></i> +12% this month
                                </span>
                            </div>
                            <div class="icon-box icon-blue">
                                <i class="fas fa-concierge-bell" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card" onclick="window.location.href='manage_projects.php'" role="button" tabindex="0" aria-label="View projects">
                            <div class="card-info">
                                <span class="card-label">Active Projects</span>
                                <span class="card-number">48</span>
                                <span class="trend-badge trend-up">
                                    <i class="fas fa-arrow-up me-1" aria-hidden="true"></i> +8 new projects
                                </span>
                            </div>
                            <div class="icon-box icon-purple">
                                <i class="fas fa-project-diagram" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card" onclick="window.location.href='manage_gallery.php'" role="button" tabindex="0" aria-label="View gallery">
                            <div class="card-info">
                                <span class="card-label">Gallery Images</span>
                                <span class="card-number">156</span>
                                <span class="trend-badge trend-neutral">
                                    <i class="fas fa-images me-1" aria-hidden="true"></i> 12 pending review
                                </span>
                            </div>
                            <div class="icon-box icon-red">
                                <i class="fas fa-image" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card" onclick="window.location.href='analytics.php'" role="button" tabindex="0" aria-label="View visitors">
                            <div class="card-info">
                                <span class="card-label">Total Visitors</span>
                                <span class="card-number">2.4K</span>
                                <span class="trend-badge trend-up">
                                    <i class="fas fa-arrow-up me-1" aria-hidden="true"></i> +18% vs last week
                                </span>
                            </div>
                            <div class="icon-box icon-green">
                                <i class="fas fa-users" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Recent Activity & Quick Stats Row -->
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="activity-card">
                            <div class="activity-header">
                                <h5>Recent Activity</h5>
                                <a href="#" class="btn btn-sm btn-link">View All</a>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon icon-blue">
                                    <i class="fas fa-plus" aria-hidden="true"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">New service added: "Web Development"</div>
                                    <div class="activity-time">2 hours ago</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon icon-purple">
                                    <i class="fas fa-edit" aria-hidden="true"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Project updated: "E-commerce Platform"</div>
                                    <div class="activity-time">5 hours ago</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon icon-green">
                                    <i class="fas fa-image" aria-hidden="true"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">15 new images uploaded to gallery</div>
                                    <div class="activity-time">1 day ago</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon icon-red">
                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Service deleted: "Legacy Support"</div>
                                    <div class="activity-time">2 days ago</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon icon-blue">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Project completed: "Mobile App Design"</div>
                                    <div class="activity-time">3 days ago</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="quick-stats-card">
                            <div class="activity-header">
                                <h5>Quick Stats</h5>
                            </div>
                            
                            <div class="quick-stat-item">
                                <span class="quick-stat-label">Completion Rate</span>
                                <span class="quick-stat-value">87%</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 87%" aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <div class="quick-stat-item mt-3">
                                <span class="quick-stat-label">Active Users</span>
                                <span class="quick-stat-value">342</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <div class="quick-stat-item mt-3">
                                <span class="quick-stat-label">Storage Used</span>
                                <span class="quick-stat-value">4.2 GB / 10 GB</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 42%" aria-valuenow="42" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <div class="quick-stat-item mt-3">
                                <span class="quick-stat-label">Pending Reviews</span>
                                <span class="quick-stat-value">12</span>
                            </div>

                            <div class="quick-stat-item">
                                <span class="quick-stat-label">Average Response Time</span>
                                <span class="quick-stat-value">2.4 hours</span>
                            </div>

                            <div class="text-center mt-4">
                                <button class="btn btn-primary w-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                                    <i class="fas fa-download me-2" aria-hidden="true"></i> Download Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/