<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Marketing With Aayush – Digital Marketing, Social Media Strategy & Lead Generation Expert')</title>
    <meta name="description" content="@yield('description', 'I help businesses grow through strategic marketing, high-performing content, and consistent lead generation. Explore my services, case studies, and result-driven approach to social media, branding, and performance marketing.')">
    <meta name="keywords" content="@yield('keywords', 'digital marketer, social media marketing Nepal, lead generation specialist, performance marketing, content creation services, brand strategy expert, campaign management, website development Nepal, app development Nepal, Aayush digital marketing, marketing consultant, creative direction, paid ads specialist')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="author" content="Aayush Nepal">
    <meta name="geo.region" content="NP-BA">
    <meta name="geo.placename" content="Kathmandu">
    <meta name="geo.position" content="27.7172;85.3240">
    <meta name="ICBM" content="27.7172, 85.3240">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'Marketing With Aayush – Your Partner for Real Growth')">
    <meta property="og:description" content="@yield('og_description', 'I create data-driven marketing strategies, powerful content, and high-quality lead generation systems that help brands grow consistently.')">
    <meta property="og:image" content="@yield('og_image', asset('assets/og-image.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Marketing With Aayush">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@marketingwithaayush">
    <meta name="twitter:creator" content="@aayushnepal">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('og_title', 'Marketing With Aayush – Your Partner for Real Growth')">
    <meta name="twitter:description" content="@yield('og_description', 'I create data-driven marketing strategies, powerful content, and high-quality lead generation systems that help brands grow consistently.')">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/og-image.jpg'))">
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Person",
        "name": "Aayush Nepal",
        "jobTitle": "Digital Marketing Expert",
        "description": "Digital marketing expert specializing in social media strategy, lead generation, and performance marketing in Nepal",
        "url": "{{ url('/') }}",
        "sameAs": [
            "https://www.facebook.com/marketingwithaayush",
            "https://www.instagram.com/marketingwithaayush",
            "https://www.linkedin.com/in/aayush-nepal/"
        ],
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Kathmandu",
            "addressCountry": "Nepal"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+977-9861824111",
            "contactType": "Customer Service",
            "email": "aayushnepal@marketingwithaayush.com"
        },
        "offers": {
            "@type": "Offer",
            "description": "Digital Marketing Services including Social Media Marketing, Lead Generation, Content Creation, and Performance Marketing"
        }
    }
    </script>
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
    <link rel="icon" href="/favicon/favicon.ico" type="image/x-icon">
    <meta name="theme-color" content="#ffffff">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet" />
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" as="style">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" as="style">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- SEO Optimization -->
    @include('components.seo-optimization')
    
    <!-- Custom Styles -->
    @include('components.styles')
    
    @stack('styles')
</head>
<body class="antialiased bg-white">
    @include('components.navbar')
    @include('components.sidebar')
    
    <main class="w-full" role="main">
        @yield('content')
    </main>
    
    @include('components.footer')
    
    <!-- Scripts -->
    @include('components.scripts')
    @include('components.navigation-scripts')
    @include('components.form-validation')
    @stack('scripts')
</body>
</html>