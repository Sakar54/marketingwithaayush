<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('dashboard') }}" class="logo">
                <span class="text-white font-bold text-lg">
                    <span class="text-orange-400">Marketing</span><span class="text-white">With</span><span class="text-blue-400">Aayush</span>
                </span>
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Content Management</h4>
                </li>
                
                <li class="nav-item {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.blogs.index') }}">
                        <i class="fas fa-blog"></i>
                        <p>Blogs</p>
                        <span class="badge badge-success">{{ \App\Models\Blog::count() }}</span>
                    </a>
                </li>
                
                <li class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.services.index') }}">
                        <i class="fas fa-cogs"></i>
                        <p>Services</p>
                        <span class="badge badge-info">{{ \App\Models\Service::count() }}</span>
                    </a>
                </li>
                
                <li class="nav-item {{ request()->routeIs('admin.case-studies.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.case-studies.index') }}">
                        <i class="fas fa-briefcase"></i>
                        <p>Case Studies</p>
                        <span class="badge badge-warning">{{ \App\Models\CaseStudy::count() }}</span>
                    </a>
                </li>
                
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Analytics & Tracking</h4>
                </li>
                
                <li class="nav-item {{ request()->routeIs('conversions.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.conversions.index') }}">
                        <i class="fas fa-chart-line"></i>
                        <p>Conversions</p>
                        <span class="badge badge-danger">{{ \App\Models\ConversionEvent::count() }}</span>
                    </a>
                </li>
                
                <li class="nav-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.contacts.index') }}">
                        <i class="fas fa-envelope"></i>
                        <p>Contact Messages</p>
                        <span class="badge badge-primary">{{ \App\Models\Contact::where('is_read', false)->count() }}</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#analytics">
                        <i class="fas fa-analytics"></i>
                        <p>Analytics</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="analytics">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ route('admin.conversions.index') }}?event_name=PageView">
                                    <span class="sub-item">Page Views</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.conversions.index') }}?event_name=Purchase">
                                    <span class="sub-item">Purchases</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.conversions.index') }}?event_name=Lead">
                                    <span class="sub-item">Leads</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.conversions.index') }}?event_name=Contact">
                                    <span class="sub-item">Contacts</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Settings</h4>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}">
                        <i class="fas fa-user-cog"></i>
                        <p>Profile Settings</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ url('/') }}" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        <p>View Website</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->