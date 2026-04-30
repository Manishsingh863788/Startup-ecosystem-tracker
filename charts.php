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

// Funding data from the first code
$funding_data = [
  ["E-commerce", "1500+", "$30.5B", "Flipkart, Amazon India, Nykaa, Meesho", "https://logo.clearbit.com/flipkart.com", "from-blue-400 to-blue-600"],
  ["Fintech", "2000+", "$7.2B", "Paytm, Razorpay, PhonePe, CRED", "https://logo.clearbit.com/paytm.com", "from-green-400 to-green-600"],
  ["HealthTech", "1200+", "$2.1B", "PharmEasy, 1mg, Practo, Cure.fit", "https://logo.clearbit.com/pharmeasy.in", "from-red-400 to-red-600"],
  ["EdTech", "800+", "$1.9B", "BYJU'S, Unacademy, Vedantu, Toppr", "https://logo.clearbit.com/byjus.com", "from-orange-400 to-orange-600"],
  ["AI & ML", "900+", "$1.4B", "Observe.AI, Arya.ai, Mad Street Den", "https://images.unsplash.com/photo-1581091012184-7abef4dc04ea?fit=crop&w=80&h=80", "from-purple-400 to-purple-600"],
  ["SaaS", "1100+", "$2.6B", "Freshworks, Zoho, Chargebee, Postman", "https://logo.clearbit.com/freshworks.com", "from-cyan-400 to-cyan-600"],
  ["Logistics", "600+", "$1.1B", "Delhivery, BlackBuck, Shadowfax", "https://logo.clearbit.com/delhivery.com", "from-yellow-400 to-yellow-600"],
  ["AgriTech", "500+", "$800M", "Ninjacart, DeHaat, AgroStar", "https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?fit=crop&w=80&h=80", "from-emerald-400 to-emerald-600"],
  ["Gaming", "700+", "$950M", "Dream11, MPL, Nazara Technologies", "https://logo.clearbit.com/dream11.com", "from-pink-400 to-pink-600"],
  ["CleanTech", "300+", "$600M", "Ather Energy, ReNew Power, Log9 Materials", "https://images.unsplash.com/photo-1578070831419-61c1c4cf7bc1?fit=crop&w=80&h=80", "from-teal-400 to-teal-600"]
];

// Convert funding amounts to numeric values for charts
$industries = [];
$funding_values = [];
foreach ($funding_data as $industry) {
    $industries[] = $industry[0];
    // Remove $ and B/M, then convert to numeric value in millions
    $amount = str_replace(['$', 'B', 'M'], '', $industry[2]);
    $amount = (float)$amount;
    if (strpos($industry[2], 'B') !== false) {
        $amount *= 1000; // Convert billions to millions
    }
    $funding_values[] = $amount;
}

$startups = [
    [
        "city" => "San Francisco",
        "company" => "Beacons",
        "funding" => "$10M",
        "funding_value" => 10,
        "round" => "Series A",
        "investors" => ["Sequoia Capital", "Andreessen Horowitz"],
        "benefits" => "High growth potential with influencer marketing tools",
        "market_scope" => "Global",
        "industry" => "Marketing Tech",
        "founded" => 2019,
        "revenue_projection" => "$50M by 2026",
        "image" => "https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80"
    ],
    [
        "city" => "Bangalore",
        "company" => "Flipkart",
        "funding" => "$1.2B",
        "funding_value" => 1200,
        "round" => "Late Stage",
        "investors" => ["SoftBank", "Tiger Global"],
        "benefits" => "E-commerce dominance with vast logistics network",
        "market_scope" => "India & Southeast Asia",
        "industry" => "E-commerce",
        "founded" => 2007,
        "revenue_projection" => "$10B by 2026",
        "image" => "https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80"
    ],
    [
        "city" => "Tel Aviv",
        "company" => "Faireez",
        "funding" => "$5M",
        "funding_value" => 5,
        "round" => "Seed",
        "investors" => ["Vertex Ventures", "Local Angels"],
        "benefits" => "Innovative AI security solutions",
        "market_scope" => "Middle East & Europe",
        "industry" => "Cybersecurity",
        "founded" => 2021,
        "revenue_projection" => "$20M by 2027",
        "image" => "https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80"
    ],
    [
        "city" => "Tel Aviv",
        "company" => "Vayu",
        "funding" => "$8M",
        "funding_value" => 8,
        "round" => "Series A",
        "investors" => ["Lightspeed Ventures", "Intel Capital"],
        "benefits" => "Advanced drone technology for surveillance and logistics",
        "market_scope" => "Defense & Commercial Sectors",
        "industry" => "Aerospace",
        "founded" => 2018,
        "revenue_projection" => "$100M by 2030",
        "image" => "https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80"
    ],
    [
        "city" => "Tel Aviv",
        "company" => "Aryon Security",
        "funding" => "$15M",
        "funding_value" => 15,
        "round" => "Series B",
        "investors" => ["CyberArk Ventures", "YL Ventures"],
        "benefits" => "Next-gen cybersecurity solutions with AI threat detection",
        "market_scope" => "Global",
        "industry" => "Cybersecurity",
        "founded" => 2017,
        "revenue_projection" => "$500M by 2030",
        "image" => "https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80"
    ]
];

