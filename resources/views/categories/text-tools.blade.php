@extends('layouts.app')

@section('title', 'Text Tools - Word Counter, Case Converter & More | UtilityKit')
@section('meta_description', 'Free online text tools including word counter, character counter, and case converter. Process text instantly in your browser.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Category Header -->
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">📝</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Text Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Powerful text processing utilities for writers, students, and content creators. Count words, convert case, and manipulate text instantly.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools']
    ]" />
    
    <!-- Tools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="✨ Stylish Font Generator"
            description="Create fancy text with 30+ cool Unicode fonts for Instagram, TikTok, and social media."
            icon="✨"
            href="{{ url('/text-tools/stylish-font-generator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="Word Counter"
            description="Count words, characters, sentences, and paragraphs. Includes reading time and speaking time estimation."
            icon="📊"
            href="{{ url('/text-tools/word-counter') }}"
            badge="Popular"
        />
        
        <x-tool-card 
            title="Character Counter"
            description="Count individual characters including or excluding spaces and special characters."
            icon="🔤"
            href="{{ url('/text-tools/character-counter') }}"
        />
        
        <x-tool-card 
            title="👻 Invisible Character"
            description="Generate invisible characters for blank names in games and social media."
            icon="👻"
            href="{{ url('/text-tools/invisible-character') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="Text Case Converter"
            description="Convert text between UPPERCASE, lowercase, Title Case, Sentence case, and aLtErNaTiNg case."
            icon="🔠"
            href="{{ url('/text-tools/case-converter') }}"
        />
        
        <x-tool-card 
            title="🔮 Bubble Text Generator"
            description="Create circled letter text (Ⓐ Ⓑ Ⓒ) for unique styling."
            icon="🔮"
            href="{{ url('/text-tools/bubble-text-generator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="😈 Zalgo Text Generator"
            description="Create glitchy, corrupted text effects perfect for memes and fun."
            icon="😈"
            href="{{ url('/text-tools/zalgo-text-generator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="🔧 Text Manipulator"
            description="Sort lines, reverse text, trim spaces, remove empty lines - 8 powerful operations."
            icon="🔧"
            href="{{ url('/text-tools/text-manipulator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="Lorem Ipsum Generator"
            description="Generate placeholder text for your designs and mockups."
            icon="📝"
            href="{{ url('/text-tools/lorem-ipsum-generator') }}"
        />
        
        <x-tool-card 
            title="Random Number Generator"
            description="Generate random numbers within a specified range for various purposes."
            icon="🎲"
            href="{{ url('/text-tools/random-number-generator') }}"
        />
        
        <x-tool-card 
            title="Random Name Picker"
            description="Randomly pick names from a list for drawings, selections, and decisions."
            icon="🎯"
            href="{{ url('/text-tools/random-name-picker') }}"
        />
    </div>
    
    <!-- Why Use These Tools Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Why Use Our Text Tools?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 dark:text-slate-300">
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Real-time Processing</h3>
                    <p class="text-sm">See results instantly as you type or paste text. No waiting, no loading screens.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">100% Private</h3>
                    <p class="text-sm">All text processing happens in your browser. Your text never touches our servers.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Mobile Friendly</h3>
                    <p class="text-sm">Works perfectly on phones, tablets, and desktops. Use it anywhere.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Always Free</h3>
                    <p class="text-sm">No sign-up required. No premium plans. All features are completely free.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Use Cases Section -->
    <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Common Use Cases</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <div class="text-3xl mb-3">✍️</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Writers & Authors</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Track word counts for manuscripts, essays, and blog posts. Stay within character limits for social media.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🎓</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Students</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Ensure your essays meet assignment requirements. Check if your work fits within word count limits.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">📱</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Content Creators</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Optimize posts for Twitter, LinkedIn, and other platforms with strict character limits.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Related Categories -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Explore Other Categories</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ url('/calculator-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🧮</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Calculator Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Age, BMI, and financial calculators</p>
            </a>
            <a href="{{ url('/security-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🔒</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Security Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Passwords, hashes, and encoders</p>
            </a>
            <a href="{{ url('/color-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🎨</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Color Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Pickers, converters, and gradients</p>
            </a>
            <a href="{{ url('/image-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🖼️</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Image Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Compress, resize, and convert images</p>
            </a>
        </div>
    </div>
</div>
@endsection
