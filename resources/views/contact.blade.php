@extends('layouts.app')

@section('title', 'Contact - Raihan Darma Putra')

@section('content')

<!-- Hero Section -->
<section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-display font-bold mb-4">
                Get In <span class="text-primary">Touch</span>
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Punya project atau pertanyaan? Jangan ragu untuk menghubungi saya!
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Contact Info -->
            <div class="space-y-6">
                <div class="contact-info-card">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-envelope text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Email</h3>
                    <p class="text-gray-600 dark:text-gray-400">raihan@example.com</p>
                    <a href="mailto:raihan@example.com" class="text-primary hover:underline">Send Email</a>
                </div>
                
                <div class="contact-info-card">
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-map-marker-alt text-2xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Location</h3>
                    <p class="text-gray-600 dark:text-gray-400">Batam, Kepulauan Riau<br>Indonesia</p>
                </div>
                
                <div class="contact-info-card">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-share-alt text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Social Media</h3>
                    <div class="flex space-x-4 mt-4">
                        <a href="https://github.com/raihandarmaputra" target="_blank" class="social-icon">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/raihandarmaputra" target="_blank" class="social-icon">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://instagram.com/raihandarmaputra" target="_blank" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-dark-card rounded-2xl shadow-xl p-8 border border-gray-200 dark:border-dark-border">
                    <h2 class="text-3xl font-display font-bold mb-6">Send Me a Message</h2>
                    
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-400 rounded-lg flex items-center">
                            <i class="fas fa-check-circle text-xl mr-3"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold mb-2">Name *</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       class="form-input" 
                                       placeholder="Your name" 
                                       required>
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-semibold mb-2">Email *</label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}"
                                       class="form-input" 
                                       placeholder="your@email.com" 
                                       required>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-semibold mb-2">Subject *</label>
                            <input type="text" 
                                   id="subject" 
                                   name="subject" 
                                   value="{{ old('subject') }}"
                                   class="form-input" 
                                   placeholder="How can I help you?" 
                                   required>
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-semibold mb-2">Message *</label>
                            <textarea id="message" 
                                      name="message" 
                                      rows="6" 
                                      class="form-input" 
                                      placeholder="Tell me about your project..." 
                                      required>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map or Additional Info -->
<section class="pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-gradient-to-r from-primary to-secondary rounded-3xl p-12 text-center text-white">
            <h2 class="text-3xl md:text-4xl font-display font-bold mb-4">
                Availability Status
            </h2>
            <div class="inline-flex items-center space-x-3 bg-white/20 backdrop-blur-sm rounded-full px-6 py-3 text-xl font-semibold">
                <span class="w-4 h-4 bg-green-400 rounded-full animate-pulse"></span>
                <span>Available for Freelance</span>
            </div>
            <p class="text-lg mt-6 opacity-90">
                Saat ini saya terbuka untuk project freelance dan kolaborasi!
            </p>
        </div>
    </div>
</section>

<style>
    .contact-info-card {
        @apply bg-white dark:bg-dark-card p-6 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200 dark:border-dark-border;
    }
    
    .social-icon {
        @apply w-12 h-12 rounded-full bg-gray-100 dark:bg-dark-bg flex items-center justify-center text-xl hover:bg-gradient-to-br hover:from-primary hover:to-secondary hover:text-white transition-all duration-300 transform hover:scale-110;
    }
    
    .form-input {
        @apply w-full px-4 py-3 bg-gray-50 dark:bg-dark-bg border border-gray-300 dark:border-dark-border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-colors text-gray-900 dark:text-gray-100;
    }
    
    .btn-submit {
        @apply w-full md:w-auto px-8 py-4 bg-gradient-to-r from-primary to-secondary text-white rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300 flex items-center justify-center;
    }
</style>

@endsection