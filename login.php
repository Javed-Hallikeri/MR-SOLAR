<?php
require_once 'config.php';

// If already logged in, redirect to dashboard
if (!empty($_SESSION['logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

$error = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (strtolower($username) === strtolower(ADMIN_USERNAME) && $password === ADMIN_PASSWORD) {
        $_SESSION['logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Mr Solar - Command Center Login</title>
    <link rel="icon" type="image/png" href="assets/1.png"/>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        background: "#020202",
                        surface: "#131313",
                        primary: "#10b981", // Emerald Accent
                        "on-surface": "#e5e2e1",
                        "on-surface-variant": "#bbcabf",
                        error: "#ef4444",
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            background-color: #020202; /* Pure obsidian foundation */
            font-family: 'Inter', sans-serif;
            background-image: 
                radial-gradient(at 50% 0%, rgba(16, 185, 129, 0.07) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(16, 185, 129, 0.02) 0px, transparent 50%);
            background-attachment: fixed;
        }
        .glass-panel {
            background-color: rgba(18, 18, 18, 0.75); /* Surface charcoal at 75% opacity */
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-input {
            background-color: rgba(10, 10, 10, 0.8) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #e5e2e1 !important;
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            outline: none !important;
            border-color: #10b981 !important;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.2) !important;
        }
        .btn-primary {
            background-color: #10b981;
            color: #020202;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #34d399;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md flex flex-col gap-6">
        <!-- Brand Logo & Header -->
        <div class="flex flex-col items-center text-center gap-3">
            <img src="assets/logo.jpg" alt="Mr Solar Logo" class="h-16 w-16 rounded-xl bg-white p-1 shadow-lg">
            <div>
                <h1 class="font-bold text-primary text-2xl tracking-tighter leading-none">MR SOLAR</h1>
                <p class="text-xs text-on-surface-variant uppercase tracking-widest mt-1.5">Command Center Login</p>
            </div>
        </div>

        <!-- Login Card -->
        <div class="glass-panel rounded-2xl p-8 shadow-2xl">
            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/20 text-error text-sm rounded-lg p-3.5 mb-6 flex gap-2.5 items-center animate-pulse">
                    <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>
            <form action="login.php" method="POST" class="flex flex-col gap-5">
                <div class="space-y-2">
                    <label for="username" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Username</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant" style="font-size: 20px;">person</span>
                        <input class="w-full glass-input rounded-lg pl-10 pr-4 py-2.5 text-sm" type="text" id="username" name="username" placeholder="Enter username" required autofocus>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant" style="font-size: 20px;">lock</span>
                        <input class="w-full glass-input rounded-lg pl-10 pr-4 py-2.5 text-sm" type="password" id="password" name="password" placeholder="Enter password" required>
                    </div>
                </div>

                <button type="submit" class="w-full btn-primary py-3 rounded-lg text-sm mt-2 flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                    <span class="material-symbols-outlined" style="font-size: 18px;">login</span>
                    Sign In
                </button>
            </form>
        </div>

        <!-- Footer -->
        <footer class="text-center text-xs text-on-surface-variant">
            <p>&copy; 2026 Mr Solar. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
