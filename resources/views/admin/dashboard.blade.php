@extends('admin.layout.master')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Dashboard</h3>
        <h6 class="op-7 mb-2">Welcome back, {{ Auth::user()->name }}!</h6>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-round">Create New Content</a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-sm-6 col-md-3">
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
                            <h4 class="card-title">{{ \App\Models\Blog::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-info bubble-shadow-small">
                            <i class="fas fa-cogs"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Services</p>
                            <h4 class="card-title">{{ \App\Models\Service::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                            <i class="fas fa-briefcase"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Case Studies</p>
                            <h4 class="card-title">{{ \App\Models\CaseStudy::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-secondary bubble-shadow-small">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Contacts</p>
                            <h4 class="card-title">{{ \App\Models\Contact::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Content -->
<div class="row">
    <div class="col-md-8">
        <div class="card card-round">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Recent Activity</div>
                    <div class="card-tools">
                        <a href="{{ route('admin.conversions.index') }}" class="btn btn-label-success btn-round btn-sm me-2">
                            <span class="btn-label">
                                <i class="fa fa-chart-line"></i>
                            </span>
                            View Analytics
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\Blog::latest()->take(3)->get() as $blog)
                            <tr>
                                <td><span class="badge badge-primary">Blog</span></td>
                                <td>{{ Str::limit($blog->title, 30) }}</td>
                                <td><span class="badge badge-{{ $blog->is_published ? 'success' : 'warning' }}">{{ $blog->is_published ? 'Published' : 'Draft' }}</span></td>
                                <td>{{ $blog->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-link btn-primary btn-lg">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            @foreach(\App\Models\Service::latest()->take(2)->get() as $service)
                            <tr>
                                <td><span class="badge badge-info">Service</span></td>
                                <td>{{ Str::limit($service->title, 30) }}</td>
                                <td><span class="badge badge-{{ $service->is_active ? 'success' : 'danger' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span></td>
                                <td>{{ $service->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-link btn-primary btn-lg">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-primary card-round">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Quick Stats</div>
                </div>
            </div>
            <div class="card-body pb-0">
                <div class="mb-4 mt-2">
                    <h1>{{ \App\Models\ConversionEvent::whereDate('created_at', today())->count() }}</h1>
                    <h5 class="text-muted">Today's Conversions</h5>
                    <div class="pull-right">
                        <h3 class="text-success">
                            +{{ number_format(((\App\Models\ConversionEvent::whereDate('created_at', today())->count() / max(\App\Models\ConversionEvent::whereDate('created_at', \Carbon\Carbon::yesterday())->count(), 1)) - 1) * 100, 1) }}%
                            <span class="text-muted">vs yesterday</span>
                        </h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 col-stats">
                        <div class="numbers">
                            <p class="card-category">Unread Contacts</p>
                            <h4 class="card-title">{{ \App\Models\Contact::where('is_read', false)->count() }}</h4>
                        </div>
                    </div>
                    <div class="col-6 col-stats">
                        <div class="numbers">
                            <p class="card-category">Published Blogs</p>
                            <h4 class="card-title">{{ \App\Models\Blog::where('is_published', true)->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-full">
                    <span class="btn-label me-2"><i class="fa fa-plus"></i></span>
                    Create New Blog
                </a>
                <a href="{{ route('admin.services.create') }}" class="btn btn-info btn-full mt-2">
                    <span class="btn-label me-2"><i class="fa fa-plus"></i></span>
                    Add New Service
                </a>
                <a href="{{ route('admin.case-studies.create') }}" class="btn btn-success btn-full mt-2">
                    <span class="btn-label me-2"><i class="fa fa-plus"></i></span>
                    New Case Study
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Contacts -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-round">
            <div class="card-header">
                <div class="card-head-row card-tools-still-right">
                    <h4 class="card-title">Recent Contact Messages</h4>
                    <div class="card-tools">
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-label-info btn-round btn-sm">
                            <span class="btn-label">
                                <i class="fa fa-envelope"></i>
                            </span>
                            View All
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Status</th>
                                <th scope="col">Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\Contact::latest()->take(5)->get() as $contact)
                            <tr class="{{ !$contact->is_read ? 'table-warning' : '' }}">
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td><span class="badge badge-{{ $contact->is_read ? 'success' : 'warning' }}">{{ $contact->is_read ? 'Read' : 'Unread' }}</span></td>
                                <td>{{ $contact->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-link btn-primary btn-lg">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection