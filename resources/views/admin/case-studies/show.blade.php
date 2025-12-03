@extends('layouts.admin')

@section('title', 'View Case Study')
@section('page-title', 'Case Study Details')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">{{ $caseStudy->title }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.case-studies.edit', $caseStudy) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
                <a href="{{ route('admin.case-studies.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Case Studies
                </a>
            </div>
        </div>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                @if($caseStudy->image)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $caseStudy->image) }}" alt="{{ $caseStudy->title }}" class="w-full h-64 object-cover rounded-lg">
                </div>
                @endif
                
                <div class="space-y-6">
                    <section>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">The Challenge</h3>
                        <div class="prose max-w-none">
                            {!! $caseStudy->challenge !!}
                        </div>
                    </section>
                    
                    <section>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">The Solution</h3>
                        <div class="prose max-w-none">
                            {!! $caseStudy->solution !!}
                        </div>
                    </section>
                    
                    <section>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Results & Impact</h3>
                        <div class="prose max-w-none">
                            {!! $caseStudy->results !!}
                        </div>
                    </section>
                </div>
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Case Study Information</h3>
                    
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm font-medium text-gray-500">Client:</span>
                            <p class="text-sm font-semibold text-gray-700 mt-1">{{ $caseStudy->client_name }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Status:</span>
                            <div class="mt-1">
                                @if($caseStudy->is_featured)
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">Featured</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Regular</span>
                                @endif
                            </div>
                        </div>
                        
                        @if($caseStudy->completion_date)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Completed:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $caseStudy->completion_date->format('M d, Y') }}</p>
                        </div>
                        @endif
                        
                        @if($caseStudy->technologies)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Technologies:</span>
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach($caseStudy->technologies as $tech)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded bg-blue-100 text-blue-800">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        @if($caseStudy->project_url)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Project URL:</span>
                            <a href="{{ $caseStudy->project_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm mt-1 block">
                                View Live Project <i class="fas fa-external-link-alt ml-1"></i>
                            </a>
                        </div>
                        @endif
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Slug:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $caseStudy->slug }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Created:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $caseStudy->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Last Updated:</span>
                            <p class="text-sm text-gray-700 mt-1">{{ $caseStudy->updated_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm font-medium text-gray-500">Public URL:</span>
                            <a href="{{ route('case_study.show', $caseStudy->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm mt-1 block">
                                View on Website <i class="fas fa-external-link-alt ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button onclick="confirmDelete('{{ route('admin.case-studies.destroy', $caseStudy) }}', 'case study')" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Case Study
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection