@extends('layouts.marketing')

@section('title', $service->title . ' - Marketing With Aayush')

@section('content')
<section class="w-full py-8 md:py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center mb-8">
            <a href="{{ route('frontend.services.index') }}" class="w-12 h-12 bg-peacock text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all duration-300 group shadow-lg hover:shadow-xl hover:scale-110 active:scale-95">
                <i class="fa-solid fa-arrow-left transform transition-transform duration-300 group-hover:-translate-x-1"></i>
            </a>
        </div>

        @if($service->image)
        <div class="mb-8 rounded-2xl overflow-hidden">
            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-full h-64 md:h-96 object-cover">
        </div>
        @endif

        <header class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-3xl md:text-5xl font-bold text-peacock leading-tight">
                    {{ $service->title }}
                </h1>
                @if($service->price)
                <div class="text-right">
                    <span class="text-sm text-gray-500 block">Starting at</span>
                    <span class="text-2xl md:text-3xl font-bold text-orange-500">
                        ${{ $service->price }}
                    </span>
                </div>
                @endif
            </div>
            
            <p class="text-lg text-gray-600 leading-relaxed">
                {{ $service->description }}
            </p>
        </header>

        @if($service->content)
        <div class="prose prose-lg max-w-none mb-8">
            {!! $service->content !!}
        </div>
        @endif

        <div class="bg-gray-50 p-8 rounded-tr-3xl rounded-bl-3xl rounded-br-[6rem]">
            <h2 class="text-2xl font-bold text-peacock mb-4">Ready to Get Started?</h2>
            <p class="text-gray-600 mb-6">
                Let's discuss how this service can help grow your business and achieve your marketing goals.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <button id="serviceContactBtn" class="bg-peacock text-white px-8 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-500">
                    Get Quote
                </button>
                
                <a href="{{ route('frontend.services.index') }}" class="border-2 border-peacock text-peacock px-8 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold text-center transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-peacock hover:text-white">
                    View All Services
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.getElementById('serviceContactBtn')?.addEventListener('click', function() {
    // Trigger contact form with service pre-filled
    if (typeof showContact === 'function') {
        showContact();
        // Pre-fill message with service info
        setTimeout(() => {
            const messageField = document.getElementById('message');
            if (messageField) {
                messageField.value = `I'm interested in learning more about your "${!! $service->title !!}" service.`;
            }
        }, 500);
    }
});
</script>
@endpush
@endsection