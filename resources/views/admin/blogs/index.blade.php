@extends('admin.layout.master')

@section('title', 'Blogs')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Blogs</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-round">Add Blog</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-blog"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Total Blogs</p>
                            <h4 class="card-title">{{ $blogs->total() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Published</p>
                            <h4 class="card-title">{{ $blogs->where('is_published', true)->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-warning bubble-shadow-small">
                            <i class="fas fa-edit"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Drafts</p>
                            <h4 class="card-title">{{ $blogs->where('is_published', false)->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-info bubble-shadow-small">
                            <i class="fas fa-calendar"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">This Month</p>
                            <h4 class="card-title">{{ $blogs->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">All Blogs</h4>
                    <div class="ms-auto d-flex gap-2">
                        <form method="GET" class="d-flex">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title..." class="form-control form-control-sm me-2" style="width: 200px;">
                            <button type="submit" class="btn btn-info btn-sm">Search</button>
                            @if(request('search'))
                                <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary btn-sm ms-1">Clear</a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="blogs-table" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($blogs as $blog)
                            <tr>
                                <td><span class="badge badge-primary">{{ $loop->iteration + ($blogs->currentPage() - 1) * $blogs->perPage() }}</span></td>
                                <td>
                                    @if($blog->image)
                                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="avatar avatar-sm rounded">
                                    @else
                                        <div class="avatar avatar-sm bg-secondary rounded d-flex align-items-center justify-content-center">
                                            <i class="fas fa-blog text-white"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <h6 class="mb-1">{{ $blog->title }}</h6>
                                        @if($blog->excerpt)
                                            <small class="text-muted">{{ Str::limit($blog->excerpt, 50) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($blog->is_published)
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-warning">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $blog->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="form-button-action">
                                        <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-link btn-info" data-bs-toggle="tooltip" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-link btn-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-link btn-danger delete-btn" data-url="{{ route('admin.blogs.destroy', $blog) }}" data-name="blog" data-bs-toggle="tooltip" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-blog fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No blogs found</h5>
                                        <p class="text-muted">Create your first blog to get started</p>
                                        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-round">
                                            <i class="fa fa-plus"></i> Add Blog
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($blogs->hasPages())
                <div class="mt-3">
                    {{ $blogs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable if there are blogs
    @if($blogs->count() > 0)
    $('#blogs-table').DataTable({
        "pageLength": 10,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "columnDefs": [
            { "orderable": false, "targets": [0, 1, 5] }
        ]
    });
    @endif
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
@endpush