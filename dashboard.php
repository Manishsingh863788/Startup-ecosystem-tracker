<?php
session_start();
include 'dbconnection.php';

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

// Profile Update
if (isset($_POST['update_profile'])) {
    $new_username = htmlspecialchars($_POST['username']);
    $update_sql = "UPDATE users SET username = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("si", $new_username, $user_id);
    if ($stmt->execute()) {
        $username = $new_username;
        $profile_message = "Profile updated successfully!";
    } else {
        $profile_message = "Failed to update profile.";
    }
}

// Report Submission with Photo Upload
if (isset($_POST['submit_report'])) {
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
        $report_message = "Report submitted successfully! Awaiting approval.";
    } else {
        $report_message = "Failed to submit report: " . $conn->error;
    }
}

// Fetch Recent Updates
$updates_sql = "SELECT * FROM ecosystem_reports WHERE status = 'approved' ORDER BY id DESC LIMIT 3";
$updates_result = $conn->query($updates_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Ecosystem Tracker</title>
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
        .input-field { background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(34, 197, 94, 0.5); padding: 12px; border-radius: 10px; color: white; width: 100%; transition: border-color 0.3s ease, box-shadow 0.3s ease; }
        .input-field:focus { border-color: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.8); outline: none; background: rgba(255, 255, 255, 0.2); }
        .submit-btn { background: linear-gradient(90deg, #22c55e, #1e40af); padding: 12px; border-radius: 10px; font-weight: bold; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .submit-btn:hover { transform: scale(1.05); box-shadow: 0 0 20px rgba(34, 197, 94, 0.8); }
    </style>
</head>
<body class="text-white relative min-h-screen">
    <!-- 1. Header (Navigation Bar) -->
    <nav class="relative z-20 glass p-4 md:p-6 shadow-lg fixed w-full top-0">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
            <h1 class="text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-green-400 via-blue-500 to-purple-600 bg-clip-text text-transparent">Ecosystem Tracker</h1>
            <div class="mt-4 md:mt-0 space-x-4 md:space-x-8 text-base md:text-lg">
                <a href="index.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Home</a>
                <a href="reports.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Reports</a>
                <a href="about.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">About Us</a>
                <a href="contact.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Contact</a>
                <span class="px-4 py-2 text-green-400"><?php echo $username; ?></span>
                <a href="logout.php" class="bg-red-500 px-4 py-2 rounded-full neon-glow nav-btn">Logout</a>
            </div>
        </div>
    </nav>

    <!-- 2. Dashboard Section -->
    <section class="relative z-20 container mx-auto py-20 pt-24 scroll-section">
        <h2 class="text-4xl font-bold text-center bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent mb-12">Ecosystem User Dashboard</h2>
        
        <!-- Profile Update -->
        <div class="glass p-8 rounded-xl neon-hover mb-12 mx-auto max-w-lg">
            <h3 class="text-2xl font-bold mb-4">Update Profile</h3>
            <?php if (isset($profile_message)): ?>
                <p class="text-green-400 mb-4"><?php echo $profile_message; ?></p>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Username</label>
                    <input type="text" name="username" value="<?php echo $username; ?>" class="input-field" required>
                </div>
                <button type="submit" name="update_profile" class="submit-btn w-full text-white">Update</button>
            </form>
        </div>

        <!-- Submit Report -->
        <div class="glass p-8 rounded-xl neon-hover mb-12 mx-auto max-w-lg">
            <h3 class="text-2xl font-bold mb-4">Submit an Ecosystem Report</h3>
            <?php if (isset($report_message)): ?>
                <p class="text-green-400 mb-4"><?php echo $report_message; ?></p>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Description</label>
                    <input type="text" name="description" placeholder="e.g., Ecosystem observation" class="input-field" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Ecosystem Type</label>
                    <select name="ecosystem_type" class="input-field" required>
                        <option value="">Select Ecosystem Type</option>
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
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Health Status</label>
                    <select name="health_status" class="input-field" required>
                        <option value="Stable">Stable</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div>
                <div class="mb-6 flex space-x-4">
                    <div class="w-1/2">
                        <label class="block text-gray-300 mb-2">Latitude</label>
                        <input type="number" step="any" name="location_lat" placeholder="e.g., 22.0" class="input-field" required>
                    </div>
                    <div class="w-1/2">
                        <label class="block text-gray-300 mb-2">Longitude</label>
                        <input type="number" step="any" name="location_lng" placeholder="e.g., 88.0" class="input-field" required>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Main Photo (Required)</label>
                    <input type="file" name="photo" class="input-field" accept="image/*" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Gallery Images (Optional, up to 5 photos)</label>
                    <div id="gallery-inputs">
                        <div class="flex items-center mb-2">
                            <input type="file" name="gallery_images[]" accept="image/*" class="input-field" onchange="previewSingleImage(this)">
                            <div class="gallery-preview ml-2 w-12 h-12 rounded hidden"></div>
                        </div>
                    </div>
                    <button type="button" id="add-image-btn" class="mt-2 px-4 py-2 bg-blue-500 rounded-lg text-sm" onclick="addGalleryInput()">+ Add Another Image</button>
                    <p class="text-sm text-gray-400 mt-1">You can add up to 5 gallery images</p>
                </div>
                <button type="submit" name="submit_report" class="submit-btn w-full text-white">Submit Report</button>
            </form>
        </div>

        <!-- Recent Updates -->
        <div class="glass p-8 rounded-xl neon-hover mx-auto max-w-3xl">
            <h3 class="text-2xl font-bold mb-4">Recent Ecosystem Updates</h3>
            <?php if ($updates_result->num_rows > 0): ?>
                <div class="grid grid-cols-1 gap-4">
                    <?php while ($report = $updates_result->fetch_assoc()): ?>
                        <div class="bg-gray-800 p-4 rounded-lg flex items-center space-x-4">
                            <div class="w-32">
                                <?php
                                // Get the main image and gallery images
                                $main_photo = !empty($report['photo']) ? htmlspecialchars($report['photo']) : 'placeholder.jpg';
                                $gallery_images = [];
                                
                                if(!empty($report['gallery_images'])) {
                                    $gallery_images = json_decode($report['gallery_images'], true);
                                }
                                
                                // Display the main photo
                                echo '<img src="uploads/' . $main_photo . '" alt="Report Image" class="w-24 h-24 object-cover rounded-lg mb-2" onerror="this.src=\'uploads/placeholder.jpg\';">';
                                
                                // If there are gallery images, show a small indicator
                                if(!empty($gallery_images) && is_array($gallery_images) && count($gallery_images) > 0) {
                                    echo '<div class="text-xs text-center text-green-400">+' . count($gallery_images) . ' more</div>';
                                }
                                ?>
                            </div>
                            <div>
                                <p class="text-gray-300"><?php echo htmlspecialchars($report['description']); ?> (<?php echo htmlspecialchars($report['ecosystem_type']); ?>)</p>
                                <p class="text-sm text-gray-400">Location: <?php echo $report['location_lat'] . ", " . $report['location_lng']; ?></p>
                                <p class="text-sm text-gray-400">Health Status: <?php echo htmlspecialchars($report['health_status'] ?? 'N/A'); ?></p>
                                <a href="report-details.php?id=<?php echo $report['id']; ?>" class="text-green-400 text-sm hover:underline">View Full Details</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-300">No recent updates available.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- 3. Footer -->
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
                <p class="text-gray-300">Email: info@ecotracker.org</p>
                <p class="text-gray-300">Phone: +91 123-456-7890</p>
                <p class="text-gray-300">Address: Eco Street, Green City</p>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Legal</h3>
                <a href="#" class="block text-gray-300 hover:text-green-400">Privacy Policy</a>
                <a href="#" class="block text-gray-300 hover:text-green-400">Terms & Conditions</a>
            </div>
        </div>
        <p class="text-center text-gray-300 mt-8">© 2025 | Made with ❤️ for Ecosystems</p>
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

        // Preview Gallery Images
        function previewSingleImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                const previewDiv = input.nextElementSibling;
                
                reader.onload = function(e) {
                    previewDiv.style.backgroundImage = `url(${e.target.result})`;
                    previewDiv.style.backgroundSize = 'cover';
                    previewDiv.style.backgroundPosition = 'center';
                    previewDiv.classList.remove('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function addGalleryInput() {
            const galleryInputs = document.getElementById('gallery-inputs');
            const inputCount = galleryInputs.children.length;
            
            // Limit to 5 images total
            if (inputCount >= 5) {
                alert('You can only add up to 5 gallery images.');
                return;
            }
            
            const newInput = document.createElement('div');
            newInput.className = 'flex items-center mb-2';
            newInput.innerHTML = `
                <input type="file" name="gallery_images[]" accept="image/*" class="input-field" onchange="previewSingleImage(this)">
                <div class="gallery-preview ml-2 w-12 h-12 rounded hidden"></div>
                <button type="button" class="ml-2 px-2 py-1 bg-red-500 rounded-lg text-sm" onclick="removeGalleryInput(this)">✕</button>
            `;
            
            galleryInputs.appendChild(newInput);
            
            // Disable add button if we've reached the limit
            if (inputCount + 1 >= 5) {
                document.getElementById('add-image-btn').disabled = true;
                document.getElementById('add-image-btn').classList.add('opacity-50');
            }
        }
        
        function removeGalleryInput(button) {
            button.parentElement.remove();
            
            // Enable add button if we're below the limit
            const galleryInputs = document.getElementById('gallery-inputs');
            if (galleryInputs.children.length < 5) {
                document.getElementById('add-image-btn').disabled = false;
                document.getElementById('add-image-btn').classList.remove('opacity-50');
            }
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>