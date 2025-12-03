@extends('admin.layout.master')

@section('title', 'View Blog')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">{{ $blog->title }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.blogs.edit', $blog) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
                <a href="{{ route('admin.blogs.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Blogs
                </a>
            </div>
        </div>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                @if($blog->image)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-64 object-cover rounded-lg">
                </div>
                @endif
                
                @if($blog->excerpt)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Excerpt</h3>
                    <p class="text-gray-600 italic">{{ $blog->excerpt }}</p>
                </div>
                @endif
                
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Content</h3>
                    <div class="prose max-w-none">
                        {!! $blog->content !!}
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Blog Information</h3>
                    
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm font-medium text-gray-500">Status:</span>
                            <div class="mt-1">
                                @if($blog->is_published)
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Published</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                                @endif
                            </div>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Slug:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $blog->slug }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Created:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $blog->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Last Updated:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $blog->updated_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        
                        @if($blog->is_published)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Public URL:</span>
                            <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm mt-1 block">
                                View on Website <i class="fas fa-external-link-alt ml-1"></i>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="mt-6">
                    <button onclick="confirmDelete('{{ route('admin.blogs.destroy', $blog) }}', 'blog')" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Blog
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection