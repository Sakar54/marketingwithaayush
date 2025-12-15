@extends('layouts.marketing')

@section('title', $blog->title . ' - Marketing With Aayush')

@section('content')
    <article class="min-h-screen bg-gradient-to-br from-gray-50 to-white">
        <!-- Hero Section -->
        <div class="relative flex justify-center px-4 md:px-0 mt-6">
            <div class="w-full max-w-5xl rounded-2xl overflow-hidden shadow-xl bg-white">
                @if($blog->image)
                    <div class="w-full h-auto max-h-[520px] overflow-hidden">
                        <img src="{{ url('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                            class="w-full h-full object-cover object-center rounded-2xl" loading="lazy">
                    </div>
                @else
                    <div
                        class="h-56 md:h-80 bg-gradient-to-br from-peacock to-orange-500 flex items-center justify-center text-center text-white rounded-2xl">
                        <i class="fas fa-blog text-5xl opacity-80 mb-2"></i>
                        <p class="text-lg opacity-80">Blog Post</p>
                    </div>
                @endif
            </div>

            <!-- Back Button -->
            <div class="absolute top-4 left-4">
                <a href="{{ route('frontend.blogs.index') }}"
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
                        {{ $blog->created_at->format('M d, Y') }}
                    </span>
                    <span class="flex items-center">
                        <i class="fas fa-clock mr-1"></i>
                        {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} min read
                    </span>
                </div>

                <h1 class="text-2xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ $blog->title }}
                </h1>

                @if($blog->excerpt)
                    <p class="text-lg text-gray-600 leading-relaxed border-l-4 border-peacock pl-4 italic">
                        {{ $blog->excerpt }}
                    </p>
                @endif
            </header>

            <!-- Article Content -->
            <div class="prose prose-lg max-w-none">
                {!! $blog->content !!}
            </div>

            <!-- Share Section -->
            <div class="mt-10 pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Share this article</h3>
                        <div class="flex gap-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank"
                                class="w-9 h-9 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($blog->title) }}"
                                target="_blank"
                                class="w-9 h-9 bg-sky-500 text-white rounded-full flex items-center justify-center hover:bg-sky-600 transition">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                                target="_blank"
                                class="w-9 h-9 bg-blue-700 text-white rounded-full flex items-center justify-center hover:bg-blue-800 transition">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('frontend.blogs.index') }}"
                        class="inline-flex items-center px-5 py-2.5 bg-peacock text-white rounded-lg font-medium hover:bg-orange-500 transition shadow-md">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Blog
                    </a>
                </div>
            </div>
        </div>
    </article>

    @if($relatedBlogs->count() > 0)
        <section class="bg-white py-14">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <div class="text-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Related Articles</h2>
                    <p class="text-gray-600">Discover more insights and strategies to grow your business</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($relatedBlogs as $relatedBlog)
                        <article
                            class="group bg-white rounded-xl overflow-hidden shadow hover:shadow-xl transition border border-gray-100">
                            <div class="relative h-48 md:h-56 overflow-hidden">
                                @if($relatedBlog->image)
                                    <img src="{{ url('storage/' . $relatedBlog->image) }}" alt="{{ $relatedBlog->title }}"
                                        class="w-full h-full object-cover object-center transition duration-500 group-hover:scale-110"
                                        loading="lazy">
                                @else
                                    <div
                                        class="h-full bg-gradient-to-br from-peacock to-orange-500 flex items-center justify-center text-white">
                                        <i class="fas fa-blog text-3xl opacity-80"></i>
                                    </div>
                                @endif

                                <div
                                    class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-xs text-peacock font-medium">
                                    {{ $relatedBlog->created_at->format('M d') }}
                                </div>
                            </div>

                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-peacock transition">
                                    {{ Str::limit($relatedBlog->title, 60) }}
                                </h3>
                                <p class="text-gray-600 text-sm mb-3">
                                    {{ Str::limit($relatedBlog->excerpt ?? strip_tags($relatedBlog->content), 90) }}
                                </p>

                                <a href="{{ route('blog.encrypted', $relatedBlog->encrypted_id) }}"
                                    class="inline-flex items-center text-peacock hover:text-orange-500 font-semibold text-sm transition">
                                    Read More <i class="fas fa-arrow-right ml-2 text-xs"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection