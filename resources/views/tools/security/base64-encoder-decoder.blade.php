@extends('layouts.app')

@section('title', 'Base64 Encoder & Decoder - Encode and Decode Base64 | UtilityKit')
@section('meta_description', 'Free Base64 encoder and decoder. Convert text to Base64 encoding or decode Base64 strings back to text instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Security Tools', 'url' => url('/security-tools')],
        ['label' => 'Base64 Encoder/Decoder']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Base64 Encoder & Decoder</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Encode text to Base64 or decode Base64 strings back to plain text. Useful for data transmission and storage.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="base64Tool()">
            <!-- Mode Toggle -->
            <div class="mb-6 flex items-center justify-center gap-2 bg-gray-100 dark:bg-slate-800 p-1 rounded-lg w-fit mx-auto">
                <button 
                    @click="mode = 'encode'" 
                    :class="mode === 'encode' ? 'bg-white dark:bg-slate-700 shadow-sm' : ''"
                    class="px-6 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-slate-300 transition-all">
                    Encode
                </button>
                <button 
                    @click="mode = 'decode'" 
                    :class="mode === 'decode' ? 'bg-white dark:bg-slate-700 shadow-sm' : ''"
                    class="px-6 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-slate-300 transition-all">
                    Decode
                </button>
            </div>
            
            <!-- Input Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    <span x-show="mode === 'encode'">Text to Encode</span>
                    <span x-show="mode === 'decode'" x-cloak>Base64 String to Decode</span>
                </label>
                <textarea 
                    x-model="input"
                    rows="6"
                    :placeholder="mode === 'encode' ? 'Enter your text here...' : 'Enter Base64 string here...'"
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"
                    :class="mode === 'decode' ? 'font-mono text-sm' : ''"></textarea>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="process"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    <span x-show="mode === 'encode'">Encode to Base64</span>
                    <span x-show="mode === 'decode'" x-cloak>Decode from Base64</span>
                </button>
                <button 
                    @click="clear"
                    class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
                <button 
                    @click="swap"
                    x-show="output"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                    </svg>
                    Swap
                </button>
            </div>
            
            <!-- Result Display -->
            <div x-show="output" x-cloak class="mt-6">
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            <span x-show="mode === 'encode'">Base64 Encoded Result</span>
                            <span x-show="mode === 'decode'" x-cloak>Decoded Text</span>
                        </h3>
                        <button 
                            @click="copyOutput"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-md hover:bg-gray-50 dark:hover:bg-slate-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                            Copy
                        </button>
                    </div>
                    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-dark-border rounded-lg p-4 max-h-96 overflow-y-auto">
                        <p class="text-gray-900 dark:text-white whitespace-pre-wrap break-all" :class="mode === 'encode' ? 'font-mono text-sm' : ''" x-text="output"></p>
                    </div>
                    <div x-show="error" class="mt-3 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-sm text-red-700 dark:text-red-400" x-text="error"></div>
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
                    <span class="font-medium">Copied to clipboard!</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">What is Base64?</h2>
        <div class="space-y-3 text-gray-700 dark:text-slate-300">
            <p>Base64 is an encoding scheme that converts binary data into an ASCII string format. It's commonly used to encode data that needs to be stored or transferred over media designed to handle text.</p>
            <p><strong>Common use cases:</strong></p>
            <ul class="space-y-2 ml-5">
                <li class="flex items-start gap-2">
                    <span class="text-primary-600 dark:text-primary-400 mt-1">•</span>
                    <span>Embedding images in HTML/CSS (data URLs)</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-primary-600 dark:text-primary-400 mt-1">•</span>
                    <span>Encoding data in JSON or XML</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-primary-600 dark:text-primary-400 mt-1">•</span>
                    <span>Email attachments (MIME)</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-primary-600 dark:text-primary-400 mt-1">•</span>
                    <span>HTTP Basic Authentication</span>
                </li>
            </ul>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select "Encode" or "Decode" mode</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter your text (for encoding) or Base64 string (for decoding)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click the encode/decode button to process</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Copy the result or use "Swap" to switch input/output and convert back</span>
            </li>
        </ol>
    </div>
    
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-8">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-gray-700 dark:text-slate-300">
                <strong>Privacy Note:</strong> All encoding and decoding happens in your browser. Your data is never sent to any server.
            </div>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Hash Generator"
                description="Generate MD5 and SHA-256 hashes"
                icon="#️⃣"
                href="{{ url('/security-tools/hash-generator') }}"
            />
            <x-tool-card 
                title="JWT Decoder"
                description="Decode JSON Web Tokens"
                icon="🎫"
                href="{{ url('/security-tools/jwt-decoder') }}"
            />
            <x-tool-card 
                title="URL Encoder"
                description="Encode and decode URLs"
                icon="🔗"
                href="{{ url('/seo-tools/url-encoder-decoder') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function base64Tool() {
    return {
        mode: 'encode',
        input: '',
        output: '',
        error: '',
        showToast: false,
        
        process() {
            this.error = '';
            
            if (!this.input.trim()) {
                alert('Please enter some text');
                return;
            }
            
            try {
                if (this.mode === 'encode') {
                    this.output = btoa(unescape(encodeURIComponent(this.input)));
                } else {
                    this.output = decodeURIComponent(escape(atob(this.input)));
                }
            } catch (e) {
                this.error = 'Error: Invalid input. ' + (this.mode === 'decode' ? 'Please enter a valid Base64 string.' : 'Unable to encode this text.');
                this.output = '';
            }
        },
        
        clear() {
            this.input = '';
            this.output = '';
            this.error = '';
        },
        
        swap() {
            if (!this.output) return;
            
            this.input = this.output;
            this.output = '';
            this.error = '';
            this.mode = this.mode === 'encode' ? 'decode' : 'encode';
        },
        
        async copyOutput() {
            if (!this.output) return;
            
            try {
                await navigator.clipboard.writeText(this.output);
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy to clipboard');
            }
        }
    }
}
</script>
@endpush
