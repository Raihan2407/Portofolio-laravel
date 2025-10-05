@extends('layouts.app')

@section('title', 'About - Raihan Darma Putra')

@section('content')

<!-- Hero Section -->
<section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-display font-bold mb-4">
                About <span class="text-primary">Me</span>
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Mengenal lebih dekat tentang saya, perjalanan, dan passion saya
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Image -->
            <div class="order-2 lg:order-1">
                <div class="relative">
                    <img src="{{ asset('images/profile.jpg') }}" alt="Raihan" class="w-full h-full object-cover">                        <div class="w-full h-full flex items-center justify-center text-white">
                            <i class="fas fa-user text-9xl opacity-50"></i>
                        </div>
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-40 h-40 bg-primary/20 rounded-full -z-10"></div>
                    <div class="absolute -top-6 -left-6 w-32 h-32 bg-secondary/20 rounded-full -z-10"></div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="order-1 lg:order-2 space-y-6">
                <div class="inline-block px-4 py-2 bg-primary/10 text-primary rounded-full text-sm font-medium">
                    <i class="fas fa-graduation-cap mr-2"></i>
                    Mahasiswa Teknik Informatika
                </div>
                
                <h2 class="text-3xl font-display font-bold">
                    Raihan Darma Putra
                </h2>
                
                <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                    Halo! Saya Raihan Darma Putra, mahasiswa Teknik Informatika semester 3 di 
                    <span class="font-semibold text-primary">Universitas Maritim Raja Ali Haji (UMRAH)</span>. 
                    Saya sangat passionate dalam dunia teknologi, khususnya dalam Web Development dan UI/UX Design.
                </p>
                
                <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                    Perjalanan saya di dunia programming dimulai dari ketertarikan pada bagaimana website 
                    dan aplikasi bekerja. Seiring waktu, saya mengembangkan skills dalam berbagai bahasa 
                    pemrograman dan framework modern untuk mewujudkan ide-ide kreatif menjadi kenyataan.
                </p>
                
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-map-marker-alt text-primary text-xl w-6"></i>
                        <span class="text-gray-700 dark:text-gray-300">Batam, Kepulauan Riau</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-envelope text-primary text-xl w-6"></i>
                        <span class="text-gray-700 dark:text-gray-300">raihan@example.com</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-university text-primary text-xl w-6"></i>
                        <span class="text-gray-700 dark:text-gray-300">Universitas Maritim Raja Ali Haji</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Education & Experience -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-100 dark:bg-dark-card/50">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Education -->
            <div>
                <h2 class="text-3xl font-display font-bold mb-8 flex items-center">
                    <i class="fas fa-graduation-cap text-primary mr-3"></i>
                    Education
                </h2>
                
                <div class="space-y-6">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <span class="text-sm text-primary font-semibold">2023 - Present</span>
                            <h3 class="text-xl font-bold mt-1">Teknik Informatika</h3>
                            <p class="text-gray-600 dark:text-gray-400">Universitas Maritim Raja Ali Haji</p>
                            <p class="text-gray-600 dark:text-gray-400 mt-2">
                                Semester 3 - Focus: Software Engineering & Web Development
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Interests -->
            <div>
                <h2 class="text-3xl font-display font-bold mb-8 flex items-center">
                    <i class="fas fa-heart text-primary mr-3"></i>
                    Interests
                </h2>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="interest-card">
                        <i class="fas fa-code text-3xl text-primary mb-3"></i>
                        <h3 class="font-semibold">Web Development</h3>
                    </div>
                    <div class="interest-card">
                        <i class="fas fa-palette text-3xl text-secondary mb-3"></i>
                        <h3 class="font-semibold">UI/UX Design</h3>
                    </div>
                    <div class="interest-card">
                        <i class="fas fa-laptop-code text-3xl text-primary mb-3"></i>
                        <h3 class="font-semibold">Problem Solving</h3>
                    </div>
                    <div class="interest-card">
                        <i class="fas fa-lightbulb text-3xl text-secondary mb-3"></i>
                        <h3 class="font-semibold">Innovation</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Goals & Vision -->
<section class="py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-display font-bold mb-8">
            My <span class="text-primary">Goals</span>
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="goal-card">
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-rocket text-3xl text-primary"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Become Expert</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Menjadi Web Developer dan UI/UX Designer yang expert dan professional
                </p>
            </div>
            
            <div class="goal-card">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-3xl text-secondary"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Contribute</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Berkontribusi pada proyek open source dan komunitas developer
                </p>
            </div>
            
            <div class="goal-card">
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-trophy text-3xl text-primary"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Build Impact</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Membuat aplikasi yang memberikan dampak positif untuk masyarakat
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-primary to-secondary">
    <div class="max-w-4xl mx-auto text-center text-white">
        <h2 class="text-3xl md:text-4xl font-display font-bold mb-4">
            Tertarik Bekerja Sama?
        </h2>
        <p class="text-xl mb-8 opacity-90">
            Saya selalu terbuka untuk diskusi project baru dan kolaborasi!
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact') }}" class="px-8 py-3 bg-white text-primary rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                Contact Me
            </a>
            <a href="/cv/CV_Raihan_Darma_Putra.pdf" download class="px-8 py-3 bg-transparent border-2 border-white text-white rounded-lg font-semibold hover:bg-white hover:text-primary transition-all duration-300">
                Download CV
            </a>
        </div>
    </div>
</section>

<style>
    .timeline-item {
        @apply relative pl-8 pb-8;
    }
    
    .timeline-item::before {
        content: '';
        @apply absolute left-0 top-2 bottom-0 w-0.5 bg-gradient-to-b from-primary to-transparent;
    }
    
    .timeline-dot {
        @apply absolute left-0 top-2 w-3 h-3 bg-primary rounded-full transform -translate-x-[5px];
    }
    
    .timeline-content {
        @apply bg-white dark:bg-dark-card p-6 rounded-lg shadow-md border border-gray-200 dark:border-dark-border;
    }
    
    .interest-card {
        @apply bg-white dark:bg-dark-card p-6 rounded-xl text-center shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 border border-gray-200 dark:border-dark-border;
    }
    
    .goal-card {
        @apply bg-white dark:bg-dark-card p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200 dark:border-dark-border;
    }
</style>

@endsection