@extends('admin.layout.master')

@section('title', 'Conversion Tracking')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Conversion Events</h3>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Total Events</p>
                            <h4 class="card-title">{{ number_format($conversions->total()) }}</h4>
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
                            <p class="card-category">Sent to Meta</p>
                            <h4 class="card-title">{{ $conversions->where('sent_to_meta', true)->count() }}</h4>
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
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Pending</p>
                            <h4 class="card-title">{{ $conversions->where('sent_to_meta', false)->count() }}</h4>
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
                            <p class="card-category">Today</p>
                            <h4 class="card-title">{{ $conversions->where('created_at', '>=', now()->startOfDay())->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter Events</h4>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.conversions.index') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="event_name">Event Type</label>
                                <select class="form-control" id="event_name" name="event_name">
                                    <option value="">All Events</option>
                                    <option value="PageView" {{ request('event_name') == 'PageView' ? 'selected' : '' }}>Page View</option>
                                    <option value="Purchase" {{ request('event_name') == 'Purchase' ? 'selected' : '' }}>Purchase</option>
                                    <option value="Lead" {{ request('event_name') == 'Lead' ? 'selected' : '' }}>Lead</option>
                                    <option value="Contact" {{ request('event_name') == 'Contact' ? 'selected' : '' }}>Contact</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date_from">Date From</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date_to">Date To</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="per_page">Per Page</label>
                                <select class="form-control" id="per_page" name="per_page">
                                    <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page', '25') == '25' ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="{{ route('admin.conversions.index') }}" class="btn btn-secondary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Conversion Events</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th scope="col">S.N</th>
                                <th scope="col">Event</th>
                                <th scope="col">Event ID</th>
                                <th scope="col">Source URL</th>
                                <th scope="col">Meta Status</th>
                                <th scope="col">Value</th>
                                <th scope="col">Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($conversions as $conversion)
                            <tr>
                                <td><span class="badge badge-primary">{{ $loop->iteration + ($conversions->currentPage() - 1) * $conversions->perPage() }}</span></td>
                                <td>
                                    <span class="badge badge-info">{{ $conversion->event_name }}</span>
                                </td>
                                <td><small>{{ $conversion->event_id }}</small></td>
                                <td>
                                    @if($conversion->source_url)
                                        <a href="{{ $conversion->source_url }}" target="_blank" class="text-truncate d-block" style="max-width: 200px;">
                                            {{ $conversion->source_url }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $conversion->sent_to_meta ? 'success' : 'warning' }}">
                                        {{ $conversion->sent_to_meta ? 'Sent' : 'Pending' }}
                                    </span>
                                </td>
                                <td>
                                    @if($conversion->custom_data && isset($conversion->custom_data['value']))
                                        {{ $conversion->custom_data['currency'] ?? 'USD' }} {{ number_format($conversion->custom_data['value'], 2) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $conversion->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="form-button-action">
                                        <button class="btn btn-link btn-info btn-sm" onclick="showEventDetails({{ $conversion->id }})" data-bs-toggle="tooltip" title="View Details">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        <button class="btn btn-link btn-danger btn-sm delete-btn" data-url="{{ route('admin.conversions.destroy', $conversion) }}" data-name="conversion event" data-bs-toggle="tooltip" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No conversion events found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($conversions->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $conversions->firstItem() }} to {{ $conversions->lastItem() }} of {{ number_format($conversions->total()) }} results
                    </div>
                    <div>
                        {{ $conversions->appends(request()->query())->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="eventDetailsContent">
                Loading...
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showEventDetails(eventId) {
    $('#eventDetailsModal').modal('show');
    
    fetch(`/admin/conversions/${eventId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('eventDetailsContent').innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Event Information</h6>
                        <p><strong>Event Name:</strong> ${data.event_name}</p>
                        <p><strong>Event ID:</strong> ${data.event_id}</p>
                        <p><strong>Pixel ID:</strong> ${data.pixel_id || 'N/A'}</p>
                        <p><strong>IP Address:</strong> ${data.ip_address || 'N/A'}</p>
                        <p><strong>User Agent:</strong> ${data.user_agent || 'N/A'}</p>
                        <p><strong>Source URL:</strong> ${data.source_url || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>User Data</h6>
                        <pre>${JSON.stringify(data.user_data, null, 2)}</pre>
                        
                        <h6>Custom Data</h6>
                        <pre>${JSON.stringify(data.custom_data, null, 2)}</pre>
                        
                        ${data.meta_response ? `
                        <h6>Meta Response</h6>
                        <pre>${JSON.stringify(data.meta_response, null, 2)}</pre>
                        ` : ''}
                    </div>
                </div>
            `;
        })
        .catch(error => {
            document.getElementById('eventDetailsContent').innerHTML = 'Error loading event details.';
        });
}

$(document).ready(function() {
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
@endpush