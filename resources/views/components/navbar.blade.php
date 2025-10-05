<nav class="fixed w-full top-0 z-50 bg-white/80 dark:bg-dark-bg/80 backdrop-blur-md border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-white font-bold text-xl">R</span>
                </div>
                <span class="font-display font-bold text-xl hidden sm:block">Raihan<span class="text-primary">.</span></span>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('portfolio') }}" class="nav-link {{ request()->routeIs('portfolio*') ? 'active' : '' }}">Portfolio</a>
                <a href="{{ route('skills') }}" class="nav-link {{ request()->routeIs('skills') ? 'active' : '' }}">Skills</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                
                <!-- Dark Mode Toggle -->
                <button id="darkModeToggle" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-card transition-colors">
                    <i class="fas fa-moon dark:hidden"></i>
                    <i class="fas fa-sun hidden dark:inline"></i>
                </button>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn" class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-card">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white dark:bg-dark-card border-t border-gray-200 dark:border-dark-border">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-bg">Home</a>
            <a href="{{ route('about') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-bg">About</a>
            <a href="{{ route('portfolio') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-bg">Portfolio</a>
            <a href="{{ route('skills') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-bg">Skills</a>
            <a href="{{ route('contact') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-bg">Contact</a>
            <button id="darkModeToggle" class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-bg">
                <i class="fas fa-moon dark:hidden mr-2"></i>
                <i class="fas fa-sun hidden dark:inline mr-2"></i>
                <span class="dark:hidden">Dark Mode</span>
                <span class="hidden dark:inline">Light Mode</span>
            </button>
        </div>
    </div>
</nav>

<style>
    .nav-link {
        @apply text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors font-medium relative;
    }
    
    .nav-link.active {
        @apply text-primary;
    }
    
    .nav-link.active::after {
        content: '';
        @apply absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-primary to-secondary;
    }
</style>