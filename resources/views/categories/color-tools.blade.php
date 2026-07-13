@extends('layouts.app')

@section('title', 'Color Tools - Color Picker, Converter & Gradient Generator | UtilityKit')
@section('meta_description', 'Free online color tools including color picker, HEX to RGB converter, and CSS gradient generator for designers and developers.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">🎨</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Color Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Pick colors, convert between formats, and generate beautiful gradients for your design projects.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Color Tools']
    ]" />
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="Color Picker"
            description="Pick colors visually and get HEX, RGB, and HSL values instantly."
            icon="🎨"
            href="{{ url('/color-tools/color-picker') }}"
            badge="Popular"
        />
        
        <x-tool-card 
            title="HEX ↔ RGB Converter"
            description="Convert between HEX and RGB color formats bidirectionally."
            icon="🔄"
            href="{{ url('/color-tools/hex-rgb-converter') }}"
        />
        
        <x-tool-card 
            title="Gradient Generator"
            description="Create beautiful CSS gradients with live preview and copy code."
            icon="🌈"
            href="{{ url('/color-tools/gradient-generator') }}"
        />
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Perfect For</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <div class="text-3xl mb-3">🎨</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Designers</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Pick perfect colors for your UI/UX designs, branding, and visual projects.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">💻</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Developers</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Convert colors between formats and generate CSS code for your web projects.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🖼️</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Content Creators</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Create color palettes and gradients for graphics, videos, and social media.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
