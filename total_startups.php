<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Startup Ecosystem Tracker - Total Startups</title>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body { 
      background: linear-gradient(135deg, #0a0f1a 0%, #1a2a44 100%); 
      font-family: 'Poppins', sans-serif; 
      color: white;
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
    .hero-bg { 
      background: url('https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center/cover;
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
    .nav-btn { 
      transition: transform 0.3s ease, box-shadow 0.3s ease; 
    }
    .nav-btn:hover { 
      transform: scale(1.1); 
      box-shadow: 0 0 20px rgba(34, 197, 94, 0.8); 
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
  </style>
</head>
<body class="text-white relative min-h-screen">
  <!-- Navigation -->
  <nav class="relative z-20 glass p-4 md:p-6 shadow-lg fixed w-full top-0">
    <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
      <h1 class="text-3xl md:text-4xl font-extrabold gradient-text">Startup Ecosystem Tracker</h1>
      <div class="mt-4 md:mt-0 space-x-4 md:space-x-8 text-base md:text-lg">
        <a href="index.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Home</a>
        <a href="reports.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Reports</a>
        <a href="about.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">About us</a>
        <a href="contact.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Contact</a>
        <a href="login.php" class="bg-green-500 px-4 py-2 rounded-full neon-glow nav-btn">Login</a>
        <a href="register.php" class="bg-blue-500 px-4 py-2 rounded-full neon-glow nav-btn">Register</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="relative z-20 min-h-screen flex items-center justify-center pt-24 hero-bg">
    <div class="absolute inset-0 bg-black opacity-50 z-0"></div>
    <div class="text-center animate__animated animate__fadeIn relative z-10">
      <h1 class="text-5xl md:text-7xl font-bold gradient-text mb-6">Track the Pulse of the Startup World</h1>
      <p class="text-lg md:text-2xl text-gray-300 mb-8">From fintech to cleantech — discover thriving startup ecosystems at a glance.</p>
      <div class="space-x-4">
        <a href="#" class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">Explore Startups</a>
        <a href="funding_trends.php" class="bg-transparent border-2 border-green-500 text-green-500 px-6 py-3 rounded-full neon-hover text-lg hover:bg-green-500 hover:text-white">Funding Trends</a>
      </div>
    </div>
  </section>

  <main class="container mx-auto py-20 scroll-section">
    <h2 class="text-4xl font-bold text-center gradient-text mb-12">✨ Total Startups by Industry</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-12">
    <?php
  $startups = [
    ["E-commerce", "1500+", "Flipkart, Amazon India, Nykaa, Meesho", "https://logo.clearbit.com/flipkart.com"],
    ["Fintech", "2000+", "Paytm, Razorpay, PhonePe, CRED", "https://logo.clearbit.com/paytm.com"],
    ["HealthTech", "1200+", "PharmEasy, 1mg, Practo, Cure.fit", "https://logo.clearbit.com/pharmeasy.in"],
    ["EdTech", "800+", "BYJU'S, Unacademy, Vedantu, Toppr", "https://logo.clearbit.com/byjus.com"],
    ["AI & ML", "900+", "Observe.AI, Arya.ai, Mad Street Den", "https://images.unsplash.com/photo-1581091012184-7abef4dc04ea?fit=crop&w=80&h=80"],
    ["SaaS", "1100+", "Freshworks, Zoho, Chargebee, Postman", "https://logo.clearbit.com/freshworks.com"],
    ["Logistics", "600+", "Delhivery, BlackBuck, Shadowfax", "https://logo.clearbit.com/delhivery.com"],
    ["AgriTech", "500+", "Ninjacart, DeHaat, AgroStar", "https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?fit=crop&w=80&h=80"],
    ["Gaming", "700+", "Dream11, MPL, Nazara Technologies", "https://logo.clearbit.com/dream11.com"],
    ["CleanTech", "300+", "Ather Energy, ReNew Power, Log9 Materials", "https://images.unsplash.com/photo-1578070831419-61c1c4cf7bc1?fit=crop&w=80&h=80"]
  ];

        foreach ($startups as $startup) {
          echo "<div class='glass p-6 rounded-xl neon-hover card'>
                  <div class='w-16 h-16 rounded-full overflow-hidden mx-auto mb-4'>
                    <img src='{$startup[3]}' alt='{$startup[0]}' class='w-full h-full object-cover'>
                  </div>
                  <h3 class='text-2xl font-bold text-center mb-2'>{$startup[0]}</h3>
                  <div class='text-center mb-4'>
                    <span class='inline-block bg-green-500/30 text-white px-4 py-1 rounded-full text-sm font-bold'>{$startup[1]}</span>
                  </div>
                  <p class='text-gray-300 text-center text-sm'>{$startup[2]}</p>
                </div>";
        }
      ?>
    </div>

    <div class="glass p-8 rounded-xl neon-hover text-center max-w-2xl mx-auto scroll-section">
      <h3 class="text-3xl font-bold mb-4">Total Startups Tracked</h3>
      <div class="text-5xl font-extrabold gradient-text">9600+</div>
      <p class="text-gray-300 mt-4">Discover the complete startup ecosystem across all industries</p>
      <a href="https://tracxn.com/explore/Startups" class="inline-block mt-6 bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full neon-glow text-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-purple-600">Explore All Startups</a>
    </div>
  </main>

  <!-- Footer -->
  <footer class="relative z-20 glass py-16 scroll-section">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left">
      <div>
        <h3 class="text-xl font-bold mb-4">Quick Links</h3>
        <a href="index.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Home</a>
        <a href="reports.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Reports</a>
        <a href="about.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">About us</a>
        <a href="contact.php" class="neon-hover px-3 py-1 rounded-full hover:bg-green-500/20 transition">Contact</a>
      </div>
      <div>
        <h3 class="text-xl font-bold mb-4">Industries</h3>
        <a href="#" class="block text-gray-300 hover:text-green-400">Fintech</a>
        <a href="#" class="block text-gray-300 hover:text-green-400">EdTech</a>
        <a href="#" class="block text-gray-300 hover:text-green-400">HealthTech</a>
        <a href="#" class="block text-gray-300 hover:text-green-400">E-commerce</a>
      </div>
      <div>
        <h3 class="text-xl font-bold mb-4">Contact Info</h3>
        <p class="text-gray-300">Email: info@startuptracker.com</p>
        <p class="text-gray-300">Phone: +91 987-654-3210</p>
        <p class="text-gray-300">Address: Startup Street, Tech City</p>
      </div>
      <div>
        <h3 class="text-xl font-bold mb-4">Legal</h3>
        <a href="#" class="block text-gray-300 hover:text-green-400">Privacy Policy</a>
        <a href="#" class="block text-gray-300 hover:text-green-400">Terms & Conditions</a>
      </div>
    </div>
    <p class="text-center text-gray-300 mt-8">© 2025 Startup Ecosystem Tracker | Made with ❤️ for Entrepreneurs</p>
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
