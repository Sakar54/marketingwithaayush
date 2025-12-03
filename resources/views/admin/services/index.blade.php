@extends('admin.layout.master')

@section('title', 'Services')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Services</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-round">Add Service</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-cogs"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Total Services</p>
                            <h4 class="card-title">{{ $services->total() }}</h4>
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
                            <p class="card-category">Active</p>
                            <h4 class="card-title">{{ $services->where('is_active', true)->count() }}</h4>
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
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Paid Services</p>
                            <h4 class="card-title">{{ $services->whereNotNull('price')->where('price', '>', 0)->count() }}</h4>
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
                            <i class="fas fa-gift"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Free Services</p>
                            <h4 class="card-title">{{ $services->filter(function($service) { return $service->price == 0 || $service->price === null; })->count() }}</h4>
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
                    <h4 class="card-title">All Services</h4>
                    <div class="ms-auto d-flex gap-2">
                        <form method="GET" class="d-flex">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title..." class="form-control form-control-sm me-2" style="width: 200px;">
                            <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
                            @if(request('search'))
                                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm ms-1"><i class="fa fa-times"></i></a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="services-table" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $service)
                            <tr>
                                <td><span class="badge badge-primary">{{ $loop->iteration + ($services->currentPage() - 1) * $services->perPage() }}</span></td>
                                <td>
                                    @if($service->image)
                                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="avatar avatar-sm rounded">
                                    @else
                                        <div class="avatar avatar-sm bg-secondary rounded d-flex align-items-center justify-content-center">
                                            @if($service->icon)
                                                <i class="{{ $service->icon }} text-white"></i>
                                            @else
                                                <i class="fas fa-cogs text-white"></i>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <h6 class="mb-1">{{ $service->title }}</h6>
                                        <small class="text-muted">{{ Str::limit($service->description, 50) }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($service->price)
                                        <span class="badge badge-success">${{ number_format($service->price, 2) }}</span>
                                    @else
                                        <span class="badge badge-secondary">Free</span>
                                    @endif
                                </td>
                                <td>
                                    @if($service->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $service->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="form-button-action">
                                        <a href="{{ route('admin.services.show', $service) }}" class="btn btn-link btn-info" data-bs-toggle="tooltip" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-link btn-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-link btn-danger delete-btn" data-url="{{ route('admin.services.destroy', $service) }}" data-name="service" data-bs-toggle="tooltip" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-cogs fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No services found</h5>
                                        <p class="text-muted">Create your first service to get started</p>
                                        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-round">
                                            <i class="fa fa-plus"></i> Add Service
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($services->hasPages())
                <div class="mt-3">
                    {{ $services->links() }}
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
    // Initialize DataTable if there are services
    @if($services->count() > 0)
    $('#services-table').DataTable({
        "pageLength": 10,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "columnDefs": [
            { "orderable": false, "targets": [0, 1, 6] }
        ]
    });
    @endif
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
@endpush