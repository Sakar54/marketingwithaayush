@extends('layouts.marketing')

@section('title', 'About Me - Marketing With Aayush')

@section('content')
    <section class="w-full py-12 md:py-20 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
        <div class="max-w-6xl mx-auto">
            <!-- Hero Section -->
            <div class="text-center mb-12 md:mb-16">
                <div class="lg:flex lg:items-center lg:gap-12">
                    <div class="lg:w-1/3 mb-8 lg:mb-0">
                        <img src="{{ asset('assets/images/PP.jpg') }}" alt="Profile"
                            class="w-64 h-64 mx-auto rounded-full shadow-lg object-cover">
                    </div>
                    <div class="lg:w-2/3 lg:text-left">
                        <h1 class="text-3xl md:text-5xl font-bold leading-tight text-peacock mb-4">
                            About <span class="text-orange-500">Me</span>
                        </h1>
                        <p class="text-lg md:text-xl text-gray-600 mb-6">
                            I create marketing strategies rooted in understanding clear communication, strong storytelling,
                            and consistent lead
                            generation that helps businesses grow with confidence.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="{{ route('contact') }}"
                                class="bg-peacock text-white px-6 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-500">
                                Get In Touch
                            </a>
                            <a href="{{ route('frontend.services.index') }}"
                                class="border-2 border-peacock text-peacock px-6 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-peacock hover:text-white">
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
                                My marketing journey began in Feb 2023 when I worked with my first client, a RO water
                                purifier brand. I handled
                                everything myself design, video editing, website setup, and even learning how to run ads on
                                the spot. That early
                                experience taught me how to solve problems quickly and build campaigns from the ground up.
                            </p>
                            <p>
                                Since then, I’ve collaborated with more than 100 businesses across multiple countries and
                                industries. I’ve supported
                                Nepali restaurants in the U.S., CPAs in Canada, EV brands, SaaS companies, and local
                                businesses looking to strengthen
                                their online presence in Nepal. Along the way, I led an social media team, managing
                                strategy, content production, paid
                                advertising, and daily execution under tight deadlines.
                            </p>
                            <p>
                                These experiences shaped how I work today:
                                clear communication, purposeful content, structured campaigns, and performance-focused
                                marketing that aligns with real
                                business goals.

                            </p>
                            <p>My approach is rooted in practical experience and consistent execution building strategies
                                that improve visibility,
                                engage the right audience, and help brands grow with clarity and confidence.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills & Expertise -->
            <div class="grid md:grid-cols-2 gap-8 mb-12 md:mb-16">
                <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-8 shadow-sm">
                    <h3 class="text-xl md:text-2xl font-bold text-peacock mb-6 flex items-center">
                        <i class="fas fa-code text-orange-500 mr-3"></i>Marketing Skills
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Social Media Strategy</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Meta Ads (Facebook & Instagram)</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Lead Generation</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Content Strategy & Planning</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Campaign Development</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Brand Storytelling</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">AWS/Digital Ocean</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Community Building</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Performance Reporting</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-8 shadow-sm">
                    <h3 class="text-xl md:text-2xl font-bold text-peacock mb-6 flex items-center">
                        <i class="fas fa-chart-line text-green-500 mr-3"></i>Management & Sraregic Skills
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Project Management</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Client Communication</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Team Coordination</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Workflow Structuring</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Marketing Strategy Development</span>
                            </div>

                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span class="text-gray-700">Execution Planning</span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12 md:mb-16">
                <div class="text-center bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-3xl font-bold text-peacock mb-2">300+</h3>
                    <p class="text-gray-600">Projects Completed</p>
                </div>
                <div class="text-center bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-3xl font-bold text-green-500 mb-2">3+</h3>
                    <p class="text-gray-600">Years of Experience</p>
                </div>
                <div class="text-center bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-3xl font-bold text-orange-500 mb-2">100+</h3>
                    <p class="text-gray-600">Worked with Business</p>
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
                    <a href="{{ route('contact') }}"
                        class="inline-block bg-orange-500 text-white px-8 py-4 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-white hover:text-peacock">
                        <i class="fas fa-rocket mr-2"></i>Start Your Project
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection