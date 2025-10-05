@extends('layouts.app')

@section('title', 'Skills - Raihan Darma Putra')

@section('content')

<!-- Hero Section -->
<section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-display font-bold mb-4">
                My <span class="text-primary">Skills</span>
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Technologies, tools, and frameworks yang saya kuasai
            </p>
        </div>
        
        @if($skills->count() > 0)
            @foreach($skills as $category => $categorySkills)
                <div class="mb-16">
                    <h2 class="text-3xl font-display font-bold mb-8 capitalize flex items-center">
                        @if($category == 'programming')
                            <i class="fas fa-code text-primary mr-3"></i>
                            Programming Languages
                        @elseif($category == 'design')
                            <i class="fas fa-palette text-secondary mr-3"></i>
                            Design Tools
                        @elseif($category == 'tools')
                            <i class="fas fa-tools text-primary mr-3"></i>
                            Development Tools
                        @else
                            <i class="fas fa-star text-primary mr-3"></i>
                            {{ ucfirst($category) }}
                        @endif
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($categorySkills as $skill)
                            <div class="skill-bar-card">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        @if($skill->icon)
                                            <i class="{{ $skill->icon }} text-2xl text-primary"></i>
                                        @endif
                                        <span class="font-semibold text-lg">{{ $skill->name }}</span>
                                    </div>
                                    <span class="text-primary font-bold">{{ $skill->proficiency }}%</span>
                                </div>
                                
                                <div class="w-full bg-gray-200 dark:bg-dark-bg rounded-full h-3 overflow-hidden">
                                    <div class="skill-progress h-full bg-gradient-to-r from-primary to-secondary rounded-full" 
                                         style="width: {{ $skill->proficiency }}%"
                                         data-width="{{ $skill->proficiency }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <!-- Default Skills if database empty -->
            <div class="mb-16">
                <h2 class="text-3xl font-display font-bold mb-8 flex items-center">
                    <i class="fas fa-code text-primary mr-3"></i>
                    Programming Languages
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="skill-bar-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-html5 text-2xl text-orange-500"></i>
                                <span class="font-semibold text-lg">HTML</span>
                            </div>
                            <span class="text-primary font-bold">90%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-bg rounded-full h-3 overflow-hidden">
                            <div class="skill-progress h-full bg-gradient-to-r from-orange-400 to-orange-600 rounded-full" style="width: 90%"></div>
                        </div>
                    </div>
                    
                    <div class="skill-bar-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-css3-alt text-2xl text-blue-500"></i>
                                <span class="font-semibold text-lg">CSS</span>
                            </div>
                            <span class="text-primary font-bold">85%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-bg rounded-full h-3 overflow-hidden">
                            <div class="skill-progress h-full bg-gradient-to-r from-blue-400 to-blue-600 rounded-full" style="width: 85%"></div>
                        </div>
                    </div>
                    
                    <div class="skill-bar-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-python text-2xl text-blue-600"></i>
                                <span class="font-semibold text-lg">Python</span>
                            </div>
                            <span class="text-primary font-bold">80%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-bg rounded-full h-3 overflow-hidden">
                            <div class="skill-progress h-full bg-gradient-to-r from-primary to-secondary rounded-full" style="width: 80%"></div>
                        </div>
                    </div>
                    
                    <div class="skill-bar-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-java text-2xl text-red-600"></i>
                                <span class="font-semibold text-lg">Java</span>
                            </div>
                            <span class="text-primary font-bold">75%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-bg rounded-full h-3 overflow-hidden">
                            <div class="skill-progress h-full bg-gradient-to-r from-red-400 to-red-600 rounded-full" style="width: 75%"></div>
                        </div>
                    </div>
                    
                    <div class="skill-bar-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-copyright text-2xl text-blue-700"></i>
                                <span class="font-semibold text-lg">C/C++</span>
                            </div>
                            <span class="text-primary font-bold">70%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-bg rounded-full h-3 overflow-hidden">
                            <div class="skill-progress h-full bg-gradient-to-r from-blue-500 to-blue-700 rounded-full" style="width: 70%"></div>
                        </div>
                    </div>
                    
                    <div class="skill-bar-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-js text-2xl text-yellow-400"></i>
                                <span class="font-semibold text-lg">JavaScript</span>
                            </div>
                            <span class="text-primary font-bold">80%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-bg rounded-full h-3 overflow-hidden">
                            <div class="skill-progress h-full bg-gradient-to-r from-yellow-300 to-yellow-500 rounded-full" style="width: 80%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        
        <!-- Certifications / Learning -->
        <div class="mt-20">
            <h2 class="text-3xl font-display font-bold mb-8 text-center">
                Currently <span class="text-primary">Learning</span>
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <div class="learning-card">
                    <i class="fab fa-laravel text-5xl text-red-500 mb-3"></i>
                    <span class="font-medium">Laravel</span>
                </div>
                <div class="learning-card">
                    <i class="fab fa-react text-5xl text-blue-400 mb-3"></i>
                    <span class="font-medium">React</span>
                </div>
                <div class="learning-card">
                    <i class="fab fa-vuejs text-5xl text-green-500 mb-3"></i>
                    <span class="font-medium">Vue.js</span>
                </div>
                <div class="learning-card">
                    <i class="fab fa-node text-5xl text-green-600 mb-3"></i>
                    <span class="font-medium">Node.js</span>
                </div>
                <div class="learning-card">
                    <i class="fab fa-figma text-5xl text-purple-500 mb-3"></i>
                    <span class="font-medium">Figma</span>
                </div>
                <div class="learning-card">
                    <i class="fas fa-database text-5xl text-blue-600 mb-3"></i>
                    <span class="font-medium">MySQL</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-gradient-to-r from-primary to-secondary rounded-3xl p-12 text-center text-white">
            <h2 class="text-3xl md:text-4xl font-display font-bold mb-4">
                Need These Skills for Your Project?
            </h2>
            <p class="text-xl mb-8 opacity-90">
                Mari wujudkan ide Anda menjadi kenyataan!
            </p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-primary rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                Hire Me <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<style>
    .skill-bar-card {
        @apply bg-white dark:bg-dark-card p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 border border-gray-200 dark:border-dark-border;
    }
    
    .skill-progress {
        animation: fillProgress 1.5s ease-out forwards;
        width: 0;
    }
    
    @keyframes fillProgress {
        to {
            width: var(--width, 0%);
        }
    }
    
    .learning-card {
        @apply flex flex-col items-center justify-center p-6 bg-white dark:bg-dark-card rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 border border-gray-200 dark:border-dark-border;
    }
</style>

@section('scripts')
<script>
    // Animate skill bars on scroll
    const skillBars = document.querySelectorAll('.skill-progress');
    
    const animateSkills = () => {
        skillBars.forEach(bar => {
            const rect = bar.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                const width = bar.getAttribute('data-width');
                if (width) {
                    bar.style.setProperty('--width', width + '%');
                }
            }
        });
    };
    
    window.addEventListener('scroll', animateSkills);
    animateSkills(); // Initial check
</script>
@endsection

@endsection