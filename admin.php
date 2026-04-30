<?php
session_start();
include 'dbconnection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_sql = "SELECT username, role FROM users WHERE id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$username = htmlspecialchars($user['username']);

if ($user['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Handle user management
if (isset($_POST['delete_user'])) {
    $target_user_id = $_POST['user_id'];
    $delete_sql = "DELETE FROM users WHERE id = ? AND id != ?"; // Prevent admin from deleting self
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("ii", $target_user_id, $user_id);
    $stmt->execute();
}

// Fetch all users
$users_sql = "SELECT id, username, role FROM users ORDER BY id ASC";
$users_result = $conn->query($users_sql);

// Fetch pending users
$pending_sql = "SELECT id, username, email, role, first_name, last_name FROM users WHERE approved = 0"; //   table to users
$pending_result = $conn->query($pending_sql);

// Fetch reports
$reports_sql = "SELECT id, user_id, ecosystem_type, description, location_lat, location_lng, status FROM ecosystem_reports"; //   to ecosystem_reports with specific columns
$reports_result = $conn->query($reports_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Ecosystem Tracker Dashboard</title> <!--   title -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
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
    </style>
</head>
<body class="text-white relative min-h-screen">
    <!-- Background Video -->
    <video autoplay muted loop class="absolute top-0 left-0 w-full h-full object-cover z-0 video-bg" id="bgVideo">
        <source src="video.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-black opacity-60 z-2"></div>

    <!-- Particle Container -->
    <div id="particles"></div>

    <!-- Cursor Glow -->
    <div class="cursor-glow hidden md:block" id="cursorGlow"></div>

    <!-- Navbar -->
    <nav class="relative z-20 glass p-4 md:p-6 shadow-lg fixed w-full top-0">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
            <h1 class="text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-green-400 via-blue-500 to-purple-600 bg-clip-text text-transparent animate__animated animate__pulse animate__infinite">Ecosystem Tracker Admin Panel</h1> <!--   text -->
            <div class="mt-4 md:mt-0 space-x-4 md:space-x-8 text-base md:text-lg">
                <a href="index.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Home</a> <!--   index.html to index.php -->
                <a href="logout.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Admin Panel Section -->
    <main class="relative z-20 container mx-auto pt-24 pb-20">
        <!-- Pending Users -->
        <section class="glass p-6 md:p-10 rounded-xl mb-10">
            <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent mb-6 md:mb-8">Pending Ecosystem User Registrations</h2> <!--   text -->
            <?php if ($pending_result->num_rows > 0): ?>
                <div class="space-y-4">
                    <?php while ($row = $pending_result->fetch_assoc()): ?>
                        <div class="glass p-4 rounded-lg flex justify-between items-center">
                            <div>
                                <p class="text-lg md:text-xl"><span class="font-bold">Username:</span> <?php echo htmlspecialchars($row["username"]); ?></p>
                                <p class="text-sm md:text-base"><span class="font-bold">Email:</span> <?php echo htmlspecialchars($row["email"]); ?></p>
                                <p class="text-sm md:text-base"><span class="font-bold">Name:</span> <?php echo htmlspecialchars($row["first_name"] . " " . $row["last_name"]); ?></p>
                                <p class="text-sm md:text-base"><span class="font-bold">Role:</span> <?php echo ucfirst(htmlspecialchars($row["role"])); ?></p>
                            </div>
                            <div class="space-x-4">
                                <form action="process.php" method="POST" class="inline">
                                    <input type="hidden" name="user_id" value="<?php echo $row["id"]; ?>">
                                    <button type="submit" name="approve" class="bg-green-500 text-white p-2 rounded-full neon-glow hover:bg-green-600 transition">Approve</button>
                                </form>
                                <form action="process.php" method="POST" class="inline">
                                    <input type="hidden" name="user_id" value="<?php echo $row["id"]; ?>">
                                    <button type="submit" name="reject" class="bg-red-500 text-white p-2 rounded-full neon-glow hover:bg-red-600 transition">Reject</button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-lg md:text-xl text-gray-300">No pending registrations.</p>
            <?php endif; ?>
        </section>

        <!-- Remove Fake Users -->
        <section class="glass p-6 md:p-10 rounded-xl mb-10">
            <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent mb-6 md:mb-8">Manage Ecosystem Users</h2> <!--   text -->
            <?php if ($users_result->num_rows > 0): ?>
                <div class="space-y-4">
                    <?php while ($row = $users_result->fetch_assoc()): ?>
                        <div class="glass p-4 rounded-lg flex justify-between items-center">
                            <div>
                                <p class="text-lg md:text-xl"><span class="font-bold">Username:</span> <?php echo htmlspecialchars($row["username"]); ?></p>
                                <p class="text-sm md:text-base"><span class="font-bold">Role:</span> <?php echo ucfirst(htmlspecialchars($row["role"])); ?></p>
                            </div>
                            <form action="process.php" method="POST" class="inline">
                                <input type="hidden" name="user_id" value="<?php echo $row["id"]; ?>">
                                <button type="submit" name="delete" class="bg-red-500 text-white p-2 rounded-full neon-glow hover:bg-red-600 transition">Delete</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-lg md:text-xl text-gray-300">No approved users found.</p>
            <?php endif; ?>
        </section>

        <!-- Reports Overview -->
        <section class="glass p-6 md:p-10 rounded-xl">
            <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent mb-6 md:mb-8">Ecosystem Reports Overview</h2> <!--   text -->
            <?php if ($reports_result->num_rows > 0): ?>
                <div class="space-y-4">
                    <?php while ($report = $reports_result->fetch_assoc()): ?>
                        <div class="glass p-4 rounded-lg flex justify-between items-center">
                            <div>
                                <p class="text-lg md:text-xl"><span class="font-bold">Ecosystem Type:</span> <?php echo htmlspecialchars($report["ecosystem_type"]); ?></p>
                                <p class="text-sm md:text-base"><span class="font-bold">Description:</span> <?php echo htmlspecialchars($report["description"]); ?></p>
                                <p class="text-sm md:text-base"><span class="font-bold">Location:</span> <?php echo $report["location_lat"] . ", " . $report["location_lng"]; ?></p>
                                <p class="text-sm md:text-base"><span class="font-bold">Status:</span> <?php echo ucfirst(htmlspecialchars($report["status"])); ?></p>
                            </div>
                            <div class="space-x-4">
                                <?php if ($report["status"] == "pending"): ?>
                                    <form action="process.php" method="POST" class="inline">
                                        <input type="hidden" name="report_id" value="<?php echo $report["id"]; ?>">
                                        <button type="submit" name="approve_report" class="bg-green-500 text-white p-2 rounded-full neon-glow hover:bg-green-600 transition">Approve</button>
                                    </form>
                                    <form action="process.php" method="POST" class="inline">
                                        <input type="hidden" name="report_id" value="<?php echo $report["id"]; ?>">
                                        <button type="submit" name="reject_report" class="bg-red-500 text-white p-2 rounded-full neon-glow hover:bg-red-600 transition">Reject</button>
                                    </form>
                                <?php endif; ?>
                                <form action="process.php" method="POST" class="inline">
                                    <input type="hidden" name="report_id" value="<?php echo $report["id"]; ?>">
                                    <button type="submit" name="delete_report" class="bg-red-500 text-white p-2 rounded-full neon-glow hover:bg-red-600 transition">Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-lg md:text-xl text-gray-300">No reports available.</p>
            <?php endif; ?>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-20 glass py-10 md:py-16">
        <div class="container mx-auto text-center">
            <h3 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-green-400 via-blue-500 to-purple-600 bg-clip-text text-transparent mb-4 md:mb-6">Ecosystem Tracker Dashboard</h3> <!--   text -->
            <p class="text-sm md:text-base text-gray-300">© 2025 | All Rights Reserved</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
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
    </script>
</body>
</html>

<?php $conn->close(); ?>