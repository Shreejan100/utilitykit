@extends('layouts.app')

@section('title', 'Security Tools - Password Generator, Hash Tools & More | UtilityKit')
@section('meta_description', 'Free online security tools including password generator, hash generator, Base64 encoder, UUID generator, and JWT decoder.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">🔒</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Security Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Generate strong passwords, create hashes, encode data, and more. All processing happens in your browser.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Security Tools']
    ]" />
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="Password Generator"
            description="Create strong, random passwords with customizable length and character options."
            icon="🔐"
            href="{{ url('/security-tools/password-generator') }}"
            badge="Popular"
        />
        
        <x-tool-card 
            title="Password Strength Checker"
            description="Check password strength with visual feedback and security recommendations."
            icon="🛡️"
            href="{{ url('/security-tools/password-strength-checker') }}"
        />
        
        <x-tool-card 
            title="UUID Generator"
            description="Generate unique identifiers (UUID v4) for databases and applications."
            icon="🆔"
            href="{{ url('/security-tools/uuid-generator') }}"
        />
        
        <x-tool-card 
            title="Base64 Encoder/Decoder"
            description="Encode or decode text and data using Base64 encoding format."
            icon="🔤"
            href="{{ url('/security-tools/base64-encoder-decoder') }}"
        />
        
        <x-tool-card 
            title="Hash Generator"
            description="Generate MD5 and SHA-256 hashes for text and password verification."
            icon="#️⃣"
            href="{{ url('/security-tools/hash-generator') }}"
        />
        
        <x-tool-card 
            title="JWT Decoder"
            description="Decode and inspect JSON Web Tokens (JWT) to view header and payload."
            icon="🎫"
            href="{{ url('/security-tools/jwt-decoder') }}"
        />
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Privacy & Security Notice</h2>
        <div class="space-y-4 text-gray-700 dark:text-slate-300">
            <p class="flex items-start gap-3">
                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><strong>100% Client-Side Processing:</strong> All security tools run entirely in your browser. Your passwords, tokens, and data never touch our servers.</span>
            </p>
            <p class="flex items-start gap-3">
                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><strong>No Data Storage:</strong> We don't log, store, or transmit any of your sensitive information.</span>
            </p>
            <p class="flex items-start gap-3">
                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><strong>Open Source Algorithms:</strong> We use standard cryptographic libraries and open algorithms.</span>
            </p>
        </div>
    </div>
</div>
@endsection
