<?php
session_start();
include 'dbconnection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_sql = "SELECT username FROM users WHERE id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$username = htmlspecialchars($user['username']);

// Handle report submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = htmlspecialchars($_POST['description']);
    $location_lat = floatval($_POST['location_lat']);
    $location_lng = floatval($_POST['location_lng']);
    $ecosystem_type = htmlspecialchars($_POST['ecosystem_type']);
    $health_status = htmlspecialchars($_POST['health_status'] ?? 'Stable');
    
    // Main image upload logic
    $photo = '';
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true); // Create uploads folder if not exists
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = $target_dir . basename($_FILES['photo']['name']);
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $photo)) {
            $photo = basename($_FILES['photo']['name']); // Store only filename in DB
        } else {
            $photo = 'placeholder.jpg'; // Fallback if upload fails
        }
    } else {
        $photo = 'placeholder.jpg'; // Default if no photo uploaded
    }
    
    // Gallery images upload logic
    $gallery_images = [];
    if (isset($_FILES['gallery_images'])) {
        $file_count = count($_FILES['gallery_images']['name']);
        
        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['gallery_images']['error'][$i] == 0) {
                $image_name = $_FILES['gallery_images']['name'][$i];
                $target = $target_dir . basename($image_name);
                
                if (move_uploaded_file($_FILES['gallery_images']['tmp_name'][$i], $target)) {
                    $gallery_images[] = $image_name;
                }
            }
        }
    }
    
    // Convert gallery images array to JSON string for database storage
    $gallery_images_json = !empty($gallery_images) ? json_encode($gallery_images) : '';

    $report_sql = "INSERT INTO ecosystem_reports (user_id, photo, gallery_images, description, location_lat, location_lng, ecosystem_type, health_status, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')"; 
    $stmt = $conn->prepare($report_sql);
    $stmt->bind_param("isssddss", $user_id, $photo, $gallery_images_json, $description, $location_lat, $location_lng, $ecosystem_type, $health_status);
    if ($stmt->execute()) {
        $success = "Report submitted successfully! Awaiting approval.";
    } else {
        $error = "Failed to submit report: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Submission - Ecosystem Tracker Dashboard</title> <!--   title -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places"></script> <!-- Replace YOUR_API_KEY with actual key -->
    <style>
        body { background: #0a0f1a; overflow-x: hidden; font-family: 'Orbitron', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .neon-glow { box-shadow: 0 0 25px rgba(34, 197, 94, 0.8), 0 0 50px rgba(34, 197, 94, 0.4); }
        .neon-hover:hover { box-shadow: 0 0 30px rgba(34, 197, 94, 0.9); transform: scale(1.05); transition: all 0.4s ease; }
        .video-bg { filter: brightness(0.7); transition: filter 0.5s ease; }
        #particles { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 5; pointer-events: none; }
        .particle { position: absolute; border-radius: 50%; background: rgba(34, 197, 94, 0.6); animation: float 10s infinite ease-in-out; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        .cursor-glow { position: absolute; width: 100px; height: 100px; background: radial-gradient(circle, rgba(34, 197, 94, 0.5), transparent); pointer-events: none; z-index: 10; transform: translate(-50%, -50%); }
        #map { height: 300px; width: 100%; border-radius: 10px; }
    </style>
</head>
<body class="text-white relative min-h-screen">
    <video autoplay muted loop class="absolute top-0 left-0 w-full h-full object-cover z-0 video-bg" id="bgVideo">
        <source src="video.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-black opacity-60 z-2"></div>
    <div id="particles"></div>
    <div class="cursor-glow hidden md:block" id="cursorGlow"></div>

    <nav class="relative z-20 glass p-4 md:p-6 shadow-lg fixed w-full top-0">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
            <h1 class="text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-green-400 via-blue-500 to-purple-600 bg-clip-text text-transparent animate__animated animate__pulse animate__infinite">Ecosystem Tracker Dashboard</h1> <!--   text -->
            <div class="mt-4 md:mt-0 space-x-4 md:space-x-8 text-base md:text-lg">
                <a href="index.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Home</a> <!--   index.html to index.php -->
                <a href="logout.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Logout</a>
            </div>
        </div>
    </nav>

    <main class="relative z-20 container mx-auto pt-24 pb-20 flex items-center justify-center min-h-screen">
        <div class="glass p-6 md:p-10 rounded-xl max-w-2xl w-full shadow-lg animate__animated animate__fadeInUp">
            <h2 class="text-3xl md:text-4xl font-bold text-center bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent mb-6 md:mb-8">Submit an Ecosystem Report</h2> <!--   text -->
            <form action="process.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div class="space-y-2">
                    <label class="block text-gray-300">Main Photo (Required)</label>
                    <input type="file" name="photo" accept="image/*" class="p-3 md:p-4 glass border-none rounded-full w-full text-gray-400 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-green-500" required>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-gray-300">Gallery Images (Optional, up to 5 photos)</label>
                    <input type="file" name="gallery_images[]" accept="image/*" multiple class="p-3 md:p-4 glass border-none rounded-full w-full text-gray-400 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-green-500" 
                    onchange="previewGalleryImages(this)">
                    <div id="gallery-preview" class="flex flex-wrap gap-2 mt-2"></div>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-gray-300">Description</label>
                    <textarea name="description" placeholder="Description" class="p-3 md:p-4 glass border-none rounded-xl w-full placeholder-gray-400 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-green-500" rows="4" required></textarea>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-gray-300">Ecosystem Type</label>
                    <select name="ecosystem_type" class="p-3 md:p-4 glass border-none rounded-xl w-full text-gray-400 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="Rainforest">Rainforest</option>
                        <option value="Coral Reef">Coral Reef</option>
                        <option value="Tundra">Tundra</option>
                        <option value="Savanna">Savanna</option>
                        <option value="Desert">Desert</option>
                        <option value="Wetland">Wetland</option>
                        <option value="Marine">Marine</option>
                        <option value="Grassland">Grassland</option>
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-gray-300">Health Status</label>
                    <select name="health_status" class="p-3 md:p-4 glass border-none rounded-xl w-full text-gray-400 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="Stable">Stable</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-gray-300">Location (Click on the map to select)</label>
                    <div id="map"></div>
                </div>
                
                <input type="hidden" name="latitude" id="latitude" required>
                <input type="hidden" name="longitude" id="longitude" required>
                <button type="submit" name="submit_report" class="bg-gradient-to-r from-green-400 to-blue-500 text-white p-3 md:p-4 rounded-full w-full neon-glow text-sm md:text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600 transition">Submit Report</button>
            </form>
        </div>
    </main>

    <footer class="relative z-20 glass py-10 md:py-16">
        <div class="container mx-auto text-center">
            <h3 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-green-400 via-blue-500 to-purple-600 bg-clip-text text-transparent mb-4 md:mb-6">Ecosystem Tracker Dashboard</h3> <!--   text -->
            <p class="text-sm md:text-base text-gray-300">© 2025 | All Rights Reserved</p>
        </div>
    </footer>

    <script>
        // Particle Animation
        const particleContainer = document.getElementById("particles");
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement("div");
            particle.className = "particle";
            particle.style.width = `${Math.random() * 10 + 5}px`;
            particle.style.height = particle.style.width;
            particle.style.left = `${Math.random() * 100}vw`;
            particle.style.top = `${Math.random() * 100}vh`;
            particle.style.animationDuration = `${Math.random() * 5 + 5}s`;
            particle.style.animationDelay = `${Math.random() * 5}s`;
            particleContainer.appendChild(particle);
        }

        // Cursor Glow
        const video = document.getElementById("bgVideo");
        const cursorGlow = document.getElementById("cursorGlow");
        document.addEventListener("mousemove", (e) => {
            cursorGlow.style.left = `${e.pageX}px`;
            cursorGlow.style.top = `${e.pageY}px`;
            const hue = (e.pageX / window.innerWidth) * 360;
            video.style.filter = `hue-rotate(${hue}deg) brightness(0.7)`;
        });
        document.addEventListener("mouseleave", () => {
            cursorGlow.style.display = "none";
            video.style.filter = "brightness(0.7)";
        });
        document.addEventListener("mouseenter", () => {
            cursorGlow.style.display = "block";
        });

        // Google Maps Integration
        let map, marker;
        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 20.5937, lng: 78.9629 }, // Default: India center
                zoom: 5
            });
            marker = new google.maps.Marker({
                map: map,
                draggable: true
            });
            google.maps.event.addListener(marker, "dragend", function() {
                const position = marker.getPosition();
                document.getElementById("latitude").value = position.lat();
                document.getElementById("longitude").value = position.lng();
            });
            map.addListener("click", function(e) {
                marker.setPosition(e.latLng);
                document.getElementById("latitude").value = e.latLng.lat();
                document.getElementById("longitude").value = e.latLng.lng();
            });
        }
        window.onload = initMap;
        
        // Gallery Image Preview
        function previewGalleryImages(input) {
            const previewContainer = document.getElementById('gallery-preview');
            previewContainer.innerHTML = '';
            
            if (input.files) {
                const maxFiles = 5;
                const fileCount = Math.min(input.files.length, maxFiles);
                
                for (let i = 0; i < fileCount; i++) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const imgContainer = document.createElement('div');
                        imgContainer.className = 'w-16 h-16 relative';
                        
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-full object-cover rounded';
                        
                        imgContainer.appendChild(img);
                        previewContainer.appendChild(imgContainer);
                    }
                    
                    reader.readAsDataURL(input.files[i]);
                }
                
                if (input.files.length > maxFiles) {
                    alert(`You can only upload a maximum of ${maxFiles} images. Only the first ${maxFiles} will be processed.`);
                }
            }
        }
    </script>
</body>
</html>