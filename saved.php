<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
$userName = htmlspecialchars($_SESSION['user_name'] ?? 'User');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Homes - LuxeRentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --bg-color: #0f172a;
            --surface: rgba(30, 41, 59, 0.7);
            --surface-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body { background: var(--bg-color); color: var(--text-main); display: flex; min-height: 100vh; overflow-x: hidden; }
        
        .bg-shape { position: fixed; filter: blur(100px); z-index: -1; border-radius: 50%; opacity: 0.5; }
        .shape-1 { width: 500px; height: 500px; background: rgba(99, 102, 241, 0.3); top: -100px; left: -100px; }
        .shape-2 { width: 600px; height: 600px; background: rgba(236, 72, 153, 0.2); bottom: -150px; right: -100px; }

        /* Sidebar duplicate */
        .sidebar { width: 280px; background: var(--surface); border-right: 1px solid var(--surface-border); padding: 2rem; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 10; backdrop-filter: blur(20px); }
        .logo { font-size: 1.5rem; font-weight: 700; margin-bottom: 3rem; background: linear-gradient(to right, #fff, #a5b4fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: flex; align-items: center; gap: 0.5rem; }
        .nav-items { display: flex; flex-direction: column; gap: 1rem; flex-grow: 1; }
        .nav-item { text-decoration: none; color: var(--text-muted); font-weight: 500; padding: 0.8rem 1rem; border-radius: 12px; transition: 0.3s; display: flex; align-items: center; gap: 1rem; }
        .nav-item:hover, .nav-item.active { color: var(--text-main); background: rgba(99, 102, 241, 0.15); }
        .logout-btn { margin-top: auto; text-decoration: none; color: #ef4444; display: flex; align-items: center; gap: 0.5rem; padding: 1rem; font-weight: 600; }
        
        /* Main */
        .main-content { margin-left: 280px; padding: 3rem; flex-grow: 1; display:flex; flex-direction:column;}
        .top-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; }
        
        .placeholder-box { flex-grow: 1; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; border: 2px dashed var(--surface-border); border-radius: 20px; padding: 4rem; background: rgba(30, 41, 59, 0.3); }
        .placeholder-box svg { width: 64px; height: 64px; color: var(--text-muted); margin-bottom: 1.5rem; }
        .placeholder-box h2 { font-size: 1.8rem; margin-bottom: 1rem; }
        .placeholder-box p { color: var(--text-muted); max-width: 400px; }
        .btn-link { margin-top: 2rem; padding: 0.8rem 1.5rem; background: var(--primary); color: white; text-decoration: none; border-radius: 12px; font-weight: 600; transition: background 0.3s; }
        .btn-link:hover { background: var(--primary-hover); }
    </style>
</head>
<body>
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>

    <aside class="sidebar">
        <div class="logo">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg> LuxeRentals
        </div>
        <nav class="nav-items">
            <a href="dashboard.php" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg> Dashboard
            </a>
            <a href="bookings.php" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg> Current Bookings
            </a>
            <a href="saved.php" class="nav-item active">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg> Saved Homes
            </a>
            <a href="settings.php" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1 0-2.83 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg> Settings
            </a>
        </nav>
        <a href="index.html" class="logout-btn">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> Sign Out
        </a>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div>
                <h1 style="font-size: 2.5rem; font-weight:600;">Saved Homes</h1>
            </div>
            <div style="display:flex; align-items:center; gap:1rem; background:var(--surface); padding:0.5rem 1rem; border-radius:100px; border:1px solid var(--surface-border);">
                <div style="width:40px; height:40px; border-radius:50%; background:var(--primary); display:flex; align-items:center; justify-content:center; font-weight:bold;"><?php echo strtoupper(substr($userName, 0, 1)); ?></div>
                <span><?php echo $userName; ?></span>
            </div>
        </header>

        <section class="placeholder-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            <h2>No Saved Homes Yet</h2>
            <p>You haven't favorited any properties. Browse the dashboard to discover luxury listings and click the heart icon to save them here for later!</p>
            <a href="dashboard.php" class="btn-link">Explore Properties</a>
        </section>
    </main>
</body>
</html>
