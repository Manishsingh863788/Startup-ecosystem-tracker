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

$events = [
    [
        "title" => "TechCrunch Disrupt 2025",
        "type" => "Conference",
        "date" => "July 15-17, 2025",
        "location" => "San Francisco, CA",
        "description" => "The world's leading startup conference featuring groundbreaking technologies, expert speakers, and startup competitions.",
        "image" => "https://images.unsplash.com/photo-1505373877841-8d25f7d46678?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80",
        "registration" => "https://techcrunch.com/events/disrupt-2025/",
        "category" => "conference"
    ],
    [
        "title" => "Startup Pitch Battle",
        "type" => "Pitch Competition",
        "date" => "June 8, 2025",
        "location" => "Virtual Event",
        "description" => "Monthly pitch competition with $100,000 in funding available for top startups.",
        "image" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80",
        "registration" => "#",
        "category" => "pitch"
    ],
    [
        "title" => "Founders Network Meetup",
        "type" => "Networking",
        "date" => "May 25, 2025",
        "location" => "New York, NY",
        "description" => "Exclusive networking event for startup founders and investors.",
        "image" => "https://images.unsplash.com/photo-1521737711867-e3b97375f902?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80",
        "registration" => "#",
        "category" => "networking"
    ],
    [
        "title" => "Web3 Summit",
        "type" => "Conference",
        "date" => "August 12-14, 2025",
        "location" => "Berlin, Germany",
        "description" => "Leading conference on blockchain, NFTs, and decentralized technologies.",
        "image" => "https://images.unsplash.com/photo-1639762681057-408e52192e55?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80",
        "registration" => "#",
        "category" => "conference"
    ],
    [
        "title" => "Seed Stage Showcase",
        "type" => "Pitch Competition",
        "date" => "September 5, 2025",
        "location" => "Austin, TX",
        "description" => "Early-stage startups compete for seed funding from top VCs.",
        "image" => "https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80",
        "registration" => "#",
        "category" => "pitch"
    ],
    [
        "title" => "Women in Tech Summit",
        "type" => "Networking",
        "date" => "October 18, 2025",
        "location" => "Virtual Event",
        "description" => "Empowering women entrepreneurs through networking and mentorship.",
        "image" => "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80",
        "registration" => "#",
        "category" => "networking"
    ]
];

