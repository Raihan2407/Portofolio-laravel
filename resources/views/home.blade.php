@extends('layouts.app')

@section('title', 'Home - Raihan Darma Putra')

@section('content')

<!-- Hero Section -->
<section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Text Content -->
            <div class="space-y-6 animate-fade-in">
                <div class="inline-block">
                    <span class="px-4 py-2 bg-primary/10 text-primary rounded-full text-sm font-medium">
                        👋 Welcome to my portfolio
                    </span>
                </div>
                
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-display font-bold leading-tight">
                    Hi, I'm <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Raihan</span>
                </h1>
                
                <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300">
                    Web Developer & UI/UX Designer
                </p>
                
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-xl">
                    Mahasiswa Teknik Informatika Semester 3 di Universitas Maritim Raja Ali Haji. 
                    Passionate dalam menciptakan web experience yang beautiful dan functional.
                </p>
                
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('portfolio') }}" class="btn-primary">
                        <i class="fas fa-briefcase mr-2"></i>
                        View My Work
                    </a>
                    <a href="/cv/CV_Raihan_Darma_Putra.pdf" download class="btn-secondary">
                        <i class="fas fa-download mr-2"></i>
                        Download CV
                    </a>
                </div>
                
                <!-- Social Links -->
                <div class="flex items-center space-x-6 pt-4">
                    <a href="https://github.com/raihandarmaputra" target="_blank" class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">
                        <i class="fab fa-github text-2xl"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/raihandarmaputra" target="_blank" class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">
                        <i class="fab fa-linkedin-in text-2xl"></i>
                    </a>
                    <a href="https://instagram.com/raihandarmaputra" target="_blank" class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">
                        <i class="fab fa-instagram text-2xl"></i>
                    </a>
                </div>
            </div>
            
            <!-- Hero Image/Animation -->
            <div class="relative">
                <div class="relative z-10">
                    <img src="{{ asset('images/profile.jpg') }}" alt="Raihan" class="w-full h-full object-cover">                        <!-- Placeholder for profile photo -->
                        <div class="w-full h-full flex items-center justify-center text-white">
                            <i class="fas fa-user text-9xl opacity-50"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Elements -->
                <div class="absolute top-10 right-10 w-20 h-20 bg-primary/20 rounded-full animate-bounce"></div>
                <div class="absolute bottom-10 left-10 w-16 h-16 bg-secondary/20 rounded-full animate-pulse"></div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-gray-100 dark:bg-dark-card/50">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="space-y-2">
                <h3 class="text-4xl font-bold text-primary">3+</h3>
                <p class="text-gray-600 dark:text-gray-400">Semester</p>
            </div>
            <div class="space-y-2">
                <h3 class="text-4xl font-bold text-primary">10+</h3>
                <p class="text-gray-600 dark:text-gray-400">Projects</p>
            </div>
            <div class="space-y-2">
                <h3 class="text-4xl font-bold text-primary">6+</h3>
                <p class="text-gray-600 dark:text-gray-400">Skills</p>
            </div>
            <div class="space-y-2">
                <h3 class="text-4xl font-bold text-primary">100%</h3>
                <p class="text-gray-600 dark:text-gray-400">Dedication</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects -->
<section class="py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                Featured <span class="text-primary">Projects</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Beberapa project yang telah saya kerjakan
            </p>
        </div>
        
        @if($featuredProjects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredProjects as $project)
                    <div class="project-card group">
                        <div class="relative overflow-hidden rounded-t-xl h-48 bg-gradient-to-br from-primary/20 to-secondary/20">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-image text-6xl text-gray-400"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        
                        <div class="p-6 space-y-4">
                            <span class="inline-block px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-medium">
                                {{ ucfirst($project->category) }}
                            </span>
                            
                            <h3 class="text-xl font-bold group-hover:text-primary transition-colors">
                                {{ $project->title }}
                            </h3>
                            
                            <p class="text-gray-600 dark:text-gray-400 line-clamp-2">
                                {{ $project->description }}
                            </p>
                            
                            @if($project->technologies)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($project->technologies as $tech)
                                        <span class="px-2 py-1 bg-gray-100 dark:bg-dark-bg rounded text-xs">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                            
                            <div class="flex space-x-4 pt-4">
                                @if($project->demo_url)
                                    <a href="{{ $project->demo_url }}" target="_blank" class="text-primary hover:underline text-sm">
                                        <i class="fas fa-external-link-alt mr-1"></i> Live Demo
                                    </a>
                                @endif
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" class="text-gray-600 dark:text-gray-400 hover:text-primary text-sm">
                                        <i class="fab fa-github mr-1"></i> GitHub
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('portfolio') }}" class="btn-primary">
                    View All Projects <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-folder-open text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400">Projects akan segera ditambahkan!</p>
            </div>
        @endif
    </div>
</section>

<!-- Skills Preview -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-100 dark:bg-dark-card/50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-display font-bold mb-4">
                My <span class="text-primary">Skills</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400">
                Technologies and tools I work with
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <div class="skill-icon-card">
                <i class="fab fa-html5 text-5xl text-orange-500"></i>
                <span class="mt-3 font-medium">HTML</span>
            </div>
            <div class="skill-icon-card">
                <i class="fab fa-css3-alt text-5xl text-blue-500"></i>
                <span class="mt-3 font-medium">CSS</span>
            </div>
            <div class="skill-icon-card">
                <i class="fab fa-js text-5xl text-yellow-400"></i>
                <span class="mt-3 font-medium">JavaScript</span>
            </div>
            <div class="skill-icon-card">
                <i class="fab fa-python text-5xl text-blue-600"></i>
                <span class="mt-3 font-medium">Python</span>
            </div>
            <div class="skill-icon-card">
                <i class="fab fa-java text-5xl text-red-600"></i>
                <span class="mt-3 font-medium">Java</span>
            </div>
            <div class="skill-icon-card">
                <i class="fas fa-code text-5xl text-purple-500"></i>
                <span class="mt-3 font-medium">C/C++</span>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('skills') }}" class="btn-secondary">
                View All Skills <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto text-center">
        <div class="bg-gradient-to-r from-primary to-secondary rounded-3xl p-12 text-white">
            <h2 class="text-3xl md:text-4xl font-display font-bold mb-4">
                Let's Work Together!
            </h2>
            <p class="text-xl mb-8 opacity-90">
                Punya project atau ide menarik? Mari diskusikan bersama!
            </p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-primary rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                Get In Touch <i class="fas fa-paper-plane ml-2"></i>
            </a>
        </div>
    </div>
</section>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fade-in 0.8s ease-out;
    }
    
    .btn-primary {
        @apply inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary to-secondary text-white rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300;
    }
    
    .btn-secondary {
        @apply inline-flex items-center px-6 py-3 bg-white dark:bg-dark-card border-2 border-primary text-primary rounded-lg font-semibold hover:bg-primary hover:text-white transition-all duration-300;
    }
    
    .project-card {
        @apply bg-white dark:bg-dark-card rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-dark-border;
    }
    
    .skill-icon-card {
        @apply flex flex-col items-center justify-center p-6 bg-white dark:bg-dark-card rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 border border-gray-200 dark:border-dark-border;
    }
</style>

@endsection