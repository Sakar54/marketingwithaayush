<section class="w-full py-12 sm:py-16 md:py-20 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="text-center mb-12 md:mb-16">
        <h2 class="text-2xl md:text-4xl font-bold leading-tight text-peacock mb-4">
            They trust. I deliver.
        </h2>
        <p class="text-sm md:text-base text-black max-w-2xl mx-auto">
            Some of businesses I've worked with:
        </p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8 max-w-6xl mx-auto">
        @for ($i = 1; $i <= 7; $i++)
        <div class="bg-white border border-gray-300 rounded-lg p-6 md:p-8 flex items-center justify-center transition-all duration-300 hover:shadow-[0_0_25px_rgba(251,146,60,0.3)] hover:border-orange-300">
            <img src="{{ asset('assets/brands/brand' . $i . '.jpg') }}" alt="Brand {{ $i }}" class="max-w-full max-h-32 object-contain" />
        </div>
        @endfor
    </div>
</section>