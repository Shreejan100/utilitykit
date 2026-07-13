@extends('layouts.app')

@section('title', 'HEX to RGB Converter - Color Format Converter | UtilityKit')
@section('meta_description', 'Free HEX to RGB converter. Convert between HEX and RGB color formats instantly. Bidirectional conversion with live preview.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Color Tools', 'url' => url('/color-tools')],
        ['label' => 'HEX to RGB Converter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">HEX ↔ RGB Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert between HEX and RGB color formats instantly. Bidirectional conversion with live color preview.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="hexRgbConverter()">
            <!-- HEX to RGB -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">HEX to RGB</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- HEX Input -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            HEX Color Code
                        </label>
                        <input 
                            type="text"
                            x-model="hexInput"
                            @input="convertHexToRgb"
                            placeholder="#6366f1"
                            maxlength="7"
                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono uppercase focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">Format: #RRGGBB (e.g., #FF5733)</p>
                    </div>
                    
                    <!-- RGB Output -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            RGB Values
                        </label>
                        <div class="flex gap-2">
                            <input 
                                type="text"
                                :value="rgbOutput"
                                readonly
                                class="flex-1 px-4 py-3 bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono">
                            <button 
                                @click="copyToClipboard(rgbOutput, 'RGB')"
                                :disabled="!rgbOutput"
                                class="px-4 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">Format: rgb(R, G, B)</p>
                    </div>
                </div>
                
                <!-- HEX Color Preview -->
                <div x-show="hexValid" x-cloak class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Color Preview
                    </label>
                    <div 
                        class="w-full h-24 rounded-lg border-2 border-gray-200 dark:border-dark-border shadow-inner"
                        :style="`background-color: ${hexInput}`">
                    </div>
                </div>
                
                <!-- HEX Error Message -->
                <div x-show="hexError" x-cloak class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3">
                    <p class="text-sm text-red-800 dark:text-red-300" x-text="hexError"></p>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200 dark:border-dark-border"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-4 bg-white dark:bg-dark-surface text-gray-500 dark:text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                        </svg>
                    </span>
                </div>
            </div>
            
            <!-- RGB to HEX -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">RGB to HEX</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- RGB Inputs -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            RGB Values
                        </label>
                        <div class="grid grid-cols-3 gap-2 mb-2">
                            <div>
                                <input 
                                    type="number"
                                    x-model.number="r"
                                    @input="convertRgbToHex"
                                    min="0"
                                    max="255"
                                    placeholder="255"
                                    class="w-full px-3 py-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-center focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <p class="text-xs text-gray-600 dark:text-slate-400 text-center mt-1">R</p>
                            </div>
                            <div>
                                <input 
                                    type="number"
                                    x-model.number="g"
                                    @input="convertRgbToHex"
                                    min="0"
                                    max="255"
                                    placeholder="255"
                                    class="w-full px-3 py-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-center focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <p class="text-xs text-gray-600 dark:text-slate-400 text-center mt-1">G</p>
                            </div>
                            <div>
                                <input 
                                    type="number"
                                    x-model.number="b"
                                    @input="convertRgbToHex"
                                    min="0"
                                    max="255"
                                    placeholder="255"
                                    class="w-full px-3 py-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-center focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <p class="text-xs text-gray-600 dark:text-slate-400 text-center mt-1">B</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-slate-400">Range: 0-255 for each value</p>
                    </div>
                    
                    <!-- HEX Output -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            HEX Color Code
                        </label>
                        <div class="flex gap-2">
                            <input 
                                type="text"
                                :value="hexOutput"
                                readonly
                                class="flex-1 px-4 py-3 bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono uppercase">
                            <button 
                                @click="copyToClipboard(hexOutput, 'HEX')"
                                :disabled="!hexOutput"
                                class="px-4 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">Format: #RRGGBB</p>
                    </div>
                </div>
                
                <!-- RGB Color Preview -->
                <div x-show="rgbValid" x-cloak class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Color Preview
                    </label>
                    <div 
                        class="w-full h-24 rounded-lg border-2 border-gray-200 dark:border-dark-border shadow-inner"
                        :style="`background-color: ${hexOutput}`">
                    </div>
                </div>
                
                <!-- RGB Error Message -->
                <div x-show="rgbError" x-cloak class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3">
                    <p class="text-sm text-red-800 dark:text-red-300" x-text="rgbError"></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the HEX ↔ RGB Converter</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span><strong>HEX to RGB:</strong> Enter a HEX color code (e.g., #FF5733) in the top section</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span><strong>RGB to HEX:</strong> Enter RGB values (0-255) in the bottom section</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>View the converted result instantly with a live color preview</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click the copy button to copy the converted value to your clipboard</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is HEX color format?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    HEX color format uses hexadecimal notation to represent colors. It starts with # followed by 6 characters (RRGGBB) where each pair represents red, green, and blue values in hexadecimal (00-FF).
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is RGB color format?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    RGB (Red, Green, Blue) format represents colors using three decimal values from 0 to 255. Each value represents the intensity of red, green, and blue light combined to create the color.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Which format should I use in CSS?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Both HEX and RGB work perfectly in CSS. HEX is more compact and commonly used. RGB/RGBA is useful when you need to add transparency (alpha channel).
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are HEX and RGB exactly the same?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, HEX and RGB represent the exact same colors, just in different notation systems. HEX uses hexadecimal (base-16), while RGB uses decimal (base-10).
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Color Picker"
                description="Pick colors visually with HEX, RGB, HSL"
                icon="🎨"
                href="{{ url('/color-tools/color-picker') }}"
            />
            <x-tool-card 
                title="Gradient Generator"
                description="Create beautiful CSS gradients"
                icon="🌈"
                href="{{ url('/color-tools/gradient-generator') }}"
            />
            <x-tool-card 
                title="Image Tools"
                description="Compress and convert images"
                icon="🖼️"
                href="{{ url('/image-tools') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function hexRgbConverter() {
    return {
        // HEX to RGB
        hexInput: '',
        rgbOutput: '',
        hexValid: false,
        hexError: '',
        
        // RGB to HEX
        r: '',
        g: '',
        b: '',
        hexOutput: '',
        rgbValid: false,
        rgbError: '',
        
        convertHexToRgb() {
            this.hexError = '';
            this.hexValid = false;
            
            if (!this.hexInput) {
                this.rgbOutput = '';
                return;
            }
            
            // Validate HEX format
            const hexPattern = /^#?([A-Fa-f0-9]{6})$/;
            const match = this.hexInput.match(hexPattern);
            
            if (!match) {
                this.hexError = 'Invalid HEX format. Please use #RRGGBB format (e.g., #FF5733)';
                this.rgbOutput = '';
                return;
            }
            
            // Ensure # prefix
            if (!this.hexInput.startsWith('#')) {
                this.hexInput = '#' + this.hexInput;
            }
            
            // Convert to RGB
            const hex = this.hexInput.substring(1);
            const r = parseInt(hex.substring(0, 2), 16);
            const g = parseInt(hex.substring(2, 4), 16);
            const b = parseInt(hex.substring(4, 6), 16);
            
            this.rgbOutput = `rgb(${r}, ${g}, ${b})`;
            this.hexValid = true;
        },
        
        convertRgbToHex() {
            this.rgbError = '';
            this.rgbValid = false;
            
            // Validate RGB values
            if (this.r === '' && this.g === '' && this.b === '') {
                this.hexOutput = '';
                return;
            }
            
            const red = parseInt(this.r) || 0;
            const green = parseInt(this.g) || 0;
            const blue = parseInt(this.b) || 0;
            
            if (red < 0 || red > 255 || green < 0 || green > 255 || blue < 0 || blue > 255) {
                this.rgbError = 'RGB values must be between 0 and 255';
                this.hexOutput = '';
                return;
            }
            
            // Convert to HEX
            const toHex = (n) => {
                const hex = n.toString(16).padStart(2, '0');
                return hex.toUpperCase();
            };
            
            this.hexOutput = `#${toHex(red)}${toHex(green)}${toHex(blue)}`;
            this.rgbValid = true;
        },
        
        async copyToClipboard(value, format) {
            try {
                await navigator.clipboard.writeText(value);
                this.showToast(`${format} value copied to clipboard!`);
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
