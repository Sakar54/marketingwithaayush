<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title', 'Marketing With Aayush')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Styles -->
    @include('components.styles')
    
    @stack('styles')
</head>
<body class="antialiased bg-white">
    @include('components.navbar')
    @include('components.sidebar')
    
    <main class="w-full">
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