@extends('layouts.marketing')

@section('title', 'Blog - Marketing With Aayush')

@section('content')
    <section class="min-h-screen bg-gradient-to-br from-gray-50 to-white py-8 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-12">
                <div class="flex items-center mb-4 sm:mb-0">

                    <div>
                        <h1 class="text-2xl md:text-4xl font-bold text-peacock mb-2">
                            Digital Marketing Insights
                        </h1>
                        <p class="text-sm md:text-base text-gray-600">
                            Stay ahead with the latest trends and strategies
                        </p>
                    </div>
                </div>
            </div>

            <!-- Blog Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                @forelse($blogs as $blog)
                    <article
                        class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100">
                        <!-- Image Section -->
                        <div class="relative h-48 overflow-hidden">
                            @if($blog->image)
                                <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    loading="lazy"
                                    onerror="this.parentElement.innerHTML='<div class=&quot;h-full bg-gradient-to-br from-peacock/10 to-orange-500/10 flex items-center justify-center&quot;><div class=&quot;text-center text-gray-400&quot;><i class=&quot;fas fa-image text-3xl mb-2&quot;></i><p class=&quot;text-sm&quot;>Image unavailable</p></div></div>'">
                            @else
                                <div class="h-full bg-gradient-to-br from-peacock to-orange-500 flex items-center justify-center">
                                    <div class="text-center text-white">
                                        <i class="fas fa-blog text-4xl opacity-80 mb-2"></i>
                                        <p class="text-sm opacity-80">Blog Post</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Date Badge -->
                            <div
                                class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium text-peacock">
                                {{ $blog->created_at->format('M d, Y') }}
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6">
                            <h2
                                class="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-peacock transition-colors duration-300">
                                {{ Str::limit($blog->title, 60) }}
                            </h2>

                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                {{ Str::limit($blog->excerpt ?? strip_tags($blog->content), 100) }}
                            </p>

                            <!-- Read More Button -->
                            <div class="flex items-center justify-between">
                                <a href="{{ route('blog.encrypted', $blog->encrypted_id) }}"
                                    class="inline-flex items-center px-4 py-2 bg-peacock text-white text-sm font-medium rounded-lg hover:bg-orange-500 transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5">
                                    Read More
                                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                                </a>

                                <div class="text-xs text-gray-400">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} min read
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-20">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-blog text-3xl text-gray-400"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">No Blogs Available</h3>
                            <p class="text-gray-600">Check back later for new insights and articles.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($blogs->hasPages())
                <div class="mt-16 flex justify-center">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-2">
                        {{ $blogs->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection