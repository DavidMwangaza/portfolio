<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Name Here - Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Helvetica', 'Arial', 'sans-serif'],
                        mono: ['SFMono-Regular', 'Consolas', 'Liberation Mono', 'Menlo', 'monospace'],
                    },
                    colors: {
                        github: {
                            bg: '#0d1117',
                            secondary: '#161b22',
                            border: '#30363d',
                            text: '#c9d1d9',
                            link: '#58a6ff',
                            green: '#238636',
                            'green-hover': '#2ea043',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif;
            background-color: #0d1117;
            color: #c9d1d9;
        }
        p {
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            color: #8b949e;
        }
        a {
            color: #58a6ff;
        }
        a:hover {
            color: #79c0ff;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-[#161b22] border-b border-[#30363d] z-50">
        <div class="container mx-auto px-6 py-4">
            <ul class="flex justify-center space-x-8 text-sm">
                <li><a href="index.php" class="text-white font-semibold hover:text-[#58a6ff] transition-colors">Home</a></li>
                <li><a href="case-studies.php" class="text-[#8b949e] hover:text-white transition-colors">Case Studies</a></li>
                <li><a href="testimonials.php" class="text-[#8b949e] hover:text-white transition-colors">Testimonials</a></li>
                <li><a href="recent-work.php" class="text-[#8b949e] hover:text-white transition-colors">Recent work</a></li>
                <li><a href="contact.php" class="text-[#8b949e] hover:text-white transition-colors">Get In Touch</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center pt-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Column - Text Content -->
                <div class="space-y-6">
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight">
                        Your Name Here
                    </h1>
                    <p class="text-gray-400 text-lg max-w-md leading-relaxed">
                        Intro text: Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                    <div>
                        <a href="contact.php" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-8 py-4 rounded-md transition-colors border border-[#2ea043]">
                            Let's get started
                        </a>
                    </div>
                </div>

                <!-- Right Column - Profile Image -->
                <div class="flex justify-center lg:justify-end">
                    <div class="w-80 h-80 lg:w-96 lg:h-96 rounded-full overflow-hidden bg-[#161b22] border-4 border-[#30363d]">
                        <img src="assets/images/photo.jpg" alt="Your Name" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Worked With Section -->
            <div class="mt-32">
                <h3 class="text-[#8b949e] text-sm uppercase tracking-wider mb-8">Worked with</h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-8 items-center">
                    <div class="flex justify-center p-4 bg-[#161b22] rounded-lg border border-[#30363d] hover:border-[#58a6ff] transition-all">
                        <img src="assets/images/logos/clickup.png" alt="ClickUp" class="h-8 opacity-70 hover:opacity-100 transition-all">
                    </div>
                    <div class="flex justify-center p-4 bg-[#161b22] rounded-lg border border-[#30363d] hover:border-[#58a6ff] transition-all">
                        <img src="assets/images/logos/dropbox.png" alt="Dropbox" class="h-8 opacity-70 hover:opacity-100 transition-all">
                    </div>
                    <div class="flex justify-center p-4 bg-[#161b22] rounded-lg border border-[#30363d] hover:border-[#58a6ff] transition-all">
                        <img src="assets/images/logos/paychex.png" alt="Paychex" class="h-8 opacity-70 hover:opacity-100 transition-all">
                    </div>
                    <div class="flex justify-center p-4 bg-[#161b22] rounded-lg border border-[#30363d] hover:border-[#58a6ff] transition-all">
                        <img src="assets/images/logos/elastic.png" alt="Elastic" class="h-8 opacity-70 hover:opacity-100 transition-all">
                    </div>
                    <div class="flex justify-center p-4 bg-[#161b22] rounded-lg border border-[#30363d] hover:border-[#58a6ff] transition-all">
                        <img src="assets/images/logos/stripe.png" alt="Stripe" class="h-8 opacity-70 hover:opacity-100 transition-all">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media Icons (Top Right) -->
    <div class="fixed top-6 right-6 flex space-x-4 text-[#8b949e]">
        <a href="#" class="hover:text-[#58a6ff] transition-colors">
            <i class="fab fa-linkedin text-xl"></i>
        </a>
        <a href="#" class="hover:text-[#58a6ff] transition-colors">
            <i class="fab fa-behance text-xl"></i>
        </a>
        <a href="#" class="hover:text-[#58a6ff] transition-colors">
            <i class="fab fa-twitter text-xl"></i>
        </a>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
