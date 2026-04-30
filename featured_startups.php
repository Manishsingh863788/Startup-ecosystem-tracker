<?php
session_start();

// Include database connection
include 'dbconnection.php';

// Check if user is logged in and fetch username and role
$logged_in = isset($_SESSION['user_id']);
$username = '';
$role = '';
if ($logged_in) {
    $user_id = $_SESSION['user_id'];
    $user_sql = "SELECT username, role FROM users WHERE id = ?";
    $stmt = $conn->prepare($user_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $username = htmlspecialchars($row['username']);
        $role = htmlspecialchars($row['role']);
    }
    $stmt->close();
}

$featured_startups = [
    ["CRED", "Fintech", "$1.2B Raised", "https://logo.clearbit.com/cred.club", "from-green-400 to-green-600"],
    ["BYJU'S", "EdTech", "$5.5B Raised", "https://logo.clearbit.com/byjus.com", "from-blue-400 to-blue-600"],
    ["PharmEasy", "HealthTech", "$1.6B Raised", "https://logo.clearbit.com/pharmeasy.in", "from-red-400 to-red-600"],
    ["Freshworks", "SaaS", "$484M Raised", "https://logo.clearbit.com/freshworks.com", "from-cyan-400 to-cyan-600"],
    ["Delhivery", "Logistics", "$1.7B Raised", "https://logo.clearbit.com/delhivery.com", "from-yellow-400 to-yellow-600"],
    ["Ather Energy", "CleanTech", "$450M Raised", "https://logo.clearbit.com/atherenergy.com", "from-teal-400 to-teal-600"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Featured Startups - Startup Ecosystem Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #0a0f1a 0%, #1a2a44 100%); 
            font-family: 'Poppins', sans-serif; 
            overflow-x: hidden;
        }
        .glass { 
            background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
        }
        .neon-glow { 
            box-shadow: 0 0 25px rgba(34, 197, 94, 0.8), 0 0 50px rgba(34, 197, 94, 0.4); 
        }
        .neon-hover:hover { 
            box-shadow: 0 0 30px rgba(34, 197, 94, 0.9); 
            transform: scale(1.05); 
            transition: all 0.4s ease; 
        }
        .gradient-text {
            background: linear-gradient(to right, #4ade80, #3b82f6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .card {
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.5);
        }
        .nav-btn { 
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
        }
        .nav-btn:hover { 
            transform: scale(1.1); 
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.8); 
        }
        .scroll-section { 
            opacity: 0; 
            transform: translateY(60px); 
            transition: opacity 0.8s ease, transform 0.8s ease; 
        }
        .scroll-section.visible { 
            opacity: 1; 
            transform: translateY(0); 
        }
        .hero-bg { 
            background: url('https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center/cover;
        }
    </style>
</head>
<body class="text-white relative min-h-screen">
    <!-- Header -->
    <nav class="relative z-20 glass p-4 md:p-6 shadow-lg fixed w-full top-0">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
            <h1 class="text-3xl md:text-4xl font-extrabold gradient-text">Startup Ecosystem Tracker</h1>
            <div class="mt-4 md:mt-0 space-x-4 md:space-x-8 text-base md:text-lg">
                <a href="index.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Home</a>
                <a href="funding_trends.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Funding</a>
                <a href="featured_startups.php" class="neon-hover px-3 py-1 rounded-full bg-green-500/20 text-green-400 transition">Startups</a>
                <a href="reports.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Reports</a>
                <?php if ($logged_in): ?>
                    <a href="<?php echo $role === 'admin' ? 'admin-dashboard.php' : 'dashboard.php'; ?>" class="px-4 py-2 text-green-400 hover:bg-green-500/20 rounded-full transition"><?php echo $username . " (" . ucfirst($role) . ")"; ?></a>
                    <a href="logout.php" class="bg-red-500 px-4 py-2 rounded-full neon-glow nav-btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="bg-green-500 px-4 py-2 rounded-full neon-glow nav-btn">Login</a>
                    <a href="register.php" class="bg-blue-500 px-4 py-2 rounded-full neon-glow nav-btn">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative z-20 min-h-screen flex items-center justify-center pt-24 hero-bg scroll-section">
        <div class="absolute inset-0 bg-black opacity-50 z-0"></div>
        <div class="text-center animate__animated animate__fadeIn relative z-10 px-4">
            <h1 class="text-4xl md:text-7xl font-bold gradient-text mb-6">Featured Startups</h1>
            <p class="text-lg md:text-2xl text-gray-300 mb-8">Discover the most innovative and successful startups in India's thriving ecosystem</p>
            <div class="space-x-4">
                <a href="register.php" class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">Register Now</a>
                <a href="charts.php" class="bg-transparent border-2 border-green-500 text-green-500 px-6 py-3 rounded-full neon-hover text-lg hover:bg-green-500 hover:text-white">Interactive Charts </a>
            </div>
        </div>
    </section>

    <!-- Featured Startups Section -->
    <section class="relative z-20 container mx-auto py-20 scroll-section">
        <h2 class="text-4xl font-bold text-center gradient-text mb-12">🌟 Top Indian Startups</h2>
        <p class="text-center text-gray-300 mb-12 max-w-2xl mx-auto">A curated selection of trending and successful startups making waves in the Indian startup ecosystem.</p>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($featured_startups as $startup) { ?>
                <div class="glass p-6 rounded-xl neon-hover card text-center">
                    <div class="bg-gradient-to-r <?php echo $startup[4]; ?> w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden">
                        <img src="<?php echo $startup[3]; ?>" alt="<?php echo $startup[0]; ?>" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/80?text=<?php echo urlencode(substr($startup[0], 0, 1)); ?>'">
                    </div>
                    <h2 class="text-2xl font-semibold mb-1 gradient-text"><?php echo $startup[0]; ?></h2>
                    <p class="text-green-300 text-lg mb-1 font-medium"><?php echo $startup[1]; ?></p>
                    <p class="text-white text-sm font-bold"><?php echo $startup[2]; ?></p>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- Startup Success Stories -->
    <section class="relative z-20 container mx-auto py-20 scroll-section">
        <h2 class="text-4xl font-bold text-center gradient-text mb-12">🚀 Startup Success Stories</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="glass p-6 rounded-xl neon-hover">
                <p class="text-lg text-gray-300">"From a small Bangalore office to a $5.5B valuation, BYJU'S revolutionized education in India."</p>
                <p class="mt-4 font-bold text-green-400">– BYJU'S Founder</p>
            </div>
            <div class="glass p-6 rounded-xl neon-hover">
                <p class="text-lg text-gray-300">"CRED's unique approach to credit card rewards transformed the Fintech landscape in India."</p>
                <p class="mt-4 font-bold text-green-400">– CRED Founder</p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="relative z-20 container mx-auto py-20 scroll-section">
        <div class="glass p-12 rounded-xl text-center max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold gradient-text mb-6">Want to Track More Startups?</h2>
            <p class="text-xl text-gray-300 mb-8">Join our platform to access detailed profiles, funding history, and growth metrics for thousands of startups</p>
            <div class="space-x-4">
                <a href="register.php" class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">Get Started</a>
                <a href="" class="bg-transparent border-2 border-green-500 text-green-500 px-6 py-3 rounded-full neon-hover text-lg hover:bg-green-500 hover:text-white">Browse All Startups</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="glass py-16 scroll-section">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left px-4">
            <div>
                <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                <a href="index.php" class="block text-gray-300 hover:text-green-400">Home</a>
                <a href="funding_trends.php" class="block text-gray-300 hover:text-green-400">Funding Trends</a>
                <a href="featured_startups.php" class="block text-gray-300 hover:text-green-400">Featured Startups</a>
                <a href="reports.php" class="block text-gray-300 hover:text-green-400">Reports</a>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Industries</h3>
                <a href="#" class="block text-gray-300 hover:text-green-400">Fintech</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">EdTech</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">HealthTech</a>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Company</h3>
                <a href="about.php" class="block text-gray-300 hover:text-green-400">About Us</a>
                <a href="contact.php" class="block text-gray-300 hover:text-green-400">Contact</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">Careers</a>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Legal</h3>
                <a href="#" class="block text-gray-300 hover:text-green-400">Privacy Policy</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">Terms of Service</a>
            </div>
        </div>
        <p class="text-center text-gray-400 mt-8">© <?php echo date('Y'); ?> Startup Ecosystem Tracker. Made with ❤️ for Entrepreneurs</p>
    </footer>

    <script>
        // Scroll Animation
        const sections = document.querySelectorAll('.scroll-section');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        
        sections.forEach(section => observer.observe(section));
    </script>
</body>
</html>