@extends('layouts.marketing')

@section('title', 'Blog - Marketing With Aayush')

@section('content')
<section class="w-full py-8 md:py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="flex items-center justify-between mb-8 md:mb-12">
        <a href="{{ route('home') }}" class="w-12 h-12 bg-peacock text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all duration-300 group shadow-lg hover:shadow-xl hover:scale-110 active:scale-95">
            <i class="fa-solid fa-arrow-left transform transition-transform duration-300 group-hover:-translate-x-1"></i>
        </a>

        <div class="flex-1 text-center">
            <h1 class="text-2xl md:text-4xl font-bold leading-tight text-peacock mb-4">
                Digital Marketing Insights
            </h1>
            <p class="text-sm md:text-base text-black max-w-4xl mx-auto">
                Stay ahead with the latest trends, strategies, and insights in digital marketing.
            </p>
        </div>

        <div class="w-12"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($blogs as $blog)
        <article class="bg-gray-50 rounded-tr-3xl rounded-bl-3xl rounded-br-[6rem] overflow-hidden transition-all duration-300 shadow-lg hover:scale-[1.02] hover:shadow-[0_0_55px_rgba(0,0,0,0.42),0_0_110px_rgba(0,0,0,0.20),0_0_165px_rgba(255,255,255,0.55)] hover:bg-white">
            @if($blog->image)
            <div class="h-48 overflow-hidden">
                @if(str_starts_with($blog->image, 'http'))
                    <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                @else
                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                @endif
            </div>
            @endif
            
            <div class="p-6">
                <h2 class="text-xl font-bold text-peacock mb-3 line-clamp-2">
                    {{ $blog->title }}
                </h2>
                
                <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                    {{ $blog->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($blog->content), 120) }}
                </p>
                
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">
                        {{ $blog->created_at->format('M d, Y') }}
                    </span>
                    
                    <a href="{{ route('blog.show', $blog->slug) }}" class="bg-peacock text-white px-4 py-2 rounded-tr-2xl rounded-bl-2xl rounded-br-2xl text-sm font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-600">
                        Read More
                    </a>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-blog text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-500 mb-2">No Blogs Available</h3>
            <p class="text-gray-400">Check back later for new insights and articles.</p>
        </div>
        @endforelse
    </div>

    @if($blogs->hasPages())
    <div class="mt-12">
        {{ $blogs->links() }}
    </div>
    @endif
</section>
@endsection