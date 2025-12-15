<footer class="bg-gradient-to-br from-white via-gray-50 to-white text-black relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-peacock/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
    </div>
    <div
        class="absolute bottom-0 left-0 w-96 h-96 bg-orange-500/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2">
    </div>

    <div class="relative py-12 md:py-16 lg:py-20 px-4 md:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Mobile & Tablet Layout (< 1024px) -->
            <div class="block lg:hidden">
                <div class="text-center space-y-8">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="inline-block group" aria-label="Marketing With Aayush Home">
                        <span
                            class="text-xl md:text-2xl font-serif font-bold tracking-wide inline-block transition-all duration-300 group-hover:scale-105">
                            <span
                                class="bg-gradient-to-r from-orange-500 via-orange-600 to-peacock bg-clip-text text-transparent font-extrabold">Marketing</span>
                            <span class="text-peacock font-bold">With</span>
                            <span class="text-peacock font-extrabold">Aayush</span>
                        </span>
                    </a>

                    <!-- Description -->
                    <p class="text-sm md:text-base leading-relaxed text-gray-600 max-w-md mx-auto">
                        I help businesses grow through strategic marketing, high-performing content and consistent lead
                        generation.
                    </p>

                    <!-- Social Icons -->
                    <div class="flex items-center justify-center gap-4">
                        <a href="https://www.facebook.com/marketingwithaayush" target="_blank" rel="noopener noreferrer"
                            aria-label="Visit our Facebook page"
                            class="w-12 h-12 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300 transform hover:scale-110 hover:shadow-lg">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="https://www.instagram.com/marketingwithaayush" target="_blank"
                            rel="noopener noreferrer" aria-label="Visit our Instagram page"
                            class="w-12 h-12 flex items-center justify-center rounded-full bg-pink-50 text-pink-500 hover:bg-gradient-to-br hover:from-purple-600 hover:to-pink-500 hover:text-white transition-all duration-300 transform hover:scale-110 hover:shadow-lg">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/aayush-nepal/" target="_blank" rel="noopener noreferrer"
                            aria-label="Visit our LinkedIn profile"
                            class="w-12 h-12 flex items-center justify-center rounded-full bg-blue-50 text-blue-700 hover:bg-blue-700 hover:text-white transition-all duration-300 transform hover:scale-110 hover:shadow-lg">
                            <i class="fab fa-linkedin text-lg"></i>
                        </a>
                    </div>

                    <!-- Grid for Quick Links & Contact on Tablet -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-4 text-left max-w-2xl mx-auto">
                        <!-- Quick Links -->
                        <div>
                            <h3
                                class="text-base md:text-lg font-bold mb-4 text-peacock flex items-center gap-2 justify-center sm:justify-start">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                                Quick Links
                            </h3>
                            <nav aria-label="Footer navigation">
                                <ul class="space-y-2.5 text-sm">
                                    <li>
                                        <a href="{{ route('home') }}"
                                            class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-2 group justify-center sm:justify-start hover:translate-x-1">
                                            <i
                                                class="fa-solid fa-angle-right text-peacock text-xs transition-transform group-hover:translate-x-1"></i>
                                            <span>Home</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('about') }}"
                                            class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-2 group justify-center sm:justify-start hover:translate-x-1">
                                            <i
                                                class="fa-solid fa-angle-right text-peacock text-xs transition-transform group-hover:translate-x-1"></i>
                                            <span>About Me</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.services.index') }}"
                                            class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-2 group justify-center sm:justify-start hover:translate-x-1">
                                            <i
                                                class="fa-solid fa-angle-right text-peacock text-xs transition-transform group-hover:translate-x-1"></i>
                                            <span>Services</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('contact') }}"
                                            class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-2 group justify-center sm:justify-start hover:translate-x-1">
                                            <i
                                                class="fa-solid fa-angle-right text-peacock text-xs transition-transform group-hover:translate-x-1"></i>
                                            <span>Contact Me</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.blogs.index') }}"
                                            class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-2 group justify-center sm:justify-start hover:translate-x-1">
                                            <i
                                                class="fa-solid fa-angle-right text-peacock text-xs transition-transform group-hover:translate-x-1"></i>
                                            <span>Blog</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>

                        <!-- Contact Info -->
                        <div>
                            <h3
                                class="text-base md:text-lg font-bold mb-4 text-peacock flex items-center gap-2 justify-center sm:justify-start">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                </svg>
                                Get In Touch
                            </h3>
                            <address class="not-italic space-y-3 text-sm">
                                <div
                                    class="flex items-start gap-3 text-gray-600 hover:text-peacock transition-colors group justify-center sm:justify-start">
                                    <i
                                        class="fas fa-map-marker-alt text-peacock mt-0.5 group-hover:scale-110 transition-transform"></i>
                                    <span>Kathmandu, Nepal</span>
                                </div>
                                <div class="flex items-start gap-3 justify-center sm:justify-start">
                                    <i class="fas fa-envelope text-peacock mt-0.5"></i>
                                    <a href="mailto:aayushnepal@marketingwithaayush.com"
                                        class="text-gray-600 hover:text-peacock transition-colors break-all">
                                        aayushnepal@marketingwithaayush.com
                                    </a>
                                </div>
                                <div class="flex items-start gap-3 justify-center sm:justify-start">
                                    <i class="fas fa-phone text-peacock mt-0.5"></i>
                                    <div class="flex flex-col gap-1">
                                        <a href="tel:+9779861824111"
                                            class="text-gray-600 hover:text-peacock transition-colors">
                                            +977 9861824111
                                        </a>
                                        <a href="https://wa.me/message/QEQIYOGO4ZX7M1" class="text-green-600 hover:text-green-700 transition-colors text-xs">
                                            <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                                        </a>
                                    </div>
                                </div>
                                <div class="pt-3 flex justify-center sm:justify-start">
                                    <a href="{{ route('contact') }}"
                                        class="inline-flex items-center gap-2 bg-gradient-to-r from-peacock to-blue-600 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:from-orange-500 hover:to-orange-600 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl">
                                        <span>Contact Me</span>
                                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>
                                </div>
                            </address>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Layout (≥ 1024px) - Single Row -->
            <div class="hidden lg:grid lg:grid-cols-3 gap-12 xl:gap-16 items-start">
                <!-- Column 1: Logo + About + Social -->
                <div class="space-y-6">
                    <a href="{{ route('home') }}" class="inline-block group" aria-label="Marketing With Aayush Home">
                        <span
                            class="text-xl xl:text-2xl font-serif font-bold tracking-wide inline-block transition-all duration-300 group-hover:scale-105">
                            <span
                                class="bg-gradient-to-r from-orange-500 via-orange-600 to-peacock bg-clip-text text-transparent font-extrabold">Marketing</span>
                            <span class="text-peacock font-bold">With</span>
                            <span class="text-peacock font-extrabold">Aayush</span>
                        </span>
                    </a>

                    <p class="text-sm xl:text-base leading-relaxed text-gray-600 pr-4">
                        I help businesses grow through strategic marketing, high-performing content and consistent lead
                        generation. Explore my services, case studies and result-driven approach to social media,
                        branding and lead generation.
                    </p>

                    <!-- Social Icons with Labels -->
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Follow Me</p>
                        <div class="flex items-center gap-3">
                            <a href="https://www.facebook.com/marketingwithaayush" target="_blank"
                                rel="noopener noreferrer" aria-label="Visit our Facebook page"
                                class="w-11 h-11 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300 transform hover:scale-110 hover:shadow-lg">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/marketingwithaayush" target="_blank"
                                rel="noopener noreferrer" aria-label="Visit our Instagram page"
                                class="w-11 h-11 flex items-center justify-center rounded-full bg-pink-50 text-pink-500 hover:bg-gradient-to-br hover:from-purple-600 hover:to-pink-500 hover:text-white transition-all duration-300 transform hover:scale-110 hover:shadow-lg">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/aayush-nepal/" target="_blank"
                                rel="noopener noreferrer" aria-label="Visit our LinkedIn profile"
                                class="w-11 h-11 flex items-center justify-center rounded-full bg-blue-50 text-blue-700 hover:bg-blue-700 hover:text-white transition-all duration-300 transform hover:scale-110 hover:shadow-lg">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-1 h-6 bg-gradient-to-b from-peacock to-orange-500 rounded-full"></div>
                        <h3 class="text-lg xl:text-xl font-bold text-peacock">Quick Links</h3>
                    </div>
                    <nav aria-label="Footer navigation">
                        <ul class="space-y-3">
                            <li>
                                <a href="{{ route('home') }}"
                                    class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-3 group hover:translate-x-1 text-sm xl:text-base">
                                    <span
                                        class="w-6 h-6 flex items-center justify-center rounded bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all">
                                        <i class="fa-solid fa-angle-right text-xs"></i>
                                    </span>
                                    <span class="font-medium">Home</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about') }}"
                                    class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-3 group hover:translate-x-1 text-sm xl:text-base">
                                    <span
                                        class="w-6 h-6 flex items-center justify-center rounded bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all">
                                        <i class="fa-solid fa-angle-right text-xs"></i>
                                    </span>
                                    <span class="font-medium">About Me</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('frontend.services.index') }}"
                                    class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-3 group hover:translate-x-1 text-sm xl:text-base">
                                    <span
                                        class="w-6 h-6 flex items-center justify-center rounded bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all">
                                        <i class="fa-solid fa-angle-right text-xs"></i>
                                    </span>
                                    <span class="font-medium">Services</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('contact') }}"
                                    class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-3 group hover:translate-x-1 text-sm xl:text-base">
                                    <span
                                        class="w-6 h-6 flex items-center justify-center rounded bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all">
                                        <i class="fa-solid fa-angle-right text-xs"></i>
                                    </span>
                                    <span class="font-medium">Contact Me</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('frontend.blogs.index') }}"
                                    class="text-gray-600 hover:text-peacock transition-all duration-200 flex items-center gap-3 group hover:translate-x-1 text-sm xl:text-base">
                                    <span
                                        class="w-6 h-6 flex items-center justify-center rounded bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all">
                                        <i class="fa-solid fa-angle-right text-xs"></i>
                                    </span>
                                    <span class="font-medium">Blog</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <!-- Column 3: Contact Info -->
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-1 h-6 bg-gradient-to-b from-peacock to-orange-500 rounded-full"></div>
                        <h3 class="text-lg xl:text-xl font-bold text-peacock">Get In Touch</h3>
                    </div>
                    <address class="not-italic space-y-4">
                        <div class="flex items-start gap-4 group">
                            <div
                                class="w-10 h-10 flex items-center justify-center rounded-lg bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all flex-shrink-0">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="pt-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Location
                                </p>
                                <span class="text-sm xl:text-base text-gray-700">Kathmandu, Nepal</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group">
                            <div
                                class="w-10 h-10 flex items-center justify-center rounded-lg bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all flex-shrink-0">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="pt-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Email</p>
                                <a href="mailto:aayushnepal@marketingwithaayush.com"
                                    class="text-sm xl:text-base text-gray-700 hover:text-peacock transition-colors break-all">
                                    aayushnepal@marketingwithaayush.com
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group">
                            <div
                                class="w-10 h-10 flex items-center justify-center rounded-lg bg-peacock/10 text-peacock group-hover:bg-peacock group-hover:text-white transition-all flex-shrink-0">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="pt-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Phone</p>
                                <div class="flex flex-col gap-1">
                                    <a href="tel:+9779861824111"
                                        class="text-sm xl:text-base text-gray-700 hover:text-peacock transition-colors">
                                        +977 9861824111
                                    </a>
                                    <a href="https://wa.me/message/QEQIYOGO4ZX7M1" class="text-green-600 hover:text-green-700 transition-colors text-xs">
                                        <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('contact') }}"
                                class="inline-flex items-center gap-2 bg-gradient-to-r from-peacock to-blue-600 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:from-orange-500 hover:to-orange-600 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl group">
                                <span>Let's Talk</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        </div>
                    </address>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Bottom Copyright -->
    <div class="relative border-t border-gray-200 bg-white/50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs md:text-sm text-gray-600 text-center sm:text-left">
                    Copyright © 2025
                    <span class="font-bold text-peacock">Marketing With Aayush</span>
                    • All Rights Reserved
                </p>
                <div class="flex items-center gap-4 text-xs text-gray-500">
                    <a href="#" class="hover:text-peacock transition-colors">Privacy Policy</a>
                    <span class="w-1 h-1 rounded-full bg-gray-400"></span>
                    <a href="#" class="hover:text-peacock transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>