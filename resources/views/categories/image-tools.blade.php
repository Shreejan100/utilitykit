@extends('layouts.app')

@section('title', 'Image Tools - Compress, Resize, Convert Images | UtilityKit')
@section('meta_description', 'Free online image tools to compress, resize, crop, and convert images between JPG, PNG, and WebP formats.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">🖼️</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Image Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Compress, resize, crop, and convert your images. Fast processing, no quality loss.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Image Tools']
    ]" />
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="Image Compressor"
            description="Reduce image file size without losing quality. Perfect for web optimization."
            icon="🗜️"
            href="{{ url('/image-tools/image-compressor') }}"
            badge="Popular"
        />
        
        <x-tool-card 
            title="Image Resizer"
            description="Resize images to specific dimensions while maintaining aspect ratio."
            icon="📐"
            href="{{ url('/image-tools/image-resizer') }}"
        />
        
        <x-tool-card 
            title="Image Cropper"
            description="Crop images to focus on specific areas with visual selection."
            icon="✂️"
            href="{{ url('/image-tools/image-cropper') }}"
        />
        
        <x-tool-card 
            title="JPG to PNG Converter"
            description="Convert JPG images to PNG format with transparency support."
            icon="🔄"
            href="{{ url('/image-tools/jpg-to-png') }}"
        />
        
        <x-tool-card 
            title="PNG to JPG Converter"
            description="Convert PNG images to JPG format for smaller file sizes."
            icon="🔁"
            href="{{ url('/image-tools/png-to-jpg') }}"
        />
        
        <x-tool-card 
            title="WebP Converter"
            description="Convert images to and from modern WebP format for best compression."
            icon="🌐"
            href="{{ url('/image-tools/webp-converter') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="Image Watermark"
            description="Add text or image watermarks to protect your photos."
            icon="©️"
            href="{{ url('/image-tools/image-watermark') }}"
        />
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Features</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 dark:text-slate-300">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span><strong>Fast Processing:</strong> All image operations are optimized for speed.</span>
            </div>
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><strong>High Quality:</strong> Maintain image quality with smart compression.</span>
            </div>
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span><strong>Privacy First:</strong> Images are processed securely and never stored.</span>
            </div>
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span><strong>Easy Download:</strong> Download processed images instantly.</span>
            </div>
        </div>
    </div>
</div>
@endsection
