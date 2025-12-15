@props([
    'title' => config('app.name'),
    'description' => env('SITE_DESCRIPTION'),
    'keywords' => env('SITE_KEYWORDS'),
    'image' => env('SITE_IMAGE'),
    'url' => request()->url(),
    'type' => 'website',
    'author' => env('SITE_AUTHOR'),
    'noindex' => false,
    'breadcrumbs' => []
])

<!-- Basic Meta Tags -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="author" content="{{ $author }}">
<meta name="robots" content="index, follow">
<meta name="googlebot" content="index, follow">

<!-- Open Graph Meta Tags -->
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="{{ env('SITE_NAME') }}">
<meta property="og:locale" content="en_US">

<!-- Twitter Card Meta Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="{{ env('TWITTER_HANDLE') }}">
<meta name="twitter:creator" content="{{ env('TWITTER_HANDLE') }}">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">

<!-- Additional SEO Meta Tags -->
<meta name="theme-color" content="#1f2937">
<meta name="msapplication-TileColor" content="#1f2937">
<link rel="canonical" href="{{ $url }}">

<!-- Enhanced SEO Meta Tags -->
<meta name="language" content="en">
<meta name="revisit-after" content="7 days">
<meta name="distribution" content="global">
<meta name="rating" content="general">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

@if(isset($noindex) && $noindex)
<meta name="robots" content="noindex, nofollow">
@endif

<!-- Preconnect for Performance -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://www.google-analytics.com">
<link rel="dns-prefetch" href="//www.googletagmanager.com">

<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ asset('images/icon_en.png') }}">

<!-- Google Analytics -->
@if(env('GOOGLE_ANALYTICS_ID'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ env('GOOGLE_ANALYTICS_ID') }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '{{ env('GOOGLE_ANALYTICS_ID') }}');
</script>
@endif

<!-- Google Site Verification -->
@if(env('GOOGLE_SITE_VERIFICATION'))
<meta name="google-site-verification" content="{{ env('GOOGLE_SITE_VERIFICATION') }}">
@endif

<!-- Schema.org JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "{{ $type === 'article' ? 'Article' : 'Organization' }}",
  @if($type === 'article')
  "headline": "{{ $title }}",
  "description": "{{ $description }}",
  "image": "{{ $image }}",
  "author": {
    "@type": "Person",
    "name": "{{ $author }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "{{ env('SITE_NAME') }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ env('SITE_LOGO') }}"
    }
  },
  "datePublished": "{{ now()->toISOString() }}",
  "dateModified": "{{ now()->toISOString() }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ $url }}"
  }
  @else
  "name": "{{ env('SITE_NAME') }}",
  "url": "{{ config('app.url') }}",
  "logo": {
    "@type": "ImageObject",
    "url": "{{ env('SITE_LOGO') }}"
  },
  "description": "{{ $description }}",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+977-XXXXXXXXX",
    "contactType": "customer service",
    "availableLanguage": ["English", "Nepali"]
  },
  "address": {
    "@type": "PostalAddress",
    "addressCountry": "NP",
    "addressLocality": "Kathmandu"
  },
  "sameAs": [
    "https://facebook.com/marketingwithaayush",
    "https://instagram.com/marketingwithaayush",
    "https://linkedin.com/in/aayush"
  ]
  @endif
}
</script>

<!-- Breadcrumb Schema (if breadcrumbs exist) -->
@if(isset($breadcrumbs) && count($breadcrumbs) > 1)
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    @foreach($breadcrumbs as $index => $breadcrumb)
    {
      "@type": "ListItem",
      "position": {{ $index + 1 }},
      "name": "{{ $breadcrumb['name'] }}",
      "item": "{{ $breadcrumb['url'] }}"
    }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>
@endif