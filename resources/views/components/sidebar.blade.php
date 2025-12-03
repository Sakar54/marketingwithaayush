<div id="overlay" class="fixed inset-0 bg-black/50 hidden z-40"></div>

<aside id="sidebar" class="fixed top-0 left-0 h-full w-[75%] sm:w-[60%] md:w-[55%] z-50 transform -translate-x-full transition-transform duration-300 overflow-y-auto bg-peacock-light text-peacock" aria-hidden="true">
    <div class="flex items-center justify-between px-6 pt-6 pb-4">
        <a href="{{ route('home') }}" class="typing-container text-base sm:text-lg font-medium">
            <span class="typing-text font-serif font-bold tracking-wide cursor-pointer drop-shadow-sm hover:scale-105 transition-all duration-500">
                <span class="logo-marketing bg-gradient-to-r from-orange-500 to-peacock bg-clip-text text-transparent font-extrabold">Marketing</span>
                <span class="text-peacock font-bold">With</span>
                <span class="text-peacock font-extrabold">Aayush</span>
            </span>
        </a>
        <button id="closeSidebar" aria-label="Close" class="p-2 rounded-full bg-peacock text-white">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <nav class="px-4">
        <ul class="space-y-2 text-lg font-medium">
            <li class="sidebar-item rounded-md transition-all duration-180 ease-in hover:bg-peacock hover:text-white">
                <a href="{{ route('home') }}" class="block p-3 hover:pl-4">Home</a>
            </li>
            <li class="sidebar-item rounded-md transition-all duration-180 ease-in hover:bg-peacock hover:text-white">
                <a href="{{ route('about') }}" class="block p-3 hover:pl-4">About</a>
            </li>
            <li class="sidebar-item rounded-md transition-all duration-180 ease-in hover:bg-peacock hover:text-white">
                <a href="{{ route('frontend.services.index') }}" class="block p-3 hover:pl-4">Services</a>
            </li>
            <li class="sidebar-item rounded-md transition-all duration-180 ease-in hover:bg-peacock hover:text-white">
                <a href="{{ route('case_studies.index') }}" class="block p-3 hover:pl-4">Portfolio</a>
            </li>
            <li class="sidebar-item rounded-md transition-all duration-180 ease-in hover:bg-peacock hover:text-white">
                <a href="{{ route('frontend.blogs.index') }}" class="block p-3 hover:pl-4">Blogs</a>
            </li>
            <li class="sidebar-item rounded-md transition-all duration-180 ease-in hover:bg-peacock hover:text-white">
                <a href="{{ route('contact') }}" class="block p-3 hover:pl-4">Contact</a>
            </li>
        </ul>
    </nav>
</aside>