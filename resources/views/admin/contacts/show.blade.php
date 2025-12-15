@extends('admin.layout.master')

@section('title', 'Contact Message')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Contact Message</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary btn-round">Back to Messages</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Message Details</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Name:</strong> {{ $contact->name }}
                </div>
                <div class="mb-3">
                    <strong>Email:</strong> 
                    <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                </div>
                <div class="mb-3">
                    <strong>Service Required:</strong> {{ $contact->service ?? 'Not specified' }}
                </div>
                <div class="mb-3">
                    <strong>Mobile:</strong> 
                    <a href="tel:{{ $contact->mobile }}">{{ $contact->mobile }}</a>
                </div>
                <div class="mb-3">
                    <strong>Message:</strong>
                    <div class="mt-2 p-3 bg-light rounded">
                        {{ $contact->message ?: 'No message provided' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Contact Info</h4>
            </div>
            <div class="card-body">
                <p><strong>Status:</strong> 
                    <span class="badge badge-{{ $contact->is_read ? 'success' : 'warning' }}">
                        {{ $contact->is_read ? 'Read' : 'Unread' }}
                    </span>
                </p>
                <p><strong>Received:</strong> {{ $contact->created_at->format('M d, Y H:i') }}</p>
                <p><strong>Time Ago:</strong> {{ $contact->created_at->diffForHumans() }}</p>
                
                <div class="mt-4">
                    <button class="btn btn-primary btn-sm btn-block mb-2" data-bs-toggle="modal" data-bs-target="#replyModal">
                        <i class="fa fa-reply me-2"></i> Send Reply
                    </button>
                    <a href="mailto:{{ $contact->email }}" class="btn btn-info btn-sm btn-block mb-2">
                        <i class="fa fa-envelope me-2"></i> Open Email Client
                    </a>
                    @if($contact->mobile)
                    <a href="tel:{{ $contact->mobile }}" class="btn btn-success btn-sm btn-block mb-2">
                        <i class="fa fa-phone me-2"></i> Call
                    </a>
                    @endif
                    <button class="btn btn-danger btn-sm btn-block delete-btn" data-url="{{ route('admin.contacts.destroy', $contact) }}" data-name="contact">
                        <i class="fa fa-trash me-2"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reply to {{ $contact->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.contacts.reply', $contact) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">To: {{ $contact->email }}</label>
                    </div>
                    <div class="mb-3">
                        <label for="reply_message" class="form-label">Your Reply</label>
                        <textarea class="form-control" id="reply_message" name="reply_message" rows="8" required placeholder="Type your reply message here..."></textarea>
                    </div>
                    <div class="alert alert-info">
                        <small><i class="fa fa-info-circle"></i> This will send an email reply to the contact and mark the message as read.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection