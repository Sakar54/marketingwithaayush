<section class="w-full py-12 sm:py-16 md:py-20 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="flex flex-col md:flex-row items-start justify-between gap-6 md:gap-12">
        <!-- LEFT: Image -->
        <div class="w-full md:w-1/2 order-2 md:order-1 md:-mt-8">
            <img src="{{ asset('assets/images/image3.png') }}" alt="Case Studies"
                class="w-full h-auto max-h-[400px] object-contain rounded-2xl transition-transform duration-500 hover:scale-105" />
        </div>

        <!-- RIGHT: Content -->
        <div class="w-full md:w-1/2 order-1 md:order-2 flex flex-col">
            <h2 class="text-2xl md:text-4xl font-bold leading-tight text-peacock mb-4 text-center md:text-left">
                Case Studies
            </h2>

            <p class="text-sm md:text-base text-black mb-6 max-w-lg text-justify" alt="solve real marketing challenges">
                My case studies show how I help businesses solve real marketing
                challenges and achieve measurable growth. Each project reflects my
                process from identifying the core problem to executing strategies
                that create practical, noticeable results.
            </p>

            @if(isset($featuredCaseStudies) && $featuredCaseStudies->count() > 0)
                <div class="mb-6">
                    <h3 class="font-semibold text-peacock mb-3">Featured Projects:</h3>
                    <ul class="space-y-2">
                        @foreach($featuredCaseStudies->take(3) as $caseStudy)
                            <li class="flex items-center text-sm">
                                <i class="fas fa-check-circle text-orange-500 mr-2"></i>
                                <a href="{{ route('case_study.show', $caseStudy->slug) }}"
                                    class="hover:text-peacock transition-colors duration-300">
                                    {{ $caseStudy->title }} - {{ $caseStudy->client_name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-center md:justify-start">
                <a href="{{ route('case_studies.index') }}"
                    class="inline-block border-2 border-peacock text-peacock px-11 py-5 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-400 hover:border-orange-400 hover:text-white active:-translate-y-1 active:scale-105 active:bg-orange-400 active:border-orange-400 active:text-white">
                    View Case Studies
                </a>
            </div>
        </div>
    </div>
</section>