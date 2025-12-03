@extends('admin.layout.master')

@section('title', 'Create Case Study')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Create New Case Study</h3>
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
                <h4 class="card-title">Case Study Information</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.case-studies.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="title">Title *</label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="client_name">Client Name *</label>
                                <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="completion_date">Completion Date</label>
                                <input type="date" name="completion_date" id="completion_date" value="{{ old('completion_date') }}" class="form-control">
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="challenge">Challenge *</label>
                                <textarea name="challenge" id="challenge" rows="4" class="form-control">{{ old('challenge') }}</textarea>
                                <small class="form-text text-muted">Describe the challenge or problem faced</small>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="solution">Solution *</label>
                                <textarea name="solution" id="solution" rows="6" class="form-control">{{ old('solution') }}</textarea>
                                <small class="form-text text-muted">Describe the solution implemented</small>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="results">Results *</label>
                                <textarea name="results" id="results" rows="4" class="form-control">{{ old('results') }}</textarea>
                                <small class="form-text text-muted">Describe the results and impact achieved</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="technologies">Technologies</label>
                                <input type="text" name="technologies" id="technologies" value="{{ old('technologies') }}" class="form-control" placeholder="e.g., Laravel, Vue.js, MySQL">
                                <small class="form-text text-muted">Comma-separated list of technologies used</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="project_url">Project URL</label>
                                <input type="url" name="project_url" id="project_url" value="{{ old('project_url') }}" class="form-control" placeholder="https://example.com">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="image">Case Study Image</label>
                                <input type="file" name="image" id="image" accept="image/*" class="form-control">
                                <small class="form-text text-muted">Upload an image for the case study</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="form-check-input">
                                    <label for="is_featured" class="form-check-label">
                                        Featured Case Study
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Create Case Study
                        </button>
                        <a href="{{ route('admin.case-studies.index') }}" class="btn btn-secondary ms-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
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