// Filter events by category
$conferences = array_filter($events, fn($e) => $e['category'] === 'conference');
$pitch_events = array_filter($events, fn($e) => $e['category'] === 'pitch');
$networking_events = array_filter($events, fn($e) => $e['category'] === 'networking');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events & Networking - Startup Ecosystem Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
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
            background: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center/cover;
        }
        .event-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-conference { background: rgba(99, 102, 241, 0.2); color: #818cf8; }
        .badge-pitch { background: rgba(16, 185, 129, 0.2); color: #34d399; }
        .badge-networking { background: rgba(244, 63, 94, 0.2); color: #f87171; }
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
                <a href="featured_startups.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Startups</a>
                <a href="events.php" class="neon-hover px-3 py-1 rounded-full bg-green-500/20 text-green-400 transition">Events</a>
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
            <h1 class="text-4xl md:text-7xl font-bold gradient-text mb-6">Events & Networking</h1>
            <p class="text-lg md:text-2xl text-gray-300 mb-8">Discover the most valuable startup events, conferences, and networking opportunities worldwide</p>
            <div class="space-x-4">
                <a href="#conferences" class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">View Conferences</a>
                <a href="#networking" class="bg-transparent border-2 border-green-500 text-green-500 px-6 py-3 rounded-full neon-hover text-lg hover:bg-green-500 hover:text-white">Networking Events</a>
            </div>
        </div>
    </section>

    <!-- Upcoming Conferences -->
    <section id="conferences" class="relative z-20 container mx-auto py-12 scroll-section">
        <h2 class="text-3xl font-bold text-center gradient-text mb-8">🎤 Upcoming Conferences</h2>
        <p class="text-center text-gray-300 mb-12 max-w-2xl mx-auto">Major startup and tech events you won't want to miss</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($conferences as $event): ?>
                <div class="glass p-6 neon-hover card">
                    <span class="event-badge badge-<?php echo $event['category']; ?>"><?php echo $event['type']; ?></span>
                    <img src="<?php echo $event['image']; ?>" class="w-full h-48 object-cover rounded-md mt-3 mb-4" alt="<?php echo $event['title']; ?>" onerror="this.src='https://via.placeholder.com/600x400?text=<?php echo urlencode($event['title']); ?>'">
                    <h3 class="text-xl font-semibold"><?php echo $event['title']; ?></h3>
                    <p class="text-gray-300 mt-1"><strong>📅</strong> <?php echo $event['date']; ?></p>
                    <p class="text-gray-300"><strong>📍</strong> <?php echo $event['location']; ?></p>
                    <p class="text-gray-400 text-sm mt-3"><?php echo $event['description']; ?></p>
                    <a href="<?php echo $event['registration']; ?>" target="_blank" class="inline-block mt-4 bg-gradient-to-r from-green-400 to-blue-500 text-white px-4 py-2 rounded-md neon-hover">Register Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Pitch Competitions -->
    <section id="pitch" class="relative z-20 container mx-auto py-12 scroll-section">
        <h2 class="text-3xl font-bold text-center gradient-text mb-8">🏆 Pitch Competitions</h2>
        <p class="text-center text-gray-300 mb-12 max-w-2xl mx-auto">Opportunities for startups to secure funding and gain exposure</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($pitch_events as $event): ?>
                <div class="glass p-6 neon-hover card">
                    <span class="event-badge badge-<?php echo $event['category']; ?>"><?php echo $event['type']; ?></span>
                    <img src="<?php echo $event['image']; ?>" class="w-full h-48 object-cover rounded-md mt-3 mb-4" alt="<?php echo $event['title']; ?>" onerror="this.src='https://via.placeholder.com/600x400?text=<?php echo urlencode($event['title']); ?>'">
                    <h3 class="text-xl font-semibold"><?php echo $event['title']; ?></h3>
                    <p class="text-gray-300 mt-1"><strong>📅</strong> <?php echo $event['date']; ?></p>
                    <p class="text-gray-300"><strong>📍</strong> <?php echo $event['location']; ?></p>
                    <p class="text-gray-400 text-sm mt-3"><?php echo $event['description']; ?></p>
                    <a href="<?php echo $event['registration']; ?>" target="_blank" class="inline-block mt-4 bg-gradient-to-r from-green-400 to-blue-500 text-white px-4 py-2 rounded-md neon-hover">Apply Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Networking Events -->
    <section id="networking" class="relative z-20 container mx-auto py-12 scroll-section">
        <h2 class="text-3xl font-bold text-center gradient-text mb-8">🤝 Networking Events</h2>
        <p class="text-center text-gray-300 mb-12 max-w-2xl mx-auto">Meetups, webinars, and summits to connect with founders and investors</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($networking_events as $event): ?>
                <div class="glass p-6 neon-hover card">
                    <span class="event-badge badge-<?php echo $event['category']; ?>"><?php echo $event['type']; ?></span>
                    <img src="<?php echo $event['image']; ?>" class="w-full h-48 object-cover rounded-md mt-3 mb-4" alt="<?php echo $event['title']; ?>" onerror="this.src='https://via.placeholder.com/600x400?text=<?php echo urlencode($event['title']); ?>'">
                    <h3 class="text-xl font-semibold"><?php echo $event['title']; ?></h3>
                    <p class="text-gray-300 mt-1"><strong>📅</strong> <?php echo $event['date']; ?></p>
                    <p class="text-gray-300"><strong>📍</strong> <?php echo $event['location']; ?></p>
                    <p class="text-gray-400 text-sm mt-3"><?php echo $event['description']; ?></p>
                    <a href="<?php echo $event['registration']; ?>" target="_blank" class="inline-block mt-4 bg-gradient-to-r from-green-400 to-blue-500 text-white px-4 py-2 rounded-md neon-hover">Join Event</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="relative z-20 container mx-auto py-12 scroll-section">
        <div class="glass p-8 rounded-xl text-center max-w-4xl mx-auto neon-hover">
            <h2 class="text-3xl font-bold gradient-text mb-6">Submit Your Event</h2>
            <p class="text-xl text-gray-300 mb-8">Have a startup event we should feature? Share it with our community</p>
            <a href="submit_event.php" class="inline-block bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">Submit Event</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="glass py-16 scroll-section">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left px-4">
            <div>
                <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                <a href="index.php" class="block text-gray-300 hover:text-green-400">Home</a>
                <a href="funding_trends.php" class="block text-gray-300 hover:text-green-400">Funding</a>
                <a href="featured_startups.php" class="block text-gray-300 hover:text-green-400">Startups</a>
                <a href="events.php" class="block text-gray-300 hover:text-green-400">Events</a>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Event Types</h3>
                <a href="#conferences" class="block text-gray-300 hover:text-green-400">Conferences</a>
                <a href="#pitch" class="block text-gray-300 hover:text-green-400">Pitch Competitions</a>
                <a href="#networking" class="block text-gray-300 hover:text-green-400">Networking</a>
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