@extends('layouts.app')

@section('title', 'Gaming Tools - PUBG, Free Fire, BGMI Name Generators | UtilityKit')
@section('meta_description', 'Free gaming tools including stylish name generators for PUBG, Free Fire, BGMI, and clan name generators.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Category Header -->
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">🎮</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Gaming Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Create stylish gaming names for PUBG, Free Fire, BGMI, and more. Stand out with unique names and symbols.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Gaming Tools']
    ]" />
    
    <!-- Tools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="🎮 PUBG Name Generator"
            description="Generate stylish PUBG Mobile names with cool symbols and fonts for 2026."
            icon="🎮"
            href="{{ url('/gaming-tools/pubg-name-generator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="🔥 Free Fire Name Generator"
            description="Create unique Free Fire nicknames with special characters and styles."
            icon="🔥"
            href="{{ url('/gaming-tools/free-fire-name-generator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="⚔️ BGMI Name Generator"
            description="Generate stylish Battlegrounds Mobile India (BGMI) names instantly."
            icon="⚔️"
            href="{{ url('/gaming-tools/bgmi-name-generator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="👥 Clan Name Generator"
            description="Create unique clan, team, and guild names for any game."
            icon="👥"
            href="{{ url('/gaming-tools/clan-name-generator') }}"
            badge="New"
        />
    </div>
    
    <!-- Why Use These Tools Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Why Use Our Gaming Tools?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 dark:text-slate-300">
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Instant Generation</h3>
                    <p class="text-sm">Get 20+ stylish name variations instantly with one click.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Game Compatible</h3>
                    <p class="text-sm">All names use Unicode characters that work in PUBG, Free Fire, and other games.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Unique Symbols</h3>
                    <p class="text-sm">Access special symbols like ×, ツ, ⚡, ★, ♛, ༒ that make your name stand out.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Always Free</h3>
                    <p class="text-sm">No registration required. Generate unlimited gaming names completely free.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Popular Games Section -->
    <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Popular Mobile Games</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <div class="text-3xl mb-3">🎮</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">PUBG Mobile</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    PlayerUnknown's Battlegrounds Mobile - one of the most popular battle royale games worldwide.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🔥</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Free Fire</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Garena Free Fire - fast-paced battle royale game with millions of players globally.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">⚔️</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">BGMI</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Battlegrounds Mobile India - the Indian version of PUBG Mobile with exclusive features.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Related Categories -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Explore Other Categories</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ url('/text-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">📝</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Text Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Stylish fonts and text manipulation</p>
            </a>
            <a href="{{ url('/image-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🖼️</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Image Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Compress, resize, and edit images</p>
            </a>
            <a href="{{ url('/qr-barcode-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">📱</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">QR & Barcode</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Generate and scan codes</p>
            </a>
            <a href="{{ url('/security-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
                <div class="text-4xl mb-3">🔒</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 mb-1">Security Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Passwords and encryption</p>
            </a>
        </div>
    </div>
</div>
@endsection
