@extends('layouts.marketing')

@section('title', $blog->title . ' - Marketing With Aayush')

@section('content')
<article class="w-full py-8 md:py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center mb-8">
            <a href="{{ route('frontend.blogs.index') }}" class="w-12 h-12 bg-peacock text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all duration-300 group shadow-lg hover:shadow-xl hover:scale-110 active:scale-95">
                <i class="fa-solid fa-arrow-left transform transition-transform duration-300 group-hover:-translate-x-1"></i>
            </a>
            <div class="ml-4">
                <span class="text-sm text-gray-500">{{ $blog->created_at->format('M d, Y') }}</span>
            </div>
        </div>

        @if($blog->image)
        <div class="mb-8 rounded-2xl overflow-hidden">
            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-64 md:h-96 object-cover">
        </div>
        @endif

        <header class="mb-8">
            <h1 class="text-3xl md:text-5xl font-bold text-peacock mb-4 leading-tight">
                {{ $blog->title }}
            </h1>
            
            @if($blog->excerpt)
            <p class="text-lg text-gray-600 leading-relaxed">
                {{ $blog->excerpt }}
            </p>
            @endif
        </header>

        <div class="prose prose-lg max-w-none">
            {!! $blog->content !!}
        </div>
    </div>
</article>

@if($relatedBlogs->count() > 0)
<section class="w-full py-12 px-4 sm:px-6 md:px-12 lg:px-16 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl md:text-3xl font-bold text-peacock mb-8 text-center">
            Related Articles
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedBlogs as $relatedBlog)
            <article class="bg-white rounded-tr-3xl rounded-bl-3xl rounded-br-[6rem] overflow-hidden transition-all duration-300 shadow-lg hover:scale-[1.02] hover:shadow-xl">
                @if($relatedBlog->image)
                <div class="h-40 overflow-hidden">
                    <img src="{{ asset('storage/' . $relatedBlog->image) }}" alt="{{ $relatedBlog->title }}" class="w-full h-full object-cover">
                </div>
                @endif
                
                <div class="p-6">
                    <h3 class="text-lg font-bold text-peacock mb-3 line-clamp-2">
                        {{ $relatedBlog->title }}
                    </h3>
                    
                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                        {{ $relatedBlog->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($relatedBlog->content), 80) }}
                    </p>
                    
                    <a href="{{ route('blog.show', $relatedBlog->slug) }}" class="text-peacock hover:text-orange-500 font-semibold text-sm transition-colors duration-300">
                        Read More →
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection