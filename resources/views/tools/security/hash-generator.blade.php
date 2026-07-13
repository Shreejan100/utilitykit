@extends('layouts.app')

@section('title', 'Hash Generator - MD5, SHA-1, SHA-256 Generator | UtilityKit')
@section('meta_description', 'Free hash generator for MD5, SHA-1, SHA-256, and SHA-512. Generate cryptographic hashes for passwords, files, and text verification.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Security Tools', 'url' => url('/security-tools')],
        ['label' => 'Hash Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Hash Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate cryptographic hashes (MD5, SHA-1, SHA-256, SHA-512) for text verification, password hashing, and data integrity checks.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="hashGenerator()">
            <!-- Input Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Text to Hash
                </label>
                <textarea 
                    x-model="input"
                    @input="generateAllHashes"
                    rows="4"
                    placeholder="Enter text to generate hashes..."
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="generateAllHashes"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    Generate Hashes
                </button>
                <button 
                    @click="clear"
                    class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
            </div>
            
            <!-- Hash Results -->
            <div x-show="input" x-cloak class="space-y-4">
                <!-- MD5 Hash -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-red-700 dark:text-red-300 flex items-center gap-2">
                            MD5
                            <span class="text-xs font-normal bg-red-200 dark:bg-red-900/40 px-2 py-0.5 rounded">128-bit</span>
                        </h3>
                        <button 
                            @click="copy(hashes.md5)"
                            class="p-1.5 text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 transition-colors"
                            title="Copy MD5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                        </button>
                    </div>
                    <code class="block text-xs font-mono text-red-900 dark:text-red-200 break-all" x-text="hashes.md5"></code>
                    <p class="text-xs text-red-600 dark:text-red-400 mt-2">⚠️ Not recommended for security purposes</p>
                </div>
                
                <!-- SHA-1 Hash -->
                <div class="bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-amber-700 dark:text-amber-300 flex items-center gap-2">
                            SHA-1
                            <span class="text-xs font-normal bg-amber-200 dark:bg-amber-900/40 px-2 py-0.5 rounded">160-bit</span>
                        </h3>
                        <button 
                            @click="copy(hashes.sha1)"
                            class="p-1.5 text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300 transition-colors"
                            title="Copy SHA-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                        </button>
                    </div>
                    <code class="block text-xs font-mono text-amber-900 dark:text-amber-200 break-all" x-text="hashes.sha1"></code>
                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-2">⚠️ Deprecated for security</p>
                </div>
                
                <!-- SHA-256 Hash -->
                <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-emerald-700 dark:text-emerald-300 flex items-center gap-2">
                            SHA-256
                            <span class="text-xs font-normal bg-emerald-200 dark:bg-emerald-900/40 px-2 py-0.5 rounded">256-bit</span>
                        </h3>
                        <button 
                            @click="copy(hashes.sha256)"
                            class="p-1.5 text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 transition-colors"
                            title="Copy SHA-256">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                        </button>
                    </div>
                    <code class="block text-xs font-mono text-emerald-900 dark:text-emerald-200 break-all" x-text="hashes.sha256"></code>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-2">✓ Recommended for most use cases</p>
                </div>
                
                <!-- SHA-512 Hash -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-blue-700 dark:text-blue-300 flex items-center gap-2">
                            SHA-512
                            <span class="text-xs font-normal bg-blue-200 dark:bg-blue-900/40 px-2 py-0.5 rounded">512-bit</span>
                        </h3>
                        <button 
                            @click="copy(hashes.sha512)"
                            class="p-1.5 text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors"
                            title="Copy SHA-512">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                        </button>
                    </div>
                    <code class="block text-xs font-mono text-blue-900 dark:text-blue-200 break-all" x-text="hashes.sha512"></code>
                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-2">✓ Maximum security</p>
                </div>
            </div>
            
            <!-- Toast Notification -->
            <div x-show="showToast" 
                 x-transition
                 @click="showToast = false"
                 class="fixed bottom-4 right-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 px-6 py-3 rounded-lg shadow-lg cursor-pointer z-50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400 dark:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-medium">Hash copied to clipboard!</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Understanding Hash Functions</h2>
        <div class="space-y-4 text-gray-700 dark:text-slate-300">
            <p>A cryptographic hash function is a mathematical algorithm that maps data of arbitrary size to a fixed-size string of bytes. The output (hash) is unique to each unique input.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="bg-gray-50 dark:bg-slate-800/50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Properties</h3>
                    <ul class="space-y-1 text-sm">
                        <li>• Deterministic (same input = same output)</li>
                        <li>• One-way function (cannot reverse)</li>
                        <li>• Avalanche effect (small change = big difference)</li>
                        <li>• Collision resistant</li>
                    </ul>
                </div>
                <div class="bg-gray-50 dark:bg-slate-800/50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Common Uses</h3>
                    <ul class="space-y-1 text-sm">
                        <li>• Password verification</li>
                        <li>• File integrity checks</li>
                        <li>• Digital signatures</li>
                        <li>• Blockchain technology</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Which Hash Should I Use?</h2>
        <div class="space-y-3 text-gray-700 dark:text-slate-300 text-sm">
            <div class="flex items-start gap-3">
                <span class="flex-shrink-0 w-16 text-emerald-600 dark:text-emerald-400 font-semibold">SHA-256</span>
                <span>Recommended for most applications. Good balance of security and performance. Widely supported.</span>
            </div>
            <div class="flex items-start gap-3">
                <span class="flex-shrink-0 w-16 text-blue-600 dark:text-blue-400 font-semibold">SHA-512</span>
                <span>Use when you need maximum security. Slower but more secure than SHA-256.</span>
            </div>
            <div class="flex items-start gap-3">
                <span class="flex-shrink-0 w-16 text-amber-600 dark:text-amber-400 font-semibold">SHA-1</span>
                <span>Deprecated for security purposes. Only use for legacy system compatibility.</span>
            </div>
            <div class="flex items-start gap-3">
                <span class="flex-shrink-0 w-16 text-red-600 dark:text-red-400 font-semibold">MD5</span>
                <span>Not secure. Only use for checksums, never for passwords or security.</span>
            </div>
        </div>
    </div>
    
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-8">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-gray-700 dark:text-slate-300">
                <strong>Important:</strong> Hash functions are one-way only. You cannot "decrypt" or reverse a hash back to the original text. For password storage, always use specialized password hashing functions like bcrypt, Argon2, or PBKDF2 instead of plain SHA-256.
            </div>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Password Generator"
                description="Generate strong passwords"
                icon="🔐"
                href="{{ url('/security-tools/password-generator') }}"
            />
            <x-tool-card 
                title="Base64 Encoder"
                description="Encode and decode Base64"
                icon="🔤"
                href="{{ url('/security-tools/base64-encoder-decoder') }}"
            />
            <x-tool-card 
                title="UUID Generator"
                description="Generate unique identifiers"
                icon="🆔"
                href="{{ url('/security-tools/uuid-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
<script>
function hashGenerator() {
    return {
        input: '',
        hashes: {
            md5: '',
            sha1: '',
            sha256: '',
            sha512: ''
        },
        showToast: false,
        
        async generateAllHashes() {
            if (!this.input) {
                this.hashes = { md5: '', sha1: '', sha256: '', sha512: '' };
                return;
            }
            
            this.hashes.md5 = CryptoJS.MD5(this.input).toString();
            this.hashes.sha1 = CryptoJS.SHA1(this.input).toString();
            this.hashes.sha256 = CryptoJS.SHA256(this.input).toString();
            this.hashes.sha512 = CryptoJS.SHA512(this.input).toString();
        },
        
        clear() {
            this.input = '';
            this.hashes = { md5: '', sha1: '', sha256: '', sha512: '' };
        },
        
        async copy(hash) {
            if (!hash) return;
            
            try {
                await navigator.clipboard.writeText(hash);
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy hash');
            }
        }
    }
}
</script>
@endpush
