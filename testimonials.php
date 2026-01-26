<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials - Portfolio</title>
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
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-[#161b22] border-b border-[#30363d] z-50">
        <div class="container mx-auto px-6 py-4">
            <ul class="flex justify-center space-x-8 text-sm">
                <li><a href="index.php" class="text-[#8b949e] hover:text-white transition-colors">Home</a></li>
                <li><a href="case-studies.php" class="text-[#8b949e] hover:text-white transition-colors">Case Studies</a></li>
                <li><a href="testimonials.php" class="text-white font-semibold hover:text-[#58a6ff] transition-colors">Testimonials</a></li>
                <li><a href="recent-work.php" class="text-[#8b949e] hover:text-white transition-colors">Recent work</a></li>
                <li><a href="contact.php" class="text-[#8b949e] hover:text-white transition-colors">Get In Touch</a></li>
            </ul>
        </div>
    </nav>

    <!-- Testimonials Section -->
    <section class="pt-32 pb-20">
        <div class="container mx-auto px-6 max-w-7xl">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">Testimonials</h1>
                <p class="text-gray-400 text-lg max-w-3xl mx-auto">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </p>
            </div>

            <!-- Testimonials Grid -->
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-[#161b22] rounded-lg p-8 border border-[#30363d] hover:border-[#58a6ff] transition-colors">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                            <path d="M14.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                        </svg>
                    </div>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                    <div class="flex items-center">
                        <img src="assets/images/testimonials/client1.jpg" alt="Client" class="w-12 h-12 rounded-full mr-4 object-cover">
                        <div>
                            <h4 class="font-semibold text-white">Client Name</h4>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-[#161b22] rounded-lg p-8 border border-[#30363d] hover:border-[#58a6ff] transition-colors">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                            <path d="M14.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                        </svg>
                    </div>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                    <div class="flex items-center">
                        <img src="assets/images/testimonials/client2.jpg" alt="Client" class="w-12 h-12 rounded-full mr-4 object-cover">
                        <div>
                            <h4 class="font-semibold text-white">Client Name</h4>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-[#161b22] rounded-lg p-8 border border-[#30363d] hover:border-[#58a6ff] transition-colors">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                            <path d="M14.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                        </svg>
                    </div>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                    <div class="flex items-center">
                        <img src="assets/images/testimonials/client3.jpg" alt="Client" class="w-12 h-12 rounded-full mr-4 object-cover">
                        <div>
                            <h4 class="font-semibold text-white">Client Name</h4>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 4 -->
                <div class="bg-[#161b22] rounded-lg p-8 border border-[#30363d] hover:border-[#58a6ff] transition-colors">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                            <path d="M14.5 10c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h3c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2h-3zm0-2h3c2.2 0 4 1.8 4 4v6c0 2.2-1.8 4-4 4h-3c-2.2 0-4-1.8-4-4v-6c0-2.2 1.8-4 4-4z"/>
                        </svg>
                    </div>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                    <div class="flex items-center">
                        <img src="assets/images/testimonials/client4.jpg" alt="Client" class="w-12 h-12 rounded-full mr-4 object-cover">
                        <div>
                            <h4 class="font-semibold text-white">Client Name</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#161b22] border-t border-[#30363d] py-12 mt-20">
        <div class="container mx-auto px-6 text-center">
            <p class="text-[#8b949e]">&copy; 2025 Your Name. Tous droits réservés.</p>
        </div>
    </footer>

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