// Check for expanded card
$highest_funding = max(array_column($startups, 'funding_value'));
$top_startup = array_values(array_filter($startups, fn($s) => $s['funding_value'] == $highest_funding))[0];

// Check for expanded card
$expanded = isset($_POST['expand']) ? $_POST['expand'] : -1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Startup Funding Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { 
            background: linear-gradient(135deg, #0a0f1a 0%, #1a2a44 100%); 
            font-family: 'Poppins', sans-serif; 
            overflow-x: hidden;
            color: white;
        }
        .glass { 
            background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 1rem;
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
        .chart-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 1.5rem;
        }
    </style>
</head>
<body class="min-h-screen">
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
    <section class="relative z-20 min-h-[50vh] flex items-center justify-center pt-24 hero-bg scroll-section">
        <div class="absolute inset-0 bg-black opacity-50 z-0"></div>
        <div class="text-center animate__animated animate__fadeIn relative z-10 px-4">
            <h1 class="text-4xl md:text-7xl font-bold gradient-text mb-6">Startup Funding Tracker</h1>
            <p class="text-lg md:text-2xl text-gray-300 mb-8">Monitor investment patterns across global startup ecosystems</p>
            <div class="space-x-4">
                <a href="register.php" class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">Register Now</a>
                <a href="reports.php" class="bg-transparent border-2 border-green-500 text-green-500 px-6 py-3 rounded-full neon-hover text-lg hover:bg-green-500 hover:text-white">Explore Reports</a>
            </div>
        </div>
    </section>

    <!-- Top Funded Startup Highlight -->
    <section class="relative z-20 container mx-auto py-12 scroll-section">
        <div class="glass p-6 neon-hover rounded-xl">
            <h2 class="text-2xl font-bold mb-4 gradient-text">🚀 Top Funded Startup</h2>
            <div class="flex flex-col md:flex-row gap-6 items-center">
                <img src="<?php echo $top_startup['image']; ?>" class="w-full md:w-1/3 h-48 object-cover rounded-md" alt="<?php echo $top_startup['company']; ?>">
                <div class="flex-1">
                    <h3 class="text-xl font-semibold"><?php echo $top_startup['company']; ?></h3>
                    <p class="text-green-300 text-lg font-medium"><?php echo $top_startup['funding']; ?> • <?php echo $top_startup['round']; ?></p>
                    <p class="text-gray-300"><strong>Industry:</strong> <?php echo $top_startup['industry']; ?></p>
                    <p class="text-gray-300"><strong>Investors:</strong> <?php echo implode(", ", $top_startup['investors']); ?></p>
                    <p class="text-gray-300"><strong>Revenue Projection:</strong> <?php echo $top_startup['revenue_projection']; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Charts Section -->
    <section class="relative z-20 container mx-auto py-12 scroll-section">
        <h2 class="text-3xl font-bold text-center gradient-text mb-8">📊 Funding Insights</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Bar Chart -->
            <div class="chart-container neon-hover">
                <h3 class="text-xl font-semibold mb-4 text-center">Funding by Startup</h3>
                <canvas id="fundingChart"></canvas>
            </div>
            <!-- Pie Chart -->
            <div class="chart-container neon-hover">
                <h3 class="text-xl font-semibold mb-4 text-center">Funding by Industry</h3>
                <canvas id="fundingPieChart"></canvas>
            </div>
        </div>
    </section>

    <!-- Startup Cards -->
    <section class="relative z-20 container mx-auto py-12 scroll-section">
        <h2 class="text-3xl font-bold text-center gradient-text mb-8">🌟 Featured Startups</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($startups as $index => $startup): ?>
                <div class="glass p-6 neon-hover card">
                    <img src="<?php echo $startup['image']; ?>" class="w-full h-48 object-cover rounded-md mb-4" alt="<?php echo $startup['company']; ?>" onerror="this.src='https://via.placeholder.com/600x400?text=<?php echo urlencode($startup['company']); ?>'">
                    <h2 class="text-xl font-semibold gradient-text"><?php echo $startup['company']; ?></h2>
                    <p class="text-gray-300"><strong>Location:</strong> <?php echo $startup['city']; ?></p>
                    <p class="text-gray-300"><strong>Founded:</strong> <?php echo $startup['founded']; ?></p>
                    <p class="text-gray-300"><strong>Industry:</strong> <?php echo $startup['industry']; ?></p>
                    <p class="text-green-300 font-medium">Funding: <?php echo $startup['funding']; ?> (<?php echo $startup['round']; ?>)</p>

                    <form method="POST" class="mt-4">
                        <input type="hidden" name="expand" value="<?php echo ($expanded == $index) ? '-1' : $index; ?>">
                        <button type="submit" class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-4 py-2 rounded-md neon-hover">
                            <?php echo ($expanded == $index) ? 'Hide Details' : 'Show Details'; ?>
                        </button>
                    </form>

                    <?php if ($expanded == $index): ?>
                        <div class="mt-4 p-4 glass rounded-md">
                            <p class="text-gray-300"><strong>Investors:</strong> <?php echo implode(", ", $startup['investors']); ?></p>
                            <p class="text-gray-300"><strong>Market Scope:</strong> <?php echo $startup['market_scope']; ?></p>
                            <p class="text-gray-300"><strong>Revenue Projection:</strong> <?php echo $startup['revenue_projection']; ?></p>
                            <p class="text-gray-300"><strong>Benefits:</strong> <?php echo $startup['benefits']; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="relative z-20 container mx-auto py-12 scroll-section">
        <div class="glass p-8 rounded-xl text-center max-w-4xl mx-auto neon-hover">
            <h2 class="text-3xl font-bold gradient-text mb-6">Want More Startup Insights?</h2>
            <p class="text-xl text-gray-300 mb-8">Join our platform to track thousands of startups and their funding patterns</p>
            <div class="space-x-4">
                <a href="register.php" class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">Get Started</a>
                <a href="total_startups.php" class="bg-transparent border-2 border-green-500 text-green-500 px-6 py-3 rounded-full neon-hover text-lg hover:bg-green-500 hover:text-white">Browse All Startups</a>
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
                <h3 class="text-xl font-bold mb-4">Resources</h3>
                <a href="#" class="block text-gray-300 hover:text-green-400">Research</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">API</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">Methodology</a>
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

        // Charts
        const startups = <?php echo json_encode($startups); ?>;
        const industries = <?php echo json_encode($industries); ?>;
        const fundingValues = <?php echo json_encode($funding_values); ?>;
        
        // Bar Chart
        new Chart(document.getElementById('fundingChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: startups.map(s => s.company),
                datasets: [{
                    label: 'Funding Amount ($M)',
                    data: startups.map(s => s.funding_value),
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1
                }]
            },
            options: { 
                responsive: true, 
                scales: { 
                    y: { 
                        beginAtZero: true,
                        ticks: { color: '#d1d5db' },
                        grid: { color: 'rgba(255, 255, 255, 0.1)' }
                    },
                    x: {
                        ticks: { color: '#d1d5db' },
                        grid: { color: 'rgba(255, 255, 255, 0.1)' }
                    }
                },
                plugins: {
                    legend: {
                        labels: { color: '#d1d5db' }
                    }
                }
            }
        });

        // Pie Chart - Updated to show industry funding distribution
        new Chart(document.getElementById('fundingPieChart').getContext('2d'), {
            type: 'pie',
            data: { 
                labels: industries, 
                datasets: [{ 
                    data: fundingValues, 
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',    // Blue
                        'rgba(16, 185, 129, 0.7)',     // Green
                        'rgba(244, 63, 94, 0.7)',      // Red
                        'rgba(245, 158, 11, 0.7)',     // Yellow
                        'rgba(139, 92, 246, 0.7)',     // Purple
                        'rgba(6, 182, 212, 0.7)',      // Cyan
                        'rgba(234, 179, 8, 0.7)',      // Amber
                        'rgba(16, 185, 129, 0.7)',     // Emerald
                        'rgba(244, 114, 182, 0.7)',    // Pink
                        'rgba(20, 184, 166, 0.7)'      // Teal
                    ],
                    borderColor: [
                        'rgba(59, 130, 246, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(244, 63, 94, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(139, 92, 246, 1)',
                        'rgba(6, 182, 212, 1)',
                        'rgba(234, 179, 8, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(244, 114, 182, 1)',
                        'rgba(20, 184, 166, 1)'
                    ],
                    borderWidth: 1
                }] 
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#d1d5db' }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: $${value}M (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>