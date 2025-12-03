@extends('layouts.marketing')

@section('title', $caseStudy->title . ' - Case Study - Marketing With Aayush')

@section('content')
<article class="w-full py-8 md:py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('case_studies.index') }}" class="w-12 h-12 bg-peacock text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all duration-300 group shadow-lg hover:shadow-xl hover:scale-110 active:scale-95">
                <i class="fa-solid fa-arrow-left transform transition-transform duration-300 group-hover:-translate-x-1"></i>
            </a>
            
            <div class="flex items-center gap-4">
                @if($caseStudy->is_featured)
                <span class="bg-orange-500 text-white text-sm px-3 py-1 rounded-full">
                    Featured Project
                </span>
                @endif
                
                @if($caseStudy->completion_date)
                <span class="text-sm text-gray-500">
                    Completed {{ $caseStudy->completion_date->format('M Y') }}
                </span>
                @endif
            </div>
        </div>

        @if($caseStudy->image)
        <div class="mb-8 rounded-2xl overflow-hidden">
            <img src="{{ asset('storage/' . $caseStudy->image) }}" alt="{{ $caseStudy->title }}" class="w-full h-64 md:h-96 object-cover">
        </div>
        @endif

        <header class="mb-8">
            <h1 class="text-3xl md:text-5xl font-bold text-peacock mb-4 leading-tight">
                {{ $caseStudy->title }}
            </h1>
            
            <div class="bg-gray-50 p-6 rounded-2xl">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-peacock mb-2">Client</h3>
                        <p class="text-gray-700">{{ $caseStudy->client_name }}</p>
                    </div>
                    
                    @if($caseStudy->project_url)
                    <div>
                        <h3 class="font-semibold text-peacock mb-2">Project URL</h3>
                        <a href="{{ $caseStudy->project_url }}" target="_blank" class="text-orange-500 hover:text-orange-600 transition-colors duration-300">
                            View Live Project →
                        </a>
                    </div>
                    @endif
                </div>
                
                @if($caseStudy->technologies)
                <div class="mt-4">
                    <h3 class="font-semibold text-peacock mb-2">Technologies Used</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($caseStudy->technologies as $tech)
                        <span class="bg-peacock text-white text-sm px-3 py-1 rounded-full">
                            {{ $tech }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </header>

        <div class="space-y-8">
            <section>
                <h2 class="text-2xl font-bold text-peacock mb-4">The Challenge</h2>
                <div class="prose prose-lg max-w-none">
                    {!! $caseStudy->challenge !!}
                </div>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-peacock mb-4">The Solution</h2>
                <div class="prose prose-lg max-w-none">
                    {!! $caseStudy->solution !!}
                </div>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-peacock mb-4">Results & Impact</h2>
                <div class="prose prose-lg max-w-none">
                    {!! $caseStudy->results !!}
                </div>
            </section>
        </div>

        <div class="mt-12 bg-gray-50 p-8 rounded-tr-3xl rounded-bl-3xl rounded-br-[6rem]">
            <h2 class="text-2xl font-bold text-peacock mb-4">Ready for Similar Results?</h2>
            <p class="text-gray-600 mb-6">
                Let's discuss how I can help your business achieve similar success with a customized marketing strategy.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <button id="caseStudyContactBtn" class="bg-peacock text-white px-8 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-500">
                    Start Your Project
                </button>
                
                <a href="{{ route('case_studies.index') }}" class="border-2 border-peacock text-peacock px-8 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold text-center transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-peacock hover:text-white">
                    View More Case Studies
                </a>
            </div>
        </div>
    </div>
</article>

@if($relatedCaseStudies->count() > 0)
<section class="w-full py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl md:text-3xl font-bold text-peacock mb-8 text-center">
            More Case Studies
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedCaseStudies as $related)
            <article class="bg-white rounded-tr-3xl rounded-bl-3xl rounded-br-[6rem] overflow-hidden transition-all duration-300 shadow-lg hover:scale-[1.02] hover:shadow-xl">
                @if($related->image)
                <div class="h-40 overflow-hidden">
                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                </div>
                @endif
                
                <div class="p-6">
                    <h3 class="text-lg font-bold text-peacock mb-2 line-clamp-2">
                        {{ $related->title }}
                    </h3>
                    
                    <p class="text-sm text-gray-600 mb-4">
                        <strong>Client:</strong> {{ $related->client_name }}
                    </p>
                    
                    <a href="{{ route('case_study.show', $related->slug) }}" class="text-peacock hover:text-orange-500 font-semibold text-sm transition-colors duration-300">
                        View Case Study →
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@push('scripts')
<script>
document.getElementById('caseStudyContactBtn')?.addEventListener('click', function() {
    if (typeof showContact === 'function') {
        showContact();
        setTimeout(() => {
            const messageField = document.getElementById('message');
            if (messageField) {
                messageField.value = `I'm interested in discussing a project similar to your "${!! $caseStudy->title !!}" case study.`;
            }
        }, 500);
    }
});
</script>
@endpush
@endsection