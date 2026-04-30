<?php
session_start();
include 'dbconnection.php';

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']);
$username = '';
if ($logged_in) {
    $user_id = $_SESSION['user_id'];
    $user_sql = "SELECT username FROM users WHERE id = ?";
    $stmt = $conn->prepare($user_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $username = htmlspecialchars($row['username']);
    }
    $stmt->close();
}

// Get report ID from URL
$report_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch report details
$report_sql = "SELECT r.*, u.username FROM ecosystem_reports r 
               JOIN users u ON r.user_id = u.id 
               WHERE r.id = ? AND r.status = 'approved'";
$stmt = $conn->prepare($report_sql);
$stmt->bind_param("i", $report_id);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();

// If report not found or not approved, redirect to reports page
if (!$report) {
    header("Location: reports.php");
    exit();
}

// Parse gallery images JSON
$gallery_images = [];
if (!empty($report['gallery_images'])) {
    $gallery_images = json_decode($report['gallery_images'], true);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Details - Ecosystem Tracker</title> <!--   title -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0a0f1a 0%, #1a2a44 100%); font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .neon-glow { box-shadow: 0 0 25px rgba(34, 197, 94, 0.8), 0 0 50px rgba(34, 197, 94, 0.4); }
        .neon-hover:hover { box-shadow: 0 0 30px rgba(34, 197, 94, 0.9); transform: scale(1.05); transition: all 0.4s ease; }
        .nav-btn { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .nav-btn:hover { transform: scale(1.1); box-shadow: 0 0 20px rgba(34, 197, 94, 0.8); }
        .scroll-section { opacity: 0; transform: translateY(60px); transition: opacity 0.8s ease, transform 0.8s ease; }
        .scroll-section.visible { opacity: 1; transform: translateY(0); }
        
        /* Image Gallery Styles */
        .gallery-container {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 10px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            margin-bottom: 15px;
        }
        .gallery-item {
            width: 100px;
            height: 100px;
            cursor: pointer;
            border: 2px solid transparent;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            transition: transform 0.2s;
        }
        .gallery-item:hover {
            border-color: #34d399;
        }
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        .gallery-item.active {
            border-color: #22c55e;
            box-shadow: 0 0 15px rgba(34, 197, 94, 0.8);
        }
        .gallery-item.active img {
            transform: scale(1.05);
        }
        .preview-container {
            margin-top: 15px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            border: 1px solid rgba(34, 197, 94, 0.5);
            margin-bottom: 20px;
        }
        .preview-container img {
            width: 100%;
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            transition: opacity 0.3s ease;
        }
    </style>
</head>
<body class="text-white relative min-h-screen">
    <!-- Header -->
    <nav class="relative z-20 glass p-4 md:p-6 shadow-lg fixed w-full top-0">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
            <h1 class="text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-green-400 via-blue-500 to-purple-600 bg-clip-text text-transparent">Ecosystem Tracker</h1> <!--   text -->
            <div class="mt-4 md:mt-0 space-x-4 md:space-x-8 text-base md:text-lg">
                <a href="index.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Home</a>
                <a href="reports.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Reports</a>
                <a href="about.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">About Us</a>
                <a href="contact.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Contact</a>
                <?php if ($logged_in): ?>
                    <span class="px-4 py-2 text-green-400"><?php echo $username; ?></span>
                    <a href="logout.php" class="bg-red-500 px-4 py-2 rounded-full neon-glow nav-btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="bg-green-500 px-4 py-2 rounded-full neon-glow nav-btn">Login</a>
                    <a href="register.php" class="bg-blue-500 px-4 py-2 rounded-full neon-glow nav-btn">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Report Details Section -->
    <section class="relative z-20 container mx-auto py-20 pt-24 scroll-section">
        <h2 class="text-4xl font-bold text-center bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent mb-12">Ecosystem Report Details</h2> <!--   text -->
        
        <div class="glass p-8 rounded-xl neon-hover mx-auto max-w-3xl">
            <div class="flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-6">
                <!-- Photo -->
                <div class="w-full md:w-1/2">
                    <!-- Gallery Container -->
                    <div class="gallery-container" id="report-gallery">
                        <!-- Main image thumbnail -->
                        <div class="gallery-item">
                            <img src="uploads/<?php echo htmlspecialchars($report['photo']); ?>" alt="Report Image" onerror="this.src='uploads/placeholder.jpg';">
                        </div>
                        
                        <?php
                        if(!empty($gallery_images)) {
                            foreach($gallery_images as $image) {
                                echo '<div class="gallery-item">';
                                echo '<img src="uploads/' . htmlspecialchars($image) . '" alt="Gallery Image" onerror="this.src=\'uploads/placeholder.jpg\';">';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                    
                    <!-- Preview Container -->
                    <div class="preview-container">
                        <img id="preview-image" src="uploads/<?php echo htmlspecialchars($report['photo']); ?>" alt="Preview" onerror="this.src='uploads/placeholder.jpg';">
                    </div>
                </div>
                
                <!-- Details -->
                <div class="w-full md:w-1/2">
                    <h3 class="text-2xl font-bold mb-4"><?php echo htmlspecialchars($report['description']); ?></h3>
                    <p class="text-gray-300 mb-2"><strong>Ecosystem Type:</strong> <?php echo htmlspecialchars($report['ecosystem_type']); ?></p> <!--   species to ecosystem_type -->
                    <p class="text-gray-300 mb-2"><strong>Location:</strong> <?php echo $report['location_lat'] . ", " . $report['location_lng']; ?></p>
                    <p class="text-gray-300 mb-2"><strong>Submitted by:</strong> <?php echo htmlspecialchars($report['username'] ?? 'Anonymous'); ?></p>
                    <p class="text-gray-300 mb-2"><strong>Health Status:</strong> <?php echo ucfirst($report['health_status']); ?></p> <!--   status to health_status -->
                    <a href="reports.php" class="bg-green-500 px-4 py-2 rounded-full text-white neon-glow mt-4 inline-block">Back to Reports</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-20 glass py-16">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left">
            <div>
                <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                <a href="index.php" class="block text-gray-300 hover:text-green-400">Home</a>
                <a href="reports.php" class="block text-gray-300 hover:text-green-400">Reports</a>
                <a href="about.php" class="block text-gray-300 hover:text-green-400">About</a>
                <a href="contact.php" class="block text-gray-300 hover:text-green-400">Contact</a>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Social Media</h3>
                <a href="#" class="block text-gray-300 hover:text-green-400">Facebook</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">Twitter</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">Instagram</a>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Contact Info</h3>
                <p class="text-gray-300">Email: info@ecotracker.org</p> <!--   email -->
                <p class="text-gray-300">Phone: +91 123-456-7890</p>
                <p class="text-gray-300">Address: Eco Street, Green City</p>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Legal</h3>
                <a href="#" class="block text-gray-300 hover:text-green-400">Privacy Policy</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">Terms & Conditions</a>
            </div>
        </div>
        <p class="text-center text-gray-300 mt-8">© 2025 | Made with ❤️ for Ecosystems</p> <!--   text -->
    </footer>

    <!-- JavaScript -->
    <script>
        const sections = document.querySelectorAll('.scroll-section');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        sections.forEach(section => observer.observe(section));
        
        // Image Gallery Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const galleryItems = document.querySelectorAll('.gallery-item');
            const previewImage = document.getElementById('preview-image');
            
            // Set the first image as active by default
            if(galleryItems.length > 0) {
                galleryItems[0].classList.add('active');
            }
            
            galleryItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Remove active class from all items
                    galleryItems.forEach(gi => gi.classList.remove('active'));
                    
                    // Add active class to clicked item
                    this.classList.add('active');
                    
                    // Update preview image
                    const img = this.querySelector('img');
                    previewImage.src = img.src;
                    
                    // Add smooth transition to preview image
                    previewImage.style.opacity = '0';
                    setTimeout(() => {
                        previewImage.style.opacity = '1';
                    }, 100);
                });
            });
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>