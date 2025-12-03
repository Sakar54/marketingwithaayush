@extends('layouts.marketing')

@section('title', 'Case Studies - Marketing With Aayush')

@section('content')
<section class="w-full py-8 md:py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="flex items-center justify-between mb-8 md:mb-12">
        <a href="{{ route('home') }}" class="w-12 h-12 bg-peacock text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all duration-300 group shadow-lg hover:shadow-xl hover:scale-110 active:scale-95">
            <i class="fa-solid fa-arrow-left transform transition-transform duration-300 group-hover:-translate-x-1"></i>
        </a>

        <div class="flex-1 text-center">
            <h1 class="text-2xl md:text-4xl font-bold leading-tight text-peacock mb-4">
                Case Studies
            </h1>
            <p class="text-sm md:text-base text-black max-w-4xl mx-auto">
                Real results from real projects. See how I help businesses solve marketing challenges and achieve measurable growth.
            </p>
        </div>

        <div class="w-12"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($caseStudies as $caseStudy)
        <article class="bg-gray-50 rounded-tr-3xl rounded-bl-3xl rounded-br-[6rem] overflow-hidden transition-all duration-300 shadow-lg hover:scale-[1.02] hover:shadow-[0_0_55px_rgba(0,0,0,0.42),0_0_110px_rgba(0,0,0,0.20),0_0_165px_rgba(255,255,255,0.55)] hover:bg-white">
            @if($caseStudy->image)
            <div class="h-48 overflow-hidden">
                @if(str_starts_with($caseStudy->image, 'http'))
                    <img src="{{ $caseStudy->image }}" alt="{{ $caseStudy->title }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                @else
                    <img src="{{ asset('storage/' . $caseStudy->image) }}" alt="{{ $caseStudy->title }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                @endif
            </div>
            @endif
            
            <div class="p-6">
                @if($caseStudy->is_featured)
                <span class="inline-block bg-orange-500 text-white text-xs px-2 py-1 rounded-full mb-3">
                    Featured
                </span>
                @endif
                
                <h2 class="text-xl font-bold text-peacock mb-2 line-clamp-2">
                    {{ $caseStudy->title }}
                </h2>
                
                <p class="text-sm text-gray-600 mb-3">
                    <strong>Client:</strong> {{ $caseStudy->client_name }}
                </p>
                
                @if($caseStudy->technologies)
                <div class="flex flex-wrap gap-1 mb-4">
                    @foreach($caseStudy->technologies as $tech)
                    <span class="bg-peacock text-white text-xs px-2 py-1 rounded">
                        {{ $tech }}
                    </span>
                    @endforeach
                </div>
                @endif
                
                <div class="flex items-center justify-between">
                    @if($caseStudy->completion_date)
                    <span class="text-xs text-gray-500">
                        {{ $caseStudy->completion_date->format('M Y') }}
                    </span>
                    @endif
                    
                    <a href="{{ route('case_study.show', $caseStudy->slug) }}" class="bg-peacock text-white px-4 py-2 rounded-tr-2xl rounded-bl-2xl rounded-br-2xl text-sm font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-600">
                        View Study
                    </a>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-chart-line text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-500 mb-2">No Case Studies Available</h3>
            <p class="text-gray-400">Check back later for new project showcases.</p>
        </div>
        @endforelse
    </div>

    @if($caseStudies->hasPages())
    <div class="mt-12">
        {{ $caseStudies->links() }}
    </div>
    @endif
</section>
@endsection