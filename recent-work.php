<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recent Work - Portfolio</title>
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
                <li><a href="testimonials.php" class="text-[#8b949e] hover:text-white transition-colors">Testimonials</a></li>
                <li><a href="recent-work.php" class="text-white font-semibold hover:text-[#58a6ff] transition-colors">Recent work</a></li>
                <li><a href="contact.php" class="text-[#8b949e] hover:text-white transition-colors">Get In Touch</a></li>
            </ul>
        </div>
    </nav>

    <!-- Recent Work Section -->
    <section class="pt-32 pb-20">
        <div class="container mx-auto px-6 max-w-7xl">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">Recent Work</h1>
                <p class="text-gray-500 text-lg max-w-3xl mx-auto">
                    Solving user & business problems since last 15+ years.<br>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </p>
            </div>

            <!-- Gallery with Navigation -->
            <div class="relative">
                <!-- Left Arrow -->
                <button id="prevBtn" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 md:-translate-x-12 z-10 w-12 h-12 rounded-full border-2 border-gray-300 bg-white hover:bg-gray-100 transition-all flex items-center justify-center">
                    <i class="fas fa-chevron-left text-gray-600"></i>
                </button>

                <!-- Gallery Container -->
                <div class="overflow-hidden">
                    <div id="gallery" class="flex transition-transform duration-500 ease-in-out">
                        <!-- Work Item 1 -->
                        <div class="min-w-full md:min-w-[50%] px-4">
                            <div class="bg-[#161b22] border border-[#30363d] rounded-lg overflow-hidden hover:border-[#58a6ff] transition-all">
                                <div class="h-80 bg-[#0d1117] overflow-hidden">
                                    <img src="assets/images/recent-work/work1.jpg" alt="Work 1" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-8">
                                    <h3 class="text-2xl font-bold mb-4 text-white">Work name here</h3>
                                    <p class="text-[#8b949e] mb-6">
                                        Labore et dolore magna aliqua. sed do eiusmod tempor incididunt ut labore et dolore magna.
                                    </p>
                                    <a href="#" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-6 py-3 rounded-md border border-[#2ea043] transition-colors">
                                        Know more <i class="fas fa-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Work Item 2 -->
                        <div class="min-w-full md:min-w-[50%] px-4">
                            <div class="bg-[#161b22] border border-[#30363d] rounded-lg overflow-hidden hover:border-[#58a6ff] transition-all">
                                <div class="h-80 bg-[#0d1117] overflow-hidden">
                                    <img src="assets/images/recent-work/work2.jpg" alt="Work 2" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-8">
                                    <h3 class="text-2xl font-bold mb-4 text-white">Work name here</h3>
                                    <p class="text-[#8b949e] mb-6">
                                        Rempor incididunt ut labore et dolore magna aliqua. sed do eiusmod tempor incididunt u
                                    </p>
                                    <a href="#" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-6 py-3 rounded-md border border-[#2ea043] transition-colors">
                                        Know more
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Work Item 3 -->
                        <div class="min-w-full md:min-w-[50%] px-4">
                            <div class="bg-[#161b22] border border-[#30363d] rounded-lg overflow-hidden hover:border-[#58a6ff] transition-all">
                                <div class="h-80 bg-[#0d1117] overflow-hidden">
                                    <img src="assets/images/recent-work/work3.jpg" alt="Work 3" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-8">
                                    <h3 class="text-2xl font-bold mb-4 text-white">Work name here</h3>
                                    <p class="text-[#8b949e] mb-6">
                                        Labore et dolore magna aliqua. sed do eiusmod tempor incididunt ut labore et dolore magna.
                                    </p>
                                    <a href="#" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-6 py-3 rounded-md border border-[#2ea043] transition-colors">
                                        Know more
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Work Item 4 -->
                        <div class="min-w-full md:min-w-[50%] px-4">
                            <div class="bg-[#161b22] border border-[#30363d] rounded-lg overflow-hidden hover:border-[#58a6ff] transition-all">
                                <div class="h-80 bg-[#0d1117] overflow-hidden">
                                    <img src="assets/images/recent-work/work4.jpg" alt="Work 4" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-8">
                                    <h3 class="text-2xl font-bold mb-4 text-white">Work name here</h3>
                                    <p class="text-[#8b949e] mb-6">
                                        Labore et dolore magna aliqua. sed do eiusmod tempor incididunt ut labore et dolore magna.
                                    </p>
                                    <a href="#" class="inline-block bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-6 py-3 rounded-md border border-[#2ea043] transition-colors">
                                        Know more
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Arrow -->
                <button id="nextBtn" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 md:translate-x-12 z-10 w-12 h-12 rounded-full border-2 border-gray-300 bg-white hover:bg-gray-100 transition-all flex items-center justify-center">
                    <i class="fas fa-chevron-right text-gray-600"></i>
                </button>
            </div>

            <!-- Dots Navigation -->
            <div class="flex justify-center mt-12 space-x-3">
                <button class="dot w-3 h-3 rounded-full bg-[#238636] transition-all" data-index="0"></button>
                <button class="dot w-3 h-3 rounded-full bg-[#30363d] transition-all" data-index="1"></button>
                <button class="dot w-3 h-3 rounded-full bg-[#30363d] transition-all" data-index="2"></button>
                <button class="dot w-3 h-3 rounded-full bg-[#30363d] transition-all" data-index="3"></button>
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
        const gallery = document.getElementById('gallery');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const dots = document.querySelectorAll('.dot');
        let currentIndex = 0;
        const totalItems = 4;
        const isMobile = window.innerWidth < 768;
        const itemsPerView = isMobile ? 1 : 2;
        const maxIndex = totalItems - itemsPerView;

        function updateGallery() {
            const translateX = -(currentIndex * (100 / itemsPerView));
            gallery.style.transform = `translateX(${translateX}%)`;
            
            // Update dots
            dots.forEach((dot, index) => {
                if (index === currentIndex) {
                    dot.classList.remove('bg-[#30363d]');
                    dot.classList.add('bg-[#238636]');
                } else {
                    dot.classList.remove('bg-[#238636]');
                    dot.classList.add('bg-[#30363d]');
                }
            });
        }

        nextBtn.addEventListener('click', () => {
            if (currentIndex < maxIndex) {
                currentIndex++;
                updateGallery();
            }
        });

        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateGallery();
            }
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                currentIndex = parseInt(dot.getAttribute('data-index'));
                if (currentIndex > maxIndex) currentIndex = maxIndex;
                updateGallery();
            });
        });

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
