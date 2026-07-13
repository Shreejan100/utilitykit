@extends('layouts.app')

@section('title', 'JWT Decoder - Decode JSON Web Tokens | UtilityKit')
@section('meta_description', 'Free JWT decoder tool. Decode and inspect JSON Web Tokens (JWT) to view header, payload, and signature details instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Security Tools', 'url' => url('/security-tools')],
        ['label' => 'JWT Decoder']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">JWT Decoder</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Decode and inspect JSON Web Tokens (JWT) to view header, payload, and signature details. Perfect for debugging authentication tokens.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="jwtDecoder()">
            <!-- JWT Input -->
            <div class="mb-6">
                <label for="jwt" class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Paste Your JWT Token
                </label>
                <textarea 
                    id="jwt"
                    x-model="jwtToken"
                    @input="decodeToken"
                    rows="4"
                    placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c"
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none font-mono text-sm"
                ></textarea>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="pasteFromClipboard"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    Paste from Clipboard
                </button>
                <button 
                    @click="clearToken"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                    Clear
                </button>
                <button 
                    @click="useSample"
                    class="px-5 py-2.5 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Try Sample
                </button>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-red-800 dark:text-red-300" x-text="error"></p>
                </div>
            </div>
            
            <!-- Decoded Results -->
            <div x-show="decoded.header" x-cloak>
                <!-- Token Structure -->
                <div class="mb-6 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Token Structure</h3>
                    <div class="flex flex-col gap-2 text-xs font-mono">
                        <div class="flex items-start gap-2">
                            <span class="text-red-600 dark:text-red-400 font-semibold">HEADER:</span>
                            <span class="text-gray-700 dark:text-slate-300 break-all" x-text="parts[0]"></span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-purple-600 dark:text-purple-400 font-semibold">PAYLOAD:</span>
                            <span class="text-gray-700 dark:text-slate-300 break-all" x-text="parts[1]"></span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-blue-600 dark:text-blue-400 font-semibold">SIGNATURE:</span>
                            <span class="text-gray-700 dark:text-slate-300 break-all" x-text="parts[2]"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Header</h3>
                        <button 
                            @click="copyToClipboard(JSON.stringify(decoded.header, null, 2), 'header')"
                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-md hover:bg-gray-50 dark:hover:bg-slate-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Copy
                        </button>
                    </div>
                    <pre class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-lg p-4 text-sm font-mono text-gray-900 dark:text-white overflow-x-auto"><code x-text="JSON.stringify(decoded.header, null, 2)"></code></pre>
                </div>
                
                <!-- Payload -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Payload</h3>
                        <button 
                            @click="copyToClipboard(JSON.stringify(decoded.payload, null, 2), 'payload')"
                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-md hover:bg-gray-50 dark:hover:bg-slate-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Copy
                        </button>
                    </div>
                    <pre class="bg-purple-50 dark:bg-purple-900/10 border border-purple-200 dark:border-purple-800 rounded-lg p-4 text-sm font-mono text-gray-900 dark:text-white overflow-x-auto"><code x-text="JSON.stringify(decoded.payload, null, 2)"></code></pre>
                    
                    <!-- Claims Information -->
                    <div class="mt-4 space-y-2">
                        <template x-if="decoded.payload.iat">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600 dark:text-slate-400">Issued At (iat):</span>
                                <span class="font-medium text-gray-900 dark:text-white" x-text="formatTimestamp(decoded.payload.iat)"></span>
                            </div>
                        </template>
                        <template x-if="decoded.payload.exp">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600 dark:text-slate-400">Expires At (exp):</span>
                                <span class="font-medium" :class="isExpired(decoded.payload.exp) ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white'" x-text="formatTimestamp(decoded.payload.exp)"></span>
                            </div>
                        </template>
                        <template x-if="decoded.payload.exp">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600 dark:text-slate-400">Status:</span>
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-medium" :class="isExpired(decoded.payload.exp) ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300'">
                                    <span x-text="isExpired(decoded.payload.exp) ? 'Expired' : 'Valid'"></span>
                                </span>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- Signature -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Signature</h3>
                    <div class="bg-blue-50 dark:bg-blue-900/10 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                        <p class="text-sm font-mono text-gray-900 dark:text-white break-all mb-3" x-text="parts[2]"></p>
                        <p class="text-xs text-gray-600 dark:text-slate-400">
                            ⚠️ This tool only decodes the JWT. It does not verify the signature. Always verify tokens on your server.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Info Box -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-8">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-gray-700 dark:text-slate-300">
                <strong>Privacy Notice:</strong> All JWT decoding happens locally in your browser. Your tokens are never sent to any server or stored anywhere.
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the JWT Decoder</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Paste your JWT token into the text area, or click "Try Sample" to see an example</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>The token will be automatically decoded into header, payload, and signature sections</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Copy" buttons to copy individual sections to your clipboard</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Check the expiration status and timestamp details in the payload section</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is a JWT?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    JWT (JSON Web Token) is a compact, URL-safe means of representing claims to be transferred between two parties. It's commonly used for authentication and authorization in web applications.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this tool verify JWT signatures?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, this tool only decodes and displays JWT contents. It does not verify signatures. JWT verification should always be done on your server using the appropriate secret key.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What are the three parts of a JWT?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    A JWT consists of three parts: Header (algorithm and token type), Payload (claims/data), and Signature (verification code). These are Base64-encoded and separated by dots.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is it safe to decode JWTs in a browser?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    JWTs are Base64-encoded, not encrypted. Anyone can decode them without a secret. Only use this tool for debugging purposes and avoid pasting production tokens with sensitive data.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Base64 Encoder/Decoder"
                description="Encode and decode Base64 strings"
                icon="🔄"
                href="{{ url('/security-tools/base64-encoder-decoder') }}"
            />
            <x-tool-card 
                title="Hash Generator"
                description="Generate MD5, SHA-1, SHA-256, SHA-512 hashes"
                icon="#️⃣"
                href="{{ url('/security-tools/hash-generator') }}"
            />
            <x-tool-card 
                title="Password Generator"
                description="Generate secure random passwords"
                icon="🔐"
                href="{{ url('/security-tools/password-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function jwtDecoder() {
    return {
        jwtToken: '',
        decoded: {
            header: null,
            payload: null
        },
        parts: [],
        error: '',
        
        decodeToken() {
            this.error = '';
            this.decoded = { header: null, payload: null };
            this.parts = [];
            
            if (!this.jwtToken || !this.jwtToken.trim()) {
                return;
            }
            
            try {
                // Split token into parts
                this.parts = this.jwtToken.trim().split('.');
                
                if (this.parts.length !== 3) {
                    throw new Error('Invalid JWT format. Token must have 3 parts separated by dots.');
                }
                
                // Decode header
                this.decoded.header = JSON.parse(this.base64UrlDecode(this.parts[0]));
                
                // Decode payload
                this.decoded.payload = JSON.parse(this.base64UrlDecode(this.parts[1]));
                
            } catch (err) {
                this.error = err.message || 'Invalid JWT token. Please check your input and try again.';
                this.decoded = { header: null, payload: null };
                this.parts = [];
            }
        },
        
        base64UrlDecode(str) {
            // Replace URL-safe characters
            let base64 = str.replace(/-/g, '+').replace(/_/g, '/');
            
            // Add padding if needed
            const pad = base64.length % 4;
            if (pad) {
                if (pad === 1) {
                    throw new Error('Invalid Base64 string');
                }
                base64 += new Array(5 - pad).join('=');
            }
            
            // Decode
            return decodeURIComponent(escape(atob(base64)));
        },
        
        formatTimestamp(timestamp) {
            const date = new Date(timestamp * 1000);
            return date.toLocaleString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
        },
        
        isExpired(exp) {
            return Date.now() >= exp * 1000;
        },
        
        async pasteFromClipboard() {
            try {
                const text = await navigator.clipboard.readText();
                this.jwtToken = text.trim();
                this.decodeToken();
            } catch (err) {
                alert('Failed to read from clipboard. Please paste manually.');
            }
        },
        
        clearToken() {
            this.jwtToken = '';
            this.decoded = { header: null, payload: null };
            this.parts = [];
            this.error = '';
        },
        
        useSample() {
            this.jwtToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyLCJleHAiOjE5MTYyMzkwMjIsImVtYWlsIjoiam9obkBleGFtcGxlLmNvbSIsInJvbGUiOiJhZG1pbiJ9.3K2f0gKZ5YuQcZ7cA3oNqJ0vYJ6mX8cF9Jc3jZ8jPvQ';
            this.decodeToken();
        },
        
        async copyToClipboard(text, section) {
            try {
                await navigator.clipboard.writeText(text);
                this.showToast(`${section.charAt(0).toUpperCase() + section.slice(1)} copied to clipboard!`);
            } catch (err) {
                alert('Failed to copy to clipboard');
            }
        },
        
        showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-emerald-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 animate-fade-in';
            toast.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>${message}</span>
            `;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
    }
}
</script>
@endpush
