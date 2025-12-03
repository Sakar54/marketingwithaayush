@extends('admin.layout.master')

@section('title', 'Edit Case Study')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Edit Case Study</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.case-studies.index') }}" class="btn btn-secondary btn-round">
            <i class="fas fa-arrow-left"></i> Back to Case Studies
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit: {{ $caseStudy->title }}</h4>
            </div>
            <div class="card-body">
    
    <form action="{{ route('admin.case-studies.update', $caseStudy) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $caseStudy->title) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                       required>
            </div>
            
            <div>
                <label for="client_name" class="block text-sm font-medium text-gray-700 mb-2">Client Name *</label>
                <input type="text" name="client_name" id="client_name" value="{{ old('client_name', $caseStudy->client_name) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                       required>
            </div>
            
            <div>
                <label for="completion_date" class="block text-sm font-medium text-gray-700 mb-2">Completion Date</label>
                <input type="date" name="completion_date" id="completion_date" value="{{ old('completion_date', $caseStudy->completion_date?->format('Y-m-d')) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div class="md:col-span-2">
                <label for="challenge" class="block text-sm font-medium text-gray-700 mb-2">Challenge *</label>
                <textarea name="challenge" id="challenge" rows="4" class="form-control">{{ old('challenge', $caseStudy->challenge) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Describe the challenge or problem faced</p>
            </div>
            
            <div class="md:col-span-2">
                <label for="solution" class="block text-sm font-medium text-gray-700 mb-2">Solution *</label>
                <textarea name="solution" id="solution" rows="6" class="form-control">{{ old('solution', $caseStudy->solution) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Describe the solution implemented</p>
            </div>
            
            <div class="md:col-span-2">
                <label for="results" class="block text-sm font-medium text-gray-700 mb-2">Results *</label>
                <textarea name="results" id="results" rows="4" class="form-control">{{ old('results', $caseStudy->results) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Describe the results and impact achieved</p>
            </div>
            
            <div>
                <label for="technologies" class="block text-sm font-medium text-gray-700 mb-2">Technologies</label>
                <input type="text" name="technologies" id="technologies" value="{{ old('technologies', is_array($caseStudy->technologies) ? implode(', ', $caseStudy->technologies) : '') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                       placeholder="e.g., Laravel, Vue.js, MySQL">
                <p class="text-sm text-gray-500 mt-1">Comma-separated list of technologies used</p>
            </div>
            
            <div>
                <label for="project_url" class="block text-sm font-medium text-gray-700 mb-2">Project URL</label>
                <input type="url" name="project_url" id="project_url" value="{{ old('project_url', $caseStudy->project_url) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                       placeholder="https://example.com">
            </div>
            
            <div class="md:col-span-2">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Case Study Image</label>
                @if($caseStudy->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $caseStudy->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded-lg">
                        <p class="text-sm text-gray-500 mt-1">Current image</p>
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Upload a new image to replace the current one</p>
            </div>
            
            <div class="flex items-center">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $caseStudy->is_featured) ? 'checked' : '' }}
                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="is_featured" class="ml-2 block text-sm text-gray-700">
                    Featured Case Study
                </label>
            </div>
        </div>
        
        <div class="flex justify-end space-x-4 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.case-studies.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Update Case Study
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    let challengeEditor, solutionEditor, resultsEditor;
    
    ClassicEditor.create(document.querySelector('#challenge'))
        .then(editor => { challengeEditor = editor; })
        .catch(error => console.error(error));
    
    ClassicEditor.create(document.querySelector('#solution'))
        .then(editor => { solutionEditor = editor; })
        .catch(error => console.error(error));
    
    ClassicEditor.create(document.querySelector('#results'))
        .then(editor => { resultsEditor = editor; })
        .catch(error => console.error(error));

    // Custom form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        let hasError = false;
        
        if (challengeEditor && !challengeEditor.getData().trim()) {
            alert('Challenge field is required.');
            hasError = true;
        }
        if (solutionEditor && !solutionEditor.getData().trim()) {
            alert('Solution field is required.');
            hasError = true;
        }
        if (resultsEditor && !resultsEditor.getData().trim()) {
            alert('Results field is required.');
            hasError = true;
        }
        
        if (hasError) {
            e.preventDefault();
            return false;
        }
    });
</script>
@endpush
@endsection