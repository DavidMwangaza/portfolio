<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Studies - Portfolio</title>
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
                <li><a href="index.php" class="text-[#8b949e] hover:text-white transition-colors">Home</a></li>
                <li><a href="case-studies.php" class="text-white font-semibold hover:text-[#58a6ff] transition-colors">Case Studies</a></li>
                <li><a href="testimonials.php" class="text-[#8b949e] hover:text-white transition-colors">Testimonials</a></li>
                <li><a href="recent-work.php" class="text-[#8b949e] hover:text-white transition-colors">Recent work</a></li>
                <li><a href="contact.php" class="text-[#8b949e] hover:text-white transition-colors">Get In Touch</a></li>
            </ul>
        </div>
    </nav>

    <!-- Case Studies Section -->
    <section class="pt-32 pb-20">
        <div class="container mx-auto px-6 max-w-6xl">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 text-white">Case Studies</h1>
                <p class="text-[#8b949e] text-lg max-w-3xl mx-auto">
                    Solving user & business problems since last 15+ years. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </p>
            </div>

            <!-- Case Study 1 - Orange/Yellow -->
            <div class="mb-20">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <!-- Left - Image -->
                    <div class="order-2 md:order-1">
                        <div class="bg-[#161b22] border border-[#30363d] rounded-lg p-8 hover:border-[#58a6ff] transition-all">
                            <img src="assets/images/case-studies/work1.jpg" alt="Work case study" class="w-full h-auto rounded-lg">
                        </div>
                    </div>
                    
                    <!-- Right - Content -->
                    <div class="order-1 md:order-2 space-y-4">
                        <span class="inline-block text-[#f97316] font-semibold text-sm uppercase tracking-wider">Fintech</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-white">Work name here</h2>
                        <p class="text-[#8b949e] leading-relaxed">
                            Labore et dolore magna aliqua. sed do eiusmod tempor incididunt ut labore et dolore magna.
                        </p>
                        <div>
                            <a href="#" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-6 py-3 rounded-md border border-[#2ea043] transition-colors">
                                View case study <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Case Study 2 - Blue -->
            <div class="mb-20">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <!-- Left - Content -->
                    <div class="space-y-4">
                        <span class="inline-block text-[#58a6ff] font-semibold text-sm uppercase tracking-wider">EdTech</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-white">Work name here</h2>
                        <p class="text-[#8b949e] leading-relaxed">
                            Labore et dolore magna aliqua. sed do eiusmod tempor incididunt ut labore et dolore magna.
                        </p>
                        <div>
                            <a href="#" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-6 py-3 rounded-md border border-[#2ea043] transition-colors">
                                View case study
                            </a>
                        </div>
                    </div>

                    <!-- Right - Image -->
                    <div>
                        <div class="bg-[#161b22] border border-[#30363d] rounded-lg p-8 hover:border-[#58a6ff] transition-all">
                            <img src="assets/images/case-studies/work2.jpg" alt="Work case study" class="w-full h-auto rounded-lg">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Case Study 3 - Green -->
            <div class="mb-20">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <!-- Left - Image -->
                    <div class="order-2 md:order-1">
                        <div class="bg-[#161b22] border border-[#30363d] rounded-lg p-8 hover:border-[#58a6ff] transition-all">
                            <img src="assets/images/case-studies/work3.jpg" alt="Work case study" class="w-full h-auto rounded-lg">
                        </div>
                    </div>
                    
                    <!-- Right - Content -->
                    <div class="order-1 md:order-2 space-y-4">
                        <span class="inline-block text-[#3fb950] font-semibold text-sm uppercase tracking-wider">Pharma</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-white">Work name here</h2>
                        <p class="text-[#8b949e] leading-relaxed">
                            Labore et dolore magna aliqua. sed do eiusmod tempor incididunt ut labore et dolore magna.
                        </p>
                        <div>
                            <a href="#" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-6 py-3 rounded-md border border-[#2ea043] transition-colors">
                                View case study
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#161b22] border-t border-[#30363d] py-12">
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
