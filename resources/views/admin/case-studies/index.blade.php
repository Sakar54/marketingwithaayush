@extends('admin.layout.master')

@section('title', 'Case Studies')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Case Studies</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.case-studies.create') }}" class="btn btn-primary btn-round">Add Case Study</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Total Cases</p>
                            <h4 class="card-title">{{ $caseStudies->total() }}</h4>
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
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Featured</p>
                            <h4 class="card-title">{{ $caseStudies->where('is_featured', true)->count() }}</h4>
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
                            <p class="card-category">Completed</p>
                            <h4 class="card-title">{{ $caseStudies->whereNotNull('completion_date')->count() }}</h4>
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
                            <h4 class="card-title">{{ $caseStudies->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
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
                    <h4 class="card-title">All Case Studies</h4>
                    <div class="ms-auto d-flex gap-2">
                        <form method="GET" class="d-flex">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title or client..." class="form-control form-control-sm me-2" style="width: 220px;">
                            <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
                            @if(request('search'))
                                <a href="{{ route('admin.case-studies.index') }}" class="btn btn-secondary btn-sm ms-1"><i class="fa fa-times"></i></a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="case-studies-table" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Client</th>
                                <th>Featured</th>
                                <th>Completed</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($caseStudies as $caseStudy)
                            <tr>
                                <td><span class="badge badge-primary">{{ $loop->iteration + ($caseStudies->currentPage() - 1) * $caseStudies->perPage() }}</span></td>
                                <td>
                                    @if($caseStudy->image)
                                        <img src="{{ asset('storage/' . $caseStudy->image) }}" alt="{{ $caseStudy->title }}" class="avatar avatar-sm rounded">
                                    @else
                                        <div class="avatar avatar-sm bg-secondary rounded d-flex align-items-center justify-content-center">
                                            <i class="fas fa-chart-line text-white"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <h6 class="mb-1">{{ $caseStudy->title }}</h6>
                                        @if($caseStudy->technologies)
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach(array_slice($caseStudy->technologies, 0, 2) as $tech)
                                                    <span class="badge badge-info badge-sm">{{ $tech }}</span>
                                                @endforeach
                                                @if(count($caseStudy->technologies) > 2)
                                                    <small class="text-muted">+{{ count($caseStudy->technologies) - 2 }} more</small>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $caseStudy->client_name }}</td>
                                <td>
                                    @if($caseStudy->is_featured)
                                        <span class="badge badge-warning">Featured</span>
                                    @else
                                        <span class="badge badge-secondary">Regular</span>
                                    @endif
                                </td>
                                <td>
                                    @if($caseStudy->completion_date)
                                        {{ $caseStudy->completion_date->format('M Y') }}
                                    @else
                                        <span class="text-muted">Not set</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="form-button-action">
                                        <a href="{{ route('admin.case-studies.show', $caseStudy) }}" class="btn btn-link btn-info" data-bs-toggle="tooltip" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.case-studies.edit', $caseStudy) }}" class="btn btn-link btn-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-link btn-danger delete-btn" data-url="{{ route('admin.case-studies.destroy', $caseStudy) }}" data-name="case study" data-bs-toggle="tooltip" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No case studies found</h5>
                                        <p class="text-muted">Create your first case study to get started</p>
                                        <a href="{{ route('admin.case-studies.create') }}" class="btn btn-primary btn-round">
                                            <i class="fa fa-plus"></i> Add Case Study
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($caseStudies->hasPages())
                <div class="mt-3">
                    {{ $caseStudies->links() }}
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
    // Initialize DataTable if there are case studies
    @if($caseStudies->count() > 0)
    $('#case-studies-table').DataTable({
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