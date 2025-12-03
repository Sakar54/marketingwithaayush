<footer class="bg-white text-black py-8 md:py-12 px-4 md:px-6">
    <div class="max-w-7xl mx-auto footer-content">
        <!-- Mobile Layout -->
        <div class="block md:hidden text-center">
            <a href="{{ route('home') }}" class="typing-container text-lg font-medium mb-4 cursor-pointer inline-block">
                <span class="typing-text font-serif font-bold tracking-wide cursor-pointer drop-shadow-sm hover:scale-105 transition-all duration-500">
                    <span class="logo-marketing bg-gradient-to-r from-orange-500 to-peacock bg-clip-text text-transparent font-extrabold">Marketing</span>
                    <span class="text-peacock font-bold">With</span>
                    <span class="text-peacock font-extrabold">Aayush</span>
                </span>
                <span class="cursor"></span>
            </a>

            <!-- Social Icons -->
            <div class="flex items-center justify-center gap-6 mb-6">
                <i class="fab fa-facebook-f cursor-pointer text-blue-600 hover:text-blue-700 text-xl"></i>
                <i class="fab fa-instagram cursor-pointer text-pink-500 hover:text-pink-600 text-xl"></i>
                <a href="{{ route('contact') }}" class="text-peacock hover:text-orange-500 font-semibold transition-colors duration-300">
                    Contact
                </a>
                <i class="fab fa-linkedin cursor-pointer text-blue-700 hover:text-blue-800 text-xl"></i>
            </div>

            <!-- Contact Info -->
            <div class="space-y-2">
                <p class="text-sm text-black">Kathmandu, Nepal</p>
                <p class="text-sm text-black">
                    Email: <span class="hover:text-peacock cursor-pointer">Info@thenirvanamarketing.com</span>
                </p>
                <p class="text-sm text-black">
                    Phone: <span class="hover:text-peacock cursor-pointer">9769032520</span>
                </p>
            </div>
        </div>

        <!-- Desktop Layout -->
        <div class="hidden md:grid grid-cols-4 gap-10">
            <!-- Logo + About -->
            <div>
                <a href="{{ route('home') }}" class="typing-container text-lg font-medium mb-3 cursor-pointer inline-block">
                    <span class="typing-text font-serif font-bold tracking-wide cursor-pointer drop-shadow-sm hover:scale-105 transition-all duration-500">
                        <span class="logo-marketing bg-gradient-to-r from-orange-500 to-peacock bg-clip-text text-transparent font-extrabold">Marketing</span>
                        <span class="text-peacock font-bold">With</span>
                        <span class="text-peacock font-extrabold">Aayush</span>
                    </span>
                    <span class="cursor"></span>
                </a>
                <p class="text-sm leading-6 text-black">
                    Committed to excellence, we focus on delivering personalized
                    strategies and creative solutions that help your business thrive
                    in the digital age.
                </p>
                <div class="flex items-center gap-4 mt-5">
                    <i class="fab fa-facebook-f cursor-pointer text-blue-600 hover:text-blue-700"></i>
                    <i class="fab fa-instagram cursor-pointer text-pink-500 hover:text-pink-600"></i>
                    <i class="fab fa-linkedin cursor-pointer text-blue-700 hover:text-blue-800"></i>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold mb-4 text-peacock">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> About Me
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.services.index') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> Contact Me
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.blogs.index') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> Blog
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h3 class="text-lg font-semibold mb-4 text-peacock">Our Services</h3>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('frontend.services.index') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> Digital Marketing
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.services.index') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> Web Development
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.services.index') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> SEO Optimization
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('case_studies.index') }}" class="hover:text-peacock cursor-pointer text-black flex items-center gap-1">
                            <i class="fa-solid fa-angle-right text-peacock"></i> Portfolio
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-semibold mb-4 text-peacock">Get In Touch</h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-peacock"></i>
                        <span class="text-sm text-black">Kathmandu, Nepal</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-envelope text-peacock"></i>
                        <a href="mailto:aayu***rtwork@gmail.com" class="text-sm text-black hover:text-peacock cursor-pointer">
                            aayu***rtwork@gmail.com
                        </a>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-phone text-peacock"></i>
                        <a href="tel:+977986**24111" class="text-sm text-black hover:text-peacock cursor-pointer">
                            +977 98***24111
                        </a>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('contact') }}" class="inline-block bg-peacock text-white px-4 py-2 rounded-lg text-sm hover:bg-orange-500 transition-colors duration-300">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom -->
    <div class="border-t border-gray-300 mt-8 pt-6 text-center text-sm footer-content">
        <div class="px-4">
            <button class="w-full max-w-6xl mx-auto bg-peacock text-white px-6 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:text-orange-500 active:-translate-y-1 active:scale-105 active:text-orange-500 text-xs sm:text-sm">
                Copyright © 2025 Marketing With Aayush • All Rights Reserved
            </button>
        </div>
    </div>
</footer>