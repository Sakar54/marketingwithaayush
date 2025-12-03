@extends('layouts.marketing')

@section('title', 'About Me - Marketing With Aayush')

@section('content')
<section class="w-full py-12 md:py-20 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="max-w-6xl mx-auto">
        <!-- Hero Section -->
        <div class="text-center mb-12 md:mb-16">
            <div class="lg:flex lg:items-center lg:gap-12">
                <div class="lg:w-1/3 mb-8 lg:mb-0">
                    <img src="{{ asset('images/profile.jpg') }}" alt="Profile" class="w-64 h-64 mx-auto rounded-full shadow-lg object-cover">
                </div>
                <div class="lg:w-2/3 lg:text-left">
                    <h1 class="text-3xl md:text-5xl font-bold leading-tight text-peacock mb-4">
                        About <span class="text-orange-500">Me</span>
                    </h1>
                    <p class="text-lg md:text-xl text-gray-600 mb-6">
                        Passionate developer and digital marketing expert dedicated to helping businesses grow through innovative solutions.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('contact') }}" class="bg-peacock text-white px-6 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-500">
                            Get In Touch
                        </a>
                        <a href="{{ route('frontend.services.index') }}" class="border-2 border-peacock text-peacock px-6 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-peacock hover:text-white">
                            My Services
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Content -->
        <div class="mb-12 md:mb-16">
            <div class="max-w-4xl mx-auto">
                <div class="bg-gray-50 rounded-2xl p-6 md:p-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-peacock mb-6 text-center">
                        My <span class="text-orange-500">Story</span>
                    </h2>
                    <div class="space-y-4 text-gray-700 text-lg leading-relaxed">
                        <p>
                            Hello! I'm a passionate full-stack developer and digital marketing specialist with over 5 years of experience in creating innovative web solutions and driving business growth through strategic digital marketing.
                        </p>
                        <p>
                            My journey began with a curiosity for technology and a desire to help businesses succeed in the digital world. Over the years, I've had the privilege of working with diverse clients, from startups to established enterprises, helping them achieve their goals through custom web development and effective marketing strategies.
                        </p>
                        <p>
                            I believe in the power of combining technical expertise with creative problem-solving to deliver solutions that not only meet but exceed expectations. Every project is an opportunity to learn, grow, and make a meaningful impact.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Skills & Expertise -->
        <div class="grid md:grid-cols-2 gap-8 mb-12 md:mb-16">
            <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-8 shadow-sm">
                <h3 class="text-xl md:text-2xl font-bold text-peacock mb-6 flex items-center">
                    <i class="fas fa-code text-orange-500 mr-3"></i>Technical Skills
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Laravel/PHP</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">JavaScript/Vue.js</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">MySQL/PostgreSQL</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">HTML5/CSS3</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Bootstrap/Tailwind</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Git/GitHub</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">AWS/Digital Ocean</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">API Development</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-8 shadow-sm">
                <h3 class="text-xl md:text-2xl font-bold text-peacock mb-6 flex items-center">
                    <i class="fas fa-chart-line text-green-500 mr-3"></i>Marketing Expertise
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">SEO Optimization</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Google Ads</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Facebook Ads</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Content Strategy</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Analytics & Tracking</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Email Marketing</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Social Media</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span class="text-gray-700">Conversion Optimization</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12 md:mb-16">
            <div class="text-center bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-3xl font-bold text-peacock mb-2">50+</h3>
                <p class="text-gray-600">Projects Completed</p>
            </div>
            <div class="text-center bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-3xl font-bold text-green-500 mb-2">5+</h3>
                <p class="text-gray-600">Years Experience</p>
            </div>
            <div class="text-center bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-3xl font-bold text-orange-500 mb-2">30+</h3>
                <p class="text-gray-600">Happy Clients</p>
            </div>
            <div class="text-center bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-3xl font-bold text-blue-500 mb-2">24/7</h3>
                <p class="text-gray-600">Support Available</p>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="text-center">
            <div class="bg-peacock text-white rounded-2xl p-8 md:p-12">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">
                    Ready to Work <span class="text-orange-500">Together?</span>
                </h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">
                    Let's discuss how I can help bring your ideas to life and grow your business.
                </p>
                <a href="{{ route('contact') }}" class="inline-block bg-orange-500 text-white px-8 py-4 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-white hover:text-peacock">
                    <i class="fas fa-rocket mr-2"></i>Start Your Project
                </a>
            </div>
        </div>
    </div>
</section>
@endsection