@extends('layouts.app')

@section('title', 'UtilityKit - Professional Online Tools for Everyday Tasks')
@section('meta_description', 'Free online tools for text processing, calculations, security, image editing, QR codes, SEO, and PDF utilities. Fast, private, and professional.')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-32">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-5xl sm:text-6xl font-bold text-gray-900 dark:text-white mb-6 leading-tight">
                Professional Tools for <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-primary-400">Everyday Tasks</span>
            </h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 mb-8 leading-relaxed">
                Fast, free, and privacy-focused online utilities. No sign-up required, all processing happens in your browser.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#tools" class="inline-flex items-center px-8 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-lg shadow-sm transition-colors duration-150">
                    Browse All Tools
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </a>
                <a href="{{ url('/text-tools/word-counter') }}" class="inline-flex items-center px-8 py-3 bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-900 dark:text-white font-semibold rounded-lg transition-colors duration-150">
                    Try Word Counter
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Featured Tools Section -->
<div class="bg-white dark:bg-dark-bg py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">Most Popular Tools</h2>
            <p class="text-lg text-gray-600 dark:text-slate-400">Quick access to our most-used utilities</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <x-tool-card 
                title="Word Counter"
                description="Count words, characters, sentences, and reading time"
                icon="📝"
                href="{{ url('/text-tools/word-counter') }}"
                badge="Popular"
            />
            <x-tool-card 
                title="PUBG Name Generator"
                description="Generate stylish PUBG names with cool symbols"
                icon="🎮"
                href="{{ url('/gaming-tools/pubg-name-generator') }}"
                badge="New"
            />
            <x-tool-card 
                title="Image Compressor"
                description="Reduce image file size without quality loss"
                icon="🗜️"
                href="{{ url('/image-tools/image-compressor') }}"
                badge="Popular"
            />
            <x-tool-card 
                title="Password Generator"
                description="Create strong, secure passwords instantly"
                icon="🔐"
                href="{{ url('/security-tools/password-generator') }}"
                badge="Popular"
            />
        </div>
    </div>
</div>

<!-- Categories Grid Section -->
<div id="tools" class="bg-gray-50 dark:bg-dark-surface py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">Browse by Category</h2>
            <p class="text-lg text-gray-600 dark:text-slate-400">Explore all 63 professional tools organized by category</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Text Tools Category -->
            <a href="{{ url('/text-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">📝</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Text Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Word counters, case converters, and text utilities
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 11 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Calculator Tools Category -->
            <a href="{{ url('/calculator-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">🧮</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Calculator Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Age, BMI, percentage, and financial calculators
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 6 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Security Tools Category -->
            <a href="{{ url('/security-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">🔒</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Security Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Password generators, hash tools, and encoders
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 6 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Color Tools Category -->
            <a href="{{ url('/color-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">🎨</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Color Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Color pickers, converters, and gradient generators
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 3 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Image Tools Category -->
            <a href="{{ url('/image-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">🖼️</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Image Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Compress, resize, crop, and convert images
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 5 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- QR & Barcode Tools Category -->
            <a href="{{ url('/qr-barcode-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">📱</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    QR & Barcode
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Generate and scan QR codes and barcodes
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 4 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- SEO Tools Category -->
            <a href="{{ url('/seo-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">🚀</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    SEO Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Meta tags, sitemaps, and SEO optimization
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 5 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- PDF Tools Category -->
            <a href="{{ url('/pdf-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">📄</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    PDF Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Merge, split, and manipulate PDF files
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 4 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Gaming Tools Category -->
            <a href="{{ url('/gaming-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">🎮</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Gaming Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    PUBG, Free Fire, BGMI, and clan name generators
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 4 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Developer Tools Category -->
            <a href="{{ url('/developer-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">💻</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Developer Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    Regex tester, JSON formatter, code beautifiers
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 6 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Student Tools Category -->
            <a href="{{ url('/student-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">🎓</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Student Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    CGPA calculator, attendance tracker, grade tools
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 6 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            
            <!-- Finance Tools Category -->
            <a href="{{ url('/finance-tools') }}" class="group bg-white dark:bg-dark-bg border border-gray-200 dark:border-dark-border rounded-lg p-8 hover:shadow-lg hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-5xl mb-4">💰</div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">
                    Finance Tools
                </h3>
                <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">
                    SIP, GST, salary & discount calculators
                </p>
                <div class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-400">
                    <span>View 5 tools</span>
                    <svg class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="bg-white dark:bg-dark-bg py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">Why Choose UtilityKit?</h2>
            <p class="text-lg text-gray-600 dark:text-slate-400">Built with privacy, speed, and user experience in mind</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Privacy First</h3>
                <p class="text-gray-600 dark:text-slate-400">
                    All processing happens in your browser. Your data never touches our servers.
                </p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Lightning Fast</h3>
                <p class="text-gray-600 dark:text-slate-400">
                    Instant results with no loading screens. Built for speed and efficiency.
                </p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Always Free</h3>
                <p class="text-gray-600 dark:text-slate-400">
                    No hidden fees, no premium tiers. All tools are completely free to use.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
