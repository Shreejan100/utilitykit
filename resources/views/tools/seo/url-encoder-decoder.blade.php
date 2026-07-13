@extends('layouts.app')

@section('title', 'URL Encoder/Decoder - Encode & Decode URLs | UtilityKit')
@section('meta_description', 'Free online URL encoder and decoder. Convert URLs for safe transmission and decode encoded URLs instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'SEO Tools', 'url' => url('/seo-tools')],
        ['label' => 'URL Encoder/Decoder']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">URL Encoder/Decoder</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Encode URLs for safe transmission or decode encoded URLs back to their original format. Essential for web development and SEO.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="urlEncoderDecoder()">
            <!-- Mode Tabs -->
            <div class="flex border-b border-gray-200 dark:border-dark-border mb-6">
                <button 
                    @click="mode = 'encode'"
                    class="px-6 py-3 font-medium text-sm transition-colors"
                    :class="mode === 'encode' ? 'border-b-2 border-primary-500 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
                    Encode URL
                </button>
                <button 
                    @click="mode = 'decode'"
                    class="px-6 py-3 font-medium text-sm transition-colors"
                    :class="mode === 'decode' ? 'border-b-2 border-primary-500 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
                    Decode URL
                </button>
            </div>
            
            <!-- Input Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    <span x-show="mode === 'encode'">Enter URL to Encode</span>
                    <span x-show="mode === 'decode'">Enter Encoded URL to Decode</span>
                </label>
                <textarea 
                    x-model="input"
                    @input="process"
                    rows="4"
                    :placeholder="mode === 'encode' ? 'https://example.com/search?query=hello world&category=news' : 'https%3A%2F%2Fexample.com%2Fsearch%3Fquery%3Dhello%20world'"
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
            </div>
            
            <!-- Output Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    <span x-show="mode === 'encode'">Encoded URL</span>
                    <span x-show="mode === 'decode'">Decoded URL</span>
                </label>
                <textarea 
                    :value="output"
                    readonly
                    rows="4"
                    class="w-full px-4 py-3 bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono text-sm resize-none"></textarea>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="copyOutput"
                    :disabled="!output"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    Copy Result
                </button>
                <button 
                    @click="clearAll"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
                <button 
                    @click="swapMode"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    ↔️ Swap
                </button>
            </div>
            
            <!-- Info Box -->
            <div x-show="output" x-cloak class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm text-blue-800 dark:text-blue-300">
                        <span x-show="mode === 'encode'">
                            <strong>Encoded:</strong> Special characters have been converted to percent-encoded format for safe URL transmission.
                        </span>
                        <span x-show="mode === 'decode'">
                            <strong>Decoded:</strong> Percent-encoded characters have been converted back to their original format.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the URL Encoder/Decoder</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Choose whether you want to encode or decode a URL using the tabs</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Paste your URL in the input field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>The result will appear instantly in the output field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Copy Result" to copy the encoded/decoded URL to your clipboard</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is URL encoding?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    URL encoding converts special characters into a format that can be safely transmitted over the internet. Spaces become %20, # becomes %23, etc.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why do I need to encode URLs?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    URLs can only contain certain characters. Encoding ensures special characters, spaces, and non-ASCII characters are properly transmitted without breaking the URL.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What characters get encoded?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Special characters like spaces, &, =, ?, #, /, and non-ASCII characters are encoded. Safe characters like A-Z, a-z, 0-9, -, _, ., and ~ remain unchanged.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is URL encoding reversible?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! URL encoding is completely reversible. You can decode any encoded URL back to its original format without losing any information.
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
                description="Encode or decode Base64 data"
                icon="🔤"
                href="{{ url('/security-tools/base64-encoder-decoder') }}"
            />
            <x-tool-card 
                title="Meta Tag Generator"
                description="Generate HTML meta tags"
                icon="🏷️"
                href="{{ url('/seo-tools/meta-tag-generator') }}"
            />
            <x-tool-card 
                title="Robots.txt Generator"
                description="Create robots.txt files"
                icon="🤖"
                href="{{ url('/seo-tools/robots-txt-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function urlEncoderDecoder() {
    return {
        mode: 'encode',
        input: '',
        output: '',
        
        process() {
            if (!this.input.trim()) {
                this.output = '';
                return;
            }
            
            try {
                if (this.mode === 'encode') {
                    this.output = encodeURIComponent(this.input);
                } else {
                    this.output = decodeURIComponent(this.input);
                }
            } catch (error) {
                this.output = 'Error: Invalid input';
            }
        },
        
        clearAll() {
            this.input = '';
            this.output = '';
        },
        
        swapMode() {
            this.mode = this.mode === 'encode' ? 'decode' : 'encode';
            if (this.output) {
                [this.input, this.output] = [this.output, this.input];
            }
        },
        
        async copyOutput() {
            try {
                await navigator.clipboard.writeText(this.output);
                this.showToast('Copied to clipboard!');
            } catch (err) {
                alert('Failed to copy to clipboard');
            }
        },
        
        showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-emerald-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50';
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
