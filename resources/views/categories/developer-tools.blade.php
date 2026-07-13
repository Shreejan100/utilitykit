@extends('layouts.app')

@section('title', 'Developer Tools - Regex, JSON, Formatters & More | UtilityKit')
@section('meta_description', 'Free developer tools including regex tester, JSON formatter, code beautifiers, minifiers, and more. Built for developers.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Category Header -->
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">💻</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Developer Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Essential tools for developers - test regex, format code, convert timestamps, and more. All client-side for privacy.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Developer Tools']
    ]" />
    
    <!-- Tools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="🔍 Regex Tester"
            description="Test and debug regular expressions with match highlighting and detailed results."
            icon="🔍"
            href="{{ url('/developer-tools/regex-tester') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="📋 JSON Formatter"
            description="Format, validate, and beautify JSON data instantly."
            icon="📋"
            href="{{ url('/developer-tools/json-formatter') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="⏰ Timestamp Converter"
            description="Convert Unix timestamps to human-readable dates and vice versa."
            icon="⏰"
            href="{{ url('/developer-tools/timestamp-converter') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="⏱️ Cron Expression Generator"
            description="Generate and test cron expressions with visual builder."
            icon="⏱️"
            href="{{ url('/developer-tools/cron-generator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="🎨 CSS Formatter"
            description="Format and beautify CSS code for better readability."
            icon="🎨"
            href="{{ url('/developer-tools/css-formatter') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="📦 Code Minifier"
            description="Minify HTML, CSS, and JavaScript for production."
            icon="📦"
            href="{{ url('/developer-tools/code-minifier') }}"
            badge="New"
        />
    </div>
    
    <!-- Why Use These Tools Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Why Use Our Developer Tools?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 dark:text-slate-300">
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Privacy First</h3>
                    <p class="text-sm">All processing happens in your browser. Your code never leaves your device.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Instant Results</h3>
                    <p class="text-sm">No server delays. Process your code instantly with client-side JavaScript.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">No Installation</h3>
                    <p class="text-sm">Access all tools directly in your browser. No downloads or setup required.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Always Free</h3>
                    <p class="text-sm">No limits, no premium tiers. All developer tools are completely free.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Developer Workflow Section -->
    <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Common Developer Workflows</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <div class="text-3xl mb-3">🔍</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Testing & Debugging</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Test regex patterns, validate JSON data, and debug expressions before deploying to production.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🎨</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Code Formatting</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Beautify and minify HTML, CSS, and JavaScript for development and production.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🔄</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Data Conversion</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Convert between timestamps, formats, and encodings quickly and accurately.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Related Categories -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Explore Other Categories</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ url('/security-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🔒</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Security Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Password generators, hash tools</p>
            </a>
            <a href="{{ url('/text-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">📝</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Text Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Word counter, text manipulation</p>
            </a>
            <a href="{{ url('/color-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🎨</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Color Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Color picker, converters</p>
            </a>
            <a href="{{ url('/seo-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🚀</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">SEO Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Meta tags, URL encoders</p>
            </a>
        </div>
    </div>
</div>
@endsection
