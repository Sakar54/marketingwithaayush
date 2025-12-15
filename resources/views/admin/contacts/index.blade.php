@extends('admin.layout.master')

@section('title', 'Contact Messages')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Contact Messages</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">All Messages</h4>
                    <div class="ms-auto d-flex gap-2">
                        <form method="GET" class="d-flex">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." class="form-control form-control-sm me-2" style="width: 220px;">
                            <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
                            @if(request('search'))
                                <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary btn-sm ms-1"><i class="fa fa-times"></i></a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="contacts-table" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Service</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contacts as $contact)
                            <tr class="{{ !$contact->is_read ? 'table-warning' : '' }}">
                                <td><span class="badge badge-primary">{{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}</span></td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->service ?? 'N/A' }}</td>
                                <td>{{ $contact->mobile }}</td>
                                <td>
                                    <span class="badge badge-{{ $contact->is_read ? 'success' : 'warning' }}">
                                        {{ $contact->is_read ? 'Read' : 'Unread' }}
                                    </span>
                                </td>
                                <td>{{ $contact->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="form-button-action">
                                        <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-link btn-info" data-bs-toggle="tooltip" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(!$contact->is_read)
                                        <button class="btn btn-link btn-success mark-read" data-id="{{ $contact->id }}" data-bs-toggle="tooltip" title="Mark as Read">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        @endif
                                        <button class="btn btn-link btn-danger delete-btn" data-url="{{ route('admin.contacts.destroy', $contact) }}" data-name="contact" data-bs-toggle="tooltip" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No contact messages found</h5>
                                        <p class="text-muted">Messages will appear here when visitors contact you</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $contacts->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable if there are contacts
    @if($contacts->count() > 0)
    $('#contacts-table').DataTable({
        "pageLength": 10,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "columnDefs": [
            { "orderable": false, "targets": [0, 6] }
        ]
    });
    @endif
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});

$(document).on('click', '.mark-read', function() {
    const id = $(this).data('id');
    const $btn = $(this);
    
    $.ajax({
        url: `/admin/contacts/${id}/mark-read`,
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function() {
            $btn.closest('tr').removeClass('table-warning');
            $btn.remove();
            location.reload();
        }
    });
});
</script>
@endpush