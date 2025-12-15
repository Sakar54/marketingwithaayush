@extends('layouts.marketing')

@section('title', $caseStudy->title . ' - Case Study - Marketing With Aayush')

@section('content')
    <article class="min-h-screen bg-gradient-to-br from-gray-50 to-white">
        <!-- Hero Section -->
        <div class="relative flex justify-center px-4 md:px-0 mt-6">
            <div class="w-full max-w-5xl rounded-2xl overflow-hidden shadow-xl bg-white">
                @if($caseStudy->image)
                    <div class="w-full h-auto max-h-[520px] overflow-hidden">
                        <img src="{{ url('storage/' . $caseStudy->image) }}" alt="{{ $caseStudy->title }}" onerror="this.style.display='none'"
                            class="w-full h-full object-cover object-center rounded-2xl" loading="lazy">
                    </div>
                @else
                    <div
                        class="h-56 md:h-80 bg-gradient-to-br from-peacock to-orange-500 flex items-center justify-center text-center text-white rounded-2xl">
                        <i class="fas fa-chart-line text-5xl opacity-80 mb-2"></i>
                        <p class="text-lg opacity-80">Case Study</p>
                    </div>
                @endif
            </div>

            <!-- Back Button -->
            <div class="absolute top-4 left-4">
                <a href="{{ route('case_studies.index') }}"
                    class="w-10 h-10 bg-white/90 backdrop-blur-sm text-peacock rounded-full flex items-center justify-center hover:bg-white hover:scale-110 transition duration-300 shadow-lg">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
        </div>

        <!-- Content Section -->
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10 md:py-14">
            <header class="mb-10">
                <div class="flex flex-wrap items-center gap-3 mb-4 text-sm text-gray-600">
                    <span class="bg-peacock/10 text-peacock px-3 py-1 rounded-full font-medium">
                        {{ $caseStudy->created_at->format('M d, Y') }}
                    </span>
                    @if($caseStudy->completion_date)
                        <span class="flex items-center">
                            <i class="fas fa-calendar mr-1"></i>Completed {{ $caseStudy->completion_date->format('M Y') }}
                        </span>
                    @endif
                    @if($caseStudy->is_featured)
                        <span class="bg-orange-500/10 text-orange-500 px-3 py-1 rounded-full font-medium">
                            Featured
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ $caseStudy->title }}
                </h1>

                <div class="bg-gray-50 p-6 rounded-xl mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h3 class="font-semibold text-peacock mb-1">Client</h3>
                            <p class="text-gray-700">{{ $caseStudy->client_name }}</p>
                        </div>
                        @if($caseStudy->project_url)
                            <div>
                                <h3 class="font-semibold text-peacock mb-1">Project URL</h3>
                                <a href="{{ $caseStudy->project_url }}" target="_blank" class="text-orange-500 hover:text-orange-600 transition">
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
                                    <span class="bg-peacock text-white text-xs px-2 py-1 rounded-full">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            <!-- Case Study Content -->
            <div class="space-y-8">
                @if($caseStudy->challenge)
                    <section>
                        <h2 class="text-2xl font-bold text-peacock mb-4">The Challenge</h2>
                        <div class="prose prose-lg max-w-none">
                            {!! $caseStudy->challenge !!}
                        </div>
                    </section>
                @endif

                @if($caseStudy->solution)
                    <section>
                        <h2 class="text-2xl font-bold text-peacock mb-4">The Solution</h2>
                        <div class="prose prose-lg max-w-none">
                            {!! $caseStudy->solution !!}
                        </div>
                    </section>
                @endif

                @if($caseStudy->results)
                    <section>
                        <h2 class="text-2xl font-bold text-peacock mb-4">Results & Impact</h2>
                        <div class="prose prose-lg max-w-none">
                            {!! $caseStudy->results !!}
                        </div>
                    </section>
                @endif
            </div>

            <!-- CTA Section -->
            <div class="mt-10 pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Ready for similar results?</h3>
                        <p class="text-gray-600">Let's discuss how we can help your business achieve similar success.</p>
                    </div>

                    <div class="flex gap-3">
                        <button id="caseStudyContactBtn" class="inline-flex items-center px-5 py-2.5 bg-peacock text-white rounded-lg font-medium hover:bg-orange-500 transition shadow-md">
                            <i class="fas fa-rocket mr-2"></i> Start Your Project
                        </button>
                        <a href="{{ route('case_studies.index') }}"
                            class="inline-flex items-center px-5 py-2.5 border border-peacock text-peacock rounded-lg font-medium hover:bg-peacock hover:text-white transition shadow-md">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Case Studies
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    @if(isset($relatedCaseStudies) && $relatedCaseStudies->count() > 0)
        <section class="bg-white py-14">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <div class="text-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">More Case Studies</h2>
                    <p class="text-gray-600">Explore more success stories and project outcomes</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($relatedCaseStudies as $relatedCaseStudy)
                        <article
                            class="group bg-white rounded-xl overflow-hidden shadow hover:shadow-xl transition border border-gray-100">
                            <div class="relative h-48 md:h-56 overflow-hidden">
                                @if($relatedCaseStudy->image)
                                    <img src="{{ url('storage/' . $relatedCaseStudy->image) }}" alt="{{ $relatedCaseStudy->title }}" onerror="this.style.display='none'"
                                        class="w-full h-full object-cover object-center transition duration-500 group-hover:scale-110"
                                        loading="lazy">
                                @else
                                    <div
                                        class="h-full bg-gradient-to-br from-peacock to-orange-500 flex items-center justify-center text-white">
                                        <i class="fas fa-chart-line text-3xl opacity-80"></i>
                                    </div>
                                @endif

                                <div
                                    class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-xs text-peacock font-medium">
                                    {{ $relatedCaseStudy->created_at->format('M d') }}
                                </div>
                            </div>

                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-peacock transition">
                                    {{ Str::limit($relatedCaseStudy->title, 60) }}
                                </h3>
                                <p class="text-gray-600 text-sm mb-1">
                                    <strong>Client:</strong> {{ $relatedCaseStudy->client_name }}
                                </p>
                                <p class="text-gray-600 text-sm mb-3">
                                    {{ Str::limit(strip_tags($relatedCaseStudy->challenge ?? $relatedCaseStudy->solution), 90) }}
                                </p>

                                <a href="{{ route('case_study.show', $relatedCaseStudy->slug) }}"
                                    class="inline-flex items-center text-peacock hover:text-orange-500 font-semibold text-sm transition">
                                    View Case Study <i class="fas fa-arrow-right ml-2 text-xs"></i>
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