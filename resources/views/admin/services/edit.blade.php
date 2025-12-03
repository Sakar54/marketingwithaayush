@extends('admin.layout.master')

@section('title', 'Edit Service')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Edit Service</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-round">
            <i class="fas fa-arrow-left"></i> Back to Services
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit: {{ $service->title }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="title">Title *</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $service->title) }}" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description">Description *</label>
                                <textarea name="description" id="description" rows="3" class="form-control" required placeholder="Brief description of the service">{{ old('description', $service->description) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="content">Detailed Content</label>
                                <textarea name="content" id="content" rows="8" class="form-control">{{ old('content', $service->content) }}</textarea>
                                <small class="form-text text-muted">Detailed description of the service</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="icon">Icon Class</label>
                                <input type="text" name="icon" id="icon" value="{{ old('icon', $service->icon) }}" class="form-control" placeholder="e.g., fas fa-chart-line">
                                <small class="form-text text-muted">Font Awesome icon class</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price">Price</label>
                                <input type="number" name="price" id="price" value="{{ old('price', $service->price) }}" step="0.01" min="0" class="form-control" placeholder="0.00">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="image">Service Image</label>
                                @if($service->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $service->image) }}" alt="Current image" class="img-thumbnail" style="max-width: 150px;">
                                        <small class="form-text text-muted d-block">Current image</small>
                                    </div>
                                @endif
                                <input type="file" name="image" id="image" accept="image/*" class="form-control">
                                <small class="form-text text-muted">Upload a new image to replace the current one</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="form-check-input">
                                    <label for="is_active" class="form-check-label">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Update Service
                        </button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary ms-2">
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
</script>
@endpush
@endsection