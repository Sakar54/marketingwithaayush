<nav id="navbar" class="fixed w-full top-0 left-0 z-50 bg-white shadow opacity-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-4 md:py-6 flex items-center justify-between opacity-100">
        <!-- Logo Section -->
        <div class="flex items-center opacity-100">
            <a href="{{ route('home') }}" class="text-lg sm:text-xl md:text-2xl font-medium opacity-100">
                <span id="logoText"
                    class="font-serif font-bold tracking-wide cursor-pointer drop-shadow-sm opacity-100 hover:scale-105 transition-all duration-300">
                    <span
                        class="logo-marketing bg-gradient-to-r from-orange-500 to-peacock bg-clip-text text-transparent font-extrabold opacity-100">Marketing</span>
                    <span class="text-peacock font-bold opacity-100">With</span>
                    <span class="text-peacock font-extrabold opacity-100">Aayush</span>
                </span>
            </a>
        </div>

        <!-- Navigation Section -->
        <div class="flex items-center opacity-100">
            <ul
                class="hidden md:flex items-center gap-4 lg:gap-8 text-base lg:text-lg font-medium text-peacock navbar-content opacity-100">

                <li class="opacity-100">
                    <a href="{{ route('about') }}"
                        class="cursor-pointer hover:text-orange-500 transition-colors duration-300">About me</a>
                </li>
                <li class="opacity-100">
                    <a href="{{ route('frontend.services.index') }}"
                        class="cursor-pointer hover:text-orange-500 transition-colors duration-300">Services</a>
                </li>
                <li class="opacity-100">
                    <a href="{{ route('case_studies.index') }}"
                        class="cursor-pointer hover:text-orange-500 transition-colors duration-300">Case Studies</a>
                </li>
                <li class="opacity-100">
                    <a href="{{ route('frontend.blogs.index') }}"
                        class="cursor-pointer hover:text-orange-500 transition-colors duration-300">Blogs</a>
                </li>
            </ul>
        </div>

        <!-- Button Section -->
        <div class="flex items-center opacity-100">
            <div class="hidden md:block navbar-content opacity-100">
                <a href="{{ route('contact') }}"
                    class="flex items-center gap-1 px-4 lg:px-6 py-2 lg:py-3 text-sm lg:text-base rounded-full bg-orange-400 text-white font-semibold transform transition duration-150 hover:scale-105 hover:-translate-y-1 hover:bg-peacock opacity-100">
                    <span>Contact Me</span>
                    <i class="fa-solid fa-angle-right"></i>
                </a>
            </div>
        </div>

        <div class="md:hidden opacity-100">
            <button id="openSidebar" aria-label="Open menu" class="p-3 rounded-full bg-peacock text-white opacity-100">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</nav>

<div class="h-[72px] sm:h-[80px] md:h-[96px]"></div>