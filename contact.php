<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get In Touch - Portfolio</title>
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
                <li><a href="recent-work.php" class="text-[#8b949e] hover:text-white transition-colors">Recent work</a></li>
                <li><a href="contact.php" class="text-white font-semibold hover:text-[#58a6ff] transition-colors">Get In Touch</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contact Section -->
    <section class="min-h-screen flex items-center pt-32 pb-20">
        <div class="container mx-auto px-6 max-w-2xl">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 text-white">Get In Touch</h1>
                <p class="text-[#8b949e] text-lg">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </p>
            </div>

            <!-- Contact Form -->
            <form action="send-email.php" method="POST" class="space-y-6">
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold mb-2 text-white">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Please enter your email"
                        required
                        class="w-full px-4 py-3 rounded-md bg-[#0d1117] border border-[#30363d] text-white placeholder-[#8b949e] focus:outline-none focus:ring-2 focus:ring-[#58a6ff] focus:border-transparent"
                    >
                </div>

                <!-- Mobile Field -->
                <div>
                    <label for="mobile" class="block text-sm font-semibold mb-2 text-white">Mobile</label>
                    <input 
                        type="tel" 
                        id="mobile" 
                        name="mobile" 
                        placeholder="Enter mobile"
                        required
                        class="w-full px-4 py-3 rounded-md bg-[#0d1117] border border-[#30363d] text-white placeholder-[#8b949e] focus:outline-none focus:ring-2 focus:ring-[#58a6ff] focus:border-transparent"
                    >
                </div>

                <!-- Message Field -->
                <div>
                    <label for="message" class="block text-sm font-semibold mb-2 text-white">Message</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="6"
                        placeholder="Enter your message"
                        required
                        class="w-full px-4 py-3 rounded-md bg-[#0d1117] border border-[#30363d] text-white placeholder-[#8b949e] focus:outline-none focus:ring-2 focus:ring-[#58a6ff] focus:border-transparent resize-none"
                    ></textarea>
                </div>

                <!-- Submit Button -->
                <div>
                    <button 
                        type="submit"
                        class="w-full bg-[#238636] hover:bg-[#2ea043] text-white font-semibold px-8 py-4 rounded-md border border-[#2ea043] transition-colors"
                    >
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#161b22] border-t border-[#30363d] py-8">
        <div class="container mx-auto px-6 text-center">
            <p class="text-[#8b949e]">&copy; 2025 Your Name. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        // Form submission handling
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            
            // Here you would typically send the data to your server
            // For now, we'll just show a success message
            alert('Merci pour votre message ! Nous vous répondrons bientôt.');
            
            // Reset form
            this.reset();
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
