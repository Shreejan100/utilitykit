<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Professional multi-tool utility web application for text processing, calculations, security tools, image editing, QR codes, SEO, and PDF utilities.')">
    <title>@yield('title', 'Utility Tools - Professional Online Tools')</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Fonts: Inter from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN (for rapid prototyping, switch to build process in production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary': {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        },
                        'dark-bg': '#0f172a',
                        'dark-surface': '#1e293b',
                        'dark-border': '#334155',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- Alpine.js for lightweight interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Dark mode initialization (must run before page render to avoid flash) -->
    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    
    <!-- Custom styles -->
    <style>
        [x-cloak] { display: none !important; }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }
        
        /* Focus visible styles for better accessibility */
        *:focus-visible {
            outline: 2px solid #6366f1;
            outline-offset: 2px;
        }
        
        /* Loading bar styles */
        .loading-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #ec4899);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
            z-index: 9999;
        }
        
        .loading-bar.loading {
            animation: loadingProgress 1.5s ease-in-out infinite;
        }
        
        @keyframes loadingProgress {
            0% { transform: scaleX(0); }
            50% { transform: scaleX(0.7); }
            100% { transform: scaleX(1); opacity: 0; }
        }
        
        /* Page transition fade */
        .page-transition {
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Smooth link hover effect */
        a {
            transition: all 0.15s ease;
        }
        
        /* Skeleton loading animation */
        @keyframes shimmer {
            0% { background-position: -468px 0; }
            100% { background-position: 468px 0; }
        }
        
        .skeleton {
            animation: shimmer 1.2s ease-in-out infinite;
            background: linear-gradient(to right, #f0f0f0 8%, #e0e0e0 18%, #f0f0f0 33%);
            background-size: 800px 104px;
        }
        
        .dark .skeleton {
            background: linear-gradient(to right, #1e293b 8%, #334155 18%, #1e293b 33%);
        }
        
        /* Instant page feedback */
        a:active {
            transform: scale(0.98);
        }
    </style>
    
    @stack('styles')
</head>
<body class="h-full bg-gray-50 text-gray-900 dark:bg-dark-bg dark:text-slate-100 transition-colors duration-200" 
      x-data="{ 
          darkMode: localStorage.getItem('darkMode') === 'true' || false, 
          mobileMenuOpen: false,
          loading: false
      }" 
      x-init="$watch('darkMode', val => { localStorage.setItem('darkMode', val); document.documentElement.classList.toggle('dark', val) })">
    
    <!-- Loading Bar -->
    <div class="loading-bar" :class="{ 'loading': loading }"></div>
    
    <!-- Header -->
    @include('partials.header')
    
    <!-- Main Content -->
    <main class="min-h-screen page-transition">
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('partials.footer')
    
    <!-- Global Loading Script -->
    <script>
        // Show loading bar when navigating to internal links
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('a[href^="/"], a[href^="{{ url('/') }}"]');
            
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Skip if opening in new tab or is a download link
                    if (e.ctrlKey || e.metaKey || e.shiftKey || this.target === '_blank' || this.hasAttribute('download')) {
                        return;
                    }
                    
                    // Skip if it's an anchor link on the same page
                    const href = this.getAttribute('href');
                    if (href && href.startsWith('#')) {
                        return;
                    }
                    
                    // Show loading state immediately for instant feedback
                    requestAnimationFrame(() => {
                        const loadingEl = document.querySelector('.loading-bar');
                        if (loadingEl) {
                            loadingEl.classList.add('loading');
                        }
                        
                        // Add subtle fade effect
                        document.body.style.transition = 'opacity 0.2s ease';
                        document.body.style.opacity = '0.9';
                    });
                });
            });
            
            // Hide loading bar when page loads
            window.addEventListener('pageshow', function() {
                const loadingEl = document.querySelector('.loading-bar');
                if (loadingEl) {
                    loadingEl.classList.remove('loading');
                }
                document.body.style.opacity = '1';
            });
            
            // Prefetch links on hover for faster navigation
            let prefetchTimer;
            links.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    const href = this.getAttribute('href');
                    if (!href || href.startsWith('#') || this.hasAttribute('data-no-prefetch')) {
                        return;
                    }
                    
                    // Prefetch after 100ms hover (reduces unnecessary prefetches)
                    prefetchTimer = setTimeout(() => {
                        const prefetchLink = document.createElement('link');
                        prefetchLink.rel = 'prefetch';
                        prefetchLink.href = href;
                        document.head.appendChild(prefetchLink);
                    }, 100);
                });
                
                link.addEventListener('mouseleave', function() {
                    clearTimeout(prefetchTimer);
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
