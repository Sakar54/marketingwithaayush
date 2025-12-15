@if(isset($breadcrumbs) && count($breadcrumbs) > 0)
<nav aria-label="Breadcrumb" class="py-4 px-4 sm:px-6 md:px-12 lg:px-16 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <ol class="flex items-center space-x-2 text-sm" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="{{ route('home') }}" class="text-peacock hover:text-orange-500 transition-colors" itemprop="item">
                    <span itemprop="name">Home</span>
                </a>
                <meta itemprop="position" content="1" />
            </li>
            @foreach($breadcrumbs as $index => $breadcrumb)
                <li class="flex items-center" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    @if($loop->last)
                        <span class="text-gray-600 font-medium" itemprop="name">{{ $breadcrumb['name'] }}</span>
                    @else
                        <a href="{{ $breadcrumb['url'] }}" class="text-peacock hover:text-orange-500 transition-colors" itemprop="item">
                            <span itemprop="name">{{ $breadcrumb['name'] }}</span>
                        </a>
                    @endif
                    <meta itemprop="position" content="{{ $index + 2 }}" />
                </li>
            @endforeach
        </ol>
    </div>
</nav>
@endif