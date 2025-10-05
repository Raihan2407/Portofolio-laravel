<footer class="bg-white dark:bg-dark-card border-t border-gray-200 dark:border-dark-border mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl">R</span>
                    </div>
                    <span class="font-display font-bold text-xl">Raihan Darma Putra</span>
                </div>
                <p class="text-gray-600 dark:text-gray-400 mb-4 max-w-md">
                    Mahasiswa Teknik Informatika yang passionate dalam Web Development dan UI/UX Design. 
                    Selalu bersemangat untuk belajar teknologi baru dan menciptakan solusi digital yang inovatif.
                </p>
                <div class="flex space-x-4">
                    <a href="https://github.com/raihandarmaputra" target="_blank" class="social-link">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/raihandarmaputra" target="_blank" class="social-link">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://instagram.com/raihandarmaputra" target="_blank" class="social-link">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h3 class="font-semibold text-lg mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
                    <li><a href="{{ route('about') }}" class="footer-link">About</a></li>
                    <li><a href="{{ route('portfolio') }}" class="footer-link">Portfolio</a></li>
                    <li><a href="{{ route('skills') }}" class="footer-link">Skills</a></li>
                    <li><a href="{{ route('contact') }}" class="footer-link">Contact</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h3 class="font-semibold text-lg mb-4">Contact</h3>
                <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-envelope"></i>
                        <span class="text-sm">raihan@example.com</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-map-marker-alt"></i>
                        <span class="text-sm">Batam, Kepulauan Riau</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-university"></i>
                        <span class="text-sm">UMRAH</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gray-200 dark:border-dark-border mt-8 pt-8 text-center text-gray-600 dark:text-gray-400 text-sm">
            <p>&copy; {{ date('Y') }} Raihan Darma Putra. Built with <i class="fas fa-heart text-red-500"></i> using Laravel & Tailwind CSS.</p>
        </div>
    </div>
</footer>

<style>
    .social-link {
        @apply w-10 h-10 rounded-full bg-gray-100 dark:bg-dark-bg flex items-center justify-center hover:bg-gradient-to-br hover:from-primary hover:to-secondary hover:text-white transition-all duration-300 transform hover:scale-110;
    }
    
    .footer-link {
        @apply text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-colors;
    }
</style>