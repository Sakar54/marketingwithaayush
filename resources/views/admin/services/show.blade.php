@extends('layouts.admin')

@section('title', 'View Service')
@section('page-title', 'Service Details')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">{{ $service->title }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.services.edit', $service) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
                <a href="{{ route('admin.services.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Services
                </a>
            </div>
        </div>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                @if($service->image)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-full h-64 object-cover rounded-lg">
                </div>
                @endif
                
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Description</h3>
                    <p class="text-gray-600">{{ $service->description }}</p>
                </div>
                
                @if($service->content)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Detailed Content</h3>
                    <div class="prose max-w-none">
                        {!! $service->content !!}
                    </div>
                </div>
                @endif
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Service Information</h3>
                    
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm font-medium text-gray-500">Status:</span>
                            <div class="mt-1">
                                @if($service->is_active)
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                                @endif
                            </div>
                        </div>
                        
                        @if($service->price)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Price:</span>
                            <p class="text-lg font-bold text-green-600 mt-1">${{ number_format($service->price, 2) }}</p>
                        </div>
                        @endif
                        
                        @if($service->icon)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Icon:</span>
                            <div class="mt-1 flex items-center">
                                <i class="{{ $service->icon }} text-2xl text-gray-600 mr-2"></i>
                                <span class="text-sm text-gray-700">{{ $service->icon }}</span>
                            </div>
                        </div>
                        @endif
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Slug:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $service->slug }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Created:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $service->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Last Updated:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $service->updated_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        
                        @if($service->is_active)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Public URL:</span>
                            <a href="{{ route('service.show', $service->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm mt-1 block">
                                View on Website <i class="fas fa-external-link-alt ml-1"></i>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="mt-6">
                    <button onclick="confirmDelete('{{ route('admin.services.destroy', $service) }}', 'service')" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Service
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection