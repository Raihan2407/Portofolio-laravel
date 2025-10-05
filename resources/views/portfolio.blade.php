@extends('layouts.app')

@section('title', 'Portfolio - Raihan Darma Putra')

@section('content')

<!-- Hero Section -->
<section class="pt-32 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-5xl md:text-6xl font-display font-bold mb-4">
            My <span class="text-primary">Portfolio</span>
        </h1>
        <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Kumpulan project dan karya yang telah saya kerjakan
        </p>
    </div>
</section>

<!-- Filter Section -->
<section class="pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('portfolio', ['category' => 'all']) }}" 
               class="filter-btn {{ $category == 'all' ? 'active' : '' }}">
                <i class="fas fa-th mr-2"></i> All
            </a>
            <a href="{{ route('portfolio', ['category' => 'web']) }}" 
               class="filter-btn {{ $category == 'web' ? 'active' : '' }}">
                <i class="fas fa-globe mr-2"></i> Web Development
            </a>
            <a href="{{ route('portfolio', ['category' => 'ui-ux']) }}" 
               class="filter-btn {{ $category == 'ui-ux' ? 'active' : '' }}">
                <i class="fas fa-palette mr-2"></i> UI/UX Design
            </a>
            <a href="{{ route('portfolio', ['category' => 'mobile']) }}" 
               class="filter-btn {{ $category == 'mobile' ? 'active' : '' }}">
                <i class="fas fa-mobile-alt mr-2"></i> Mobile App
            </a>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <div class="project-card group">
                        <div class="p-6 space-y-4">
                            <h3 class="text-2xl font-bold group-hover:text-primary transition-colors">
                                {{ $project->title }}
                            </h3>
                            
                            <p class="text-gray-600 dark:text-gray-400 line-clamp-3">
                                {{ $project->description }}
                            </p>
                            
                            @if($project->technologies)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($project->technologies as $tech)
                                        <span class="px-3 py-1 bg-gray-100 dark:bg-dark-bg rounded-full text-xs font-medium text-gray-700 dark:text-gray-300">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                            
                            <div class="flex space-x-4 pt-4 border-t border-gray-200 dark:border-dark-border">
                                @if($project->demo_url)
                                    <a href="{{ $project->demo_url }}" 
                                       target="_blank" 
                                       class="flex-1 text-center py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors text-sm font-semibold">
                                        <i class="fas fa-external-link-alt mr-1"></i> Demo
                                    </a>
                                @endif
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" 
                                       target="_blank" 
                                       class="flex-1 text-center py-2 bg-gray-800 dark:bg-gray-700 text-white rounded-lg hover:bg-gray-700 dark:hover:bg-gray-600 transition-colors text-sm font-semibold">
                                        <i class="fab fa-github mr-1"></i> Code
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <div class="w-32 h-32 bg-gray-100 dark:bg-dark-card rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-folder-open text-6xl text-gray-300 dark:text-gray-600"></i>
                </div>
                <h3 class="text-2xl font-bold mb-2">Belum Ada Project</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-8">
                    Project akan segera ditambahkan. Stay tuned!
                </p>
                <a href="{{ route('home') }}" class="btn-primary">
                    <i class="fas fa-home mr-2"></i> Back to Home
                </a>
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
@if($projects->count() > 0)
<section class="pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-gradient-to-r from-primary to-secondary rounded-3xl p-12 text-center text-white">
            <h2 class="text-3xl md:text-4xl font-display font-bold mb-4">
                Tertarik dengan Project Saya?
            </h2>
            <p class="text-xl mb-8 opacity-90">
                Mari diskusikan project Anda selanjutnya!
            </p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-primary rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                Let's Talk <i class="fas fa-comments ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<style>
    .filter-btn {
        @apply px-6 py-3 bg-white dark:bg-dark-card border-2 border-gray-200 dark:border-dark-border rounded-lg font-semibold text-gray-700 dark:text-gray-300 hover:border-primary hover:text-primary transition-all duration-300;
    }
    
    .filter-btn.active {
        @apply bg-gradient-to-r from-primary to-secondary text-white border-transparent;
    }
    
    .project-card {
        @apply bg-white dark:bg-dark-card rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-dark-border transform hover:-translate-y-2;
    }
    
    .btn-primary {
        @apply inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary to-secondary text-white rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300;
    }
</style>

@endsection class="relative overflow-hidden rounded-t-xl h-56 bg-gradient-to-br from-primary/20 to-secondary/20">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-image text-7xl text-gray-400"></i>
                                </div>
                            @endif
                            
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                                <div class="text-white">
                                    <p class="text-sm font-medium mb-2">{{ ucfirst($project->category) }}</p>
                                </div>
                            </div>
                            
                            @if($project->is_featured)
                                <div class="absolute top-4 right-4 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-xs font-bold">
                                    <i class="fas fa-star mr-1"></i> Featured
                                </div>
                            @endif
                        </div>
                        
                        <div