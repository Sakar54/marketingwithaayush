@extends('admin.layout.master')

@section('title', 'Create Blog')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Create New Blog</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary btn-round">
            <i class="fas fa-arrow-left"></i> Back to Blogs
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Blog Information</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="title">Title *</label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="excerpt">Excerpt</label>
                                <textarea name="excerpt" id="excerpt" rows="3" class="form-control" placeholder="Brief description of the blog post">{{ old('excerpt') }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="content">Content *</label>
                                <textarea name="content" id="content" rows="10" class="form-control">{{ old('content') }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="image">Featured Image</label>
                                <input type="file" name="image" id="image" accept="image/*" class="form-control">
                                <small class="form-text text-muted">Upload a featured image for the blog post</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published') ? 'checked' : '' }} class="form-check-input">
                                    <label for="is_published" class="form-check-label">
                                        Publish immediately
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Create Blog
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary ms-2">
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
    let editor;
    ClassicEditor
        .create(document.querySelector('#content'))
        .then(newEditor => {
            editor = newEditor;
        })
        .catch(error => {
            console.error(error);
        });

    // Custom form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        if (editor) {
            const content = editor.getData().trim();
            if (!content) {
                e.preventDefault();
                alert('Content is required.');
                return false;
            }
        }
    });
</script>
@endpush
@endsection