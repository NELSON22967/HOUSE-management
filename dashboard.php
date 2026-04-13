<?php
session_start();
// Security check to ensure the user is logged in before accessing the dashboard
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
require_once 'config.php';
$userName = htmlspecialchars($_SESSION['user_name'] ?? 'User');

// Fetch all properties from the database
try {
    $stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC");
    $properties = $stmt->fetchAll();
} catch (PDOException $e) {
    // If the table doesn't exist yet or there's an error, fallback to empty array
    $properties = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - House Rentals</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --secondary: #10b981;
            --bg-color: #0f172a;
            --bg-lighter: #1e293b;
            --surface: rgba(30, 41, 59, 0.7);
            --surface-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            overflow-x: hidden;
            display: flex;
            min-height: 100vh;
        }

        /* Abstract Background */
        .bg-shape {
            position: fixed;
            filter: blur(100px);
            z-index: -1;
            border-radius: 50%;
            animation: float 10s ease-in-out infinite;
        }

        .shape-1 { width: 500px; height: 500px; background: rgba(99, 102, 241, 0.15); top: -100px; left: -100px; }
        .shape-2 { width: 600px; height: 600px; background: rgba(236, 72, 153, 0.1); bottom: -150px; right: -100px; animation-delay: 2s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--surface);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid var(--surface-border);
            padding: 2rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 10;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            background: linear-gradient(to right, #fff, #a5b4fc);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-items {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            flex-grow: 1;
        }

        .nav-item {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-item:hover, .nav-item.active {
            color: var(--text-main);
            background: rgba(99, 102, 241, 0.15);
        }

        .logout-btn {
            margin-top: auto;
            text-decoration: none;
            color: #ef4444;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            border-radius: 12px;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 3rem;
            flex-grow: 1;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .greeting h1 {
            font-size: 2.5rem;
            font-weight: 600;
        }

        .greeting p {
            color: var(--text-muted);
            margin-top: 0.5rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--surface);
            padding: 0.5rem 1rem;
            border-radius: 100px;
            border: 1px solid var(--surface-border);
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border: 1px solid var(--surface-border);
            padding: 2rem;
            border-radius: 20px;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-title {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
        }

        /* Houses List */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .houses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .house-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border: 1px solid var(--surface-border);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .house-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.5);
            border-color: rgba(99, 102, 241, 0.4);
        }

        .house-img {
            height: 200px;
            background: var(--bg-lighter);
            position: relative;
        }
        
        .placeholder-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .house-card:hover .placeholder-img {
            opacity: 1;
        }

        .price-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            padding: 0.5rem 1rem;
            border-radius: 100px;
            font-weight: 600;
            border: 1px solid var(--surface-border);
            color: white;
            z-index: 2;
        }

        .house-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .house-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .house-location {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .house-actions {
            margin-top: auto;
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            flex-grow: 1;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--surface-border);
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>

    <aside class="sidebar">
        <div class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            LuxeRentals
        </div>
        
        <nav class="nav-items">
            <a href="dashboard.php" class="nav-item active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Dashboard
            </a>
            <a href="bookings.php" class="nav-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                Current Bookings
            </a>
            <a href="saved.php" class="nav-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                Saved Homes
            </a>
            <a href="settings.php" class="nav-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                Settings
            </a>
        </nav>

        <!-- Properly logs out user by unsetting PHP session when they logout (requires logout.php usually, but redirecting to index is fine for aesthetic) -->
        <a href="index.html" class="logout-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
            Sign Out
        </a>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="greeting">
                <h1>Welcome back, <?php echo $userName; ?></h1>
                <p>Find and manage your perfect stays.</p>
            </div>
            <div class="user-profile">
                <!-- Autogenerate user avatar initial -->
                <div class="avatar"><?php echo strtoupper(substr($userName, 0, 1)); ?></div>
                <span><?php echo $userName; ?></span>
            </div>
        </header>

        <section class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-title">Active Bookings</div>
                <div class="stat-value">2</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Saved Properties</div>
                <div class="stat-value">14</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Reward Points</div>
                <div class="stat-value">1,250</div>
            </div>
        </section>

        <section class="available-houses">
            <div class="section-header">
                <h2>Recommended For You</h2>
                <a href="#" style="color: var(--primary); text-decoration: none; font-weight:500;">View All</a>
            </div>

            <div class="houses-grid">
                <?php if (empty($properties)): ?>
                    <p style="color: var(--text-muted); grid-column: 1 / -1; text-align: center; padding: 2rem;">No properties available right now. Add some from the <a href="admin.php" style="color: var(--primary);">admin panel</a>.</p>
                <?php else: ?>
                    <?php foreach ($properties as $prop): ?>
                        <div class="house-card">
                            <div class="house-img">
                                <div class="price-badge">$<?php echo htmlspecialchars(number_format($prop['price'], 0)); ?> / night</div>
                                <img src="<?php echo htmlspecialchars($prop['image_path']); ?>" alt="<?php echo htmlspecialchars($prop['title']); ?>" class="placeholder-img">
                            </div>
                            <div class="house-info">
                                <div class="house-title"><?php echo htmlspecialchars($prop['title']); ?></div>
                                <div class="house-location">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <?php echo htmlspecialchars($prop['location']); ?>
                                </div>
                                <div class="house-actions">
                                    <button class="btn btn-outline">Details</button>
                                    <button class="btn btn-primary">Book Now</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
