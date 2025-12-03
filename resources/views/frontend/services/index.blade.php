@extends('layouts.marketing')

@section('title', 'Services - Marketing With Aayush')

@section('content')
<section class="w-full py-8 md:py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="flex items-center justify-between mb-8 md:mb-12">
        <a href="{{ route('home') }}" class="w-12 h-12 bg-peacock text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all duration-300 group shadow-lg hover:shadow-xl hover:scale-110 active:scale-95">
            <i class="fa-solid fa-arrow-left transform transition-transform duration-300 group-hover:-translate-x-1"></i>
        </a>

        <div class="flex-1 text-center">
            <h1 class="text-2xl md:text-4xl font-bold leading-tight text-peacock mb-4">
                My Services
            </h1>
            <p class="text-sm md:text-base text-black max-w-4xl mx-auto">
                Everything I offer is built to solve real marketing problems and deliver measurable results.
            </p>
        </div>

        <div class="w-12"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
        @forelse($services as $service)
        <div class="bg-gray-50 p-8 rounded-tr-3xl rounded-bl-3xl rounded-br-[6rem] transition-all duration-300 shadow-lg hover:scale-[1.02] hover:shadow-[0_0_55px_rgba(0,0,0,0.42),0_0_110px_rgba(0,0,0,0.20),0_0_165px_rgba(255,255,255,0.55)] hover:bg-white hover:brightness-125">
            <div class="mb-6">
                @if($service->image)
                    @if(str_starts_with($service->image, 'http'))
                        <img src="{{ $service->image }}" alt="{{ $service->title }}" class="w-full h-48 object-cover rounded-lg" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div class="hidden">
                            <i class="{{ $service->icon ?? 'fas fa-cog' }} text-5xl text-peacock"></i>
                        </div>
                    @else
                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-full h-48 object-cover rounded-lg" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div class="hidden">
                            <i class="{{ $service->icon ?? 'fas fa-cog' }} text-5xl text-peacock"></i>
                        </div>
                    @endif
                @else
                    <i class="{{ $service->icon ?? 'fas fa-cog' }} text-5xl text-peacock"></i>
                @endif
            </div>
            
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl md:text-2xl font-bold text-peacock">
                    {{ $service->title }}
                </h2>
                @if($service->price)
                <span class="text-lg font-bold text-orange-500">
                    ${{ $service->price }}
                </span>
                @endif
            </div>
            
            <p class="text-sm md:text-base text-black mb-6">
                {{ $service->description }}
            </p>
            
            <a href="{{ route('service.show', $service->slug) }}" class="inline-block bg-peacock text-white px-6 py-3 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-600 text-sm">
                Learn More
            </a>
        </div>
        @empty
        <div class="col-span-2 text-center py-12">
            <i class="fas fa-cogs text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-500 mb-2">No Services Available</h3>
            <p class="text-gray-400">Check back later for new service offerings.</p>
        </div>
        @endforelse
    </div>
</section>
@endsection