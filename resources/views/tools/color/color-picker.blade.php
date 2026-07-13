@extends('layouts.app')

@section('title', 'Color Picker - HTML Color Picker Tool | UtilityKit')
@section('meta_description', 'Free color picker tool. Pick colors visually and get HEX, RGB, and HSL values instantly. Perfect for designers and developers.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Color Tools', 'url' => url('/color-tools')],
        ['label' => 'Color Picker']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Color Picker</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Pick any color visually and instantly get HEX, RGB, and HSL values. Perfect for web designers and developers.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="colorPicker()">
            <!-- Color Picker Input -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Pick a Color
                </label>
                <div class="flex gap-4">
                    <input 
                        type="color"
                        x-model="color"
                        @input="updateValues"
                        class="w-24 h-24 rounded-lg cursor-pointer border-2 border-gray-200 dark:border-dark-border">
                    <div class="flex-1">
                        <div 
                            class="w-full h-24 rounded-lg border-2 border-gray-200 dark:border-dark-border shadow-inner"
                            :style="`background-color: ${color}`">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Color Values -->
            <div class="space-y-4 mb-6">
                <!-- HEX -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        HEX
                    </label>
                    <div class="flex gap-2">
                        <input 
                            type="text"
                            x-model="hexValue"
                            @input="updateFromHex"
                            class="flex-1 px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <button 
                            @click="copyValue(hexValue, 'HEX')"
                            class="px-4 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- RGB -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        RGB
                    </label>
                    <div class="flex gap-2">
                        <input 
                            type="text"
                            :value="rgbValue"
                            readonly
                            class="flex-1 px-4 py-3 bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono">
                        <button 
                            @click="copyValue(rgbValue, 'RGB')"
                            class="px-4 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- HSL -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        HSL
                    </label>
                    <div class="flex gap-2">
                        <input 
                            type="text"
                            :value="hslValue"
                            readonly
                            class="flex-1 px-4 py-3 bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono">
                        <button 
                            @click="copyValue(hslValue, 'HSL')"
                            class="px-4 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Color Variations -->
            <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Color Shades</h3>
                <div class="grid grid-cols-5 gap-2">
                    <template x-for="shade in shades" :key="shade">
                        <button 
                            @click="color = shade; updateValues()"
                            class="aspect-square rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform cursor-pointer"
                            :style="`background-color: ${shade}`"
                            :title="shade">
                        </button>
                    </template>
                </div>
            </div>
            
            <!-- Quick Colors -->
            <div class="mt-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Quick Colors</h3>
                <div class="grid grid-cols-8 sm:grid-cols-12 gap-2">
                    <template x-for="preset in presetColors" :key="preset">
                        <button 
                            @click="color = preset; updateValues()"
                            class="aspect-square rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-110 transition-transform cursor-pointer"
                            :style="`background-color: ${preset}`"
                            :title="preset">
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Color Picker</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click on the color picker input or choose from preset colors below</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>The HEX, RGB, and HSL values will update automatically</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click the copy button next to any value to copy it to clipboard</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Explore color shades to find lighter or darker variations</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is the difference between HEX, RGB, and HSL?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    HEX is hexadecimal notation (#RRGGBB), RGB uses red-green-blue values (0-255), and HSL uses hue-saturation-lightness. All represent the same color in different formats.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Which color format should I use for web design?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    All formats work in CSS. HEX is most common for simplicity. RGB/RGBA is useful for transparency. HSL is intuitive for color adjustments.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I paste a HEX code directly?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! You can type or paste a HEX code into the HEX input field and the color picker will update automatically.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="HEX ↔ RGB Converter"
                description="Convert between HEX and RGB formats"
                icon="🎨"
                href="{{ url('/color-tools/hex-rgb-converter') }}"
            />
            <x-tool-card 
                title="Gradient Generator"
                description="Create CSS gradients visually"
                icon="🌈"
                href="{{ url('/color-tools/gradient-generator') }}"
            />
            <x-tool-card 
                title="Image Compressor"
                description="Compress images online"
                icon="🖼️"
                href="{{ url('/image-tools') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function colorPicker() {
    return {
        color: '#6366f1',
        hexValue: '#6366f1',
        rgbValue: 'rgb(99, 102, 241)',
        hslValue: 'hsl(239, 84%, 67%)',
        shades: [],
        
        presetColors: [
            '#000000', '#FFFFFF', '#FF0000', '#00FF00', '#0000FF', '#FFFF00',
            '#FF00FF', '#00FFFF', '#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A',
            '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2', '#F8B739', '#52B788'
        ],
        
        init() {
            this.updateValues();
        },
        
        updateValues() {
            this.hexValue = this.color;
            const rgb = this.hexToRgb(this.color);
            this.rgbValue = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
            const hsl = this.rgbToHsl(rgb.r, rgb.g, rgb.b);
            this.hslValue = `hsl(${Math.round(hsl.h)}, ${Math.round(hsl.s)}%, ${Math.round(hsl.l)}%)`;
            this.generateShades();
        },
        
        updateFromHex() {
            if (/^#[0-9A-F]{6}$/i.test(this.hexValue)) {
                this.color = this.hexValue;
                this.updateValues();
            }
        },
        
        hexToRgb(hex) {
            const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
            return result ? {
                r: parseInt(result[1], 16),
                g: parseInt(result[2], 16),
                b: parseInt(result[3], 16)
            } : { r: 0, g: 0, b: 0 };
        },
        
        rgbToHsl(r, g, b) {
            r /= 255;
            g /= 255;
            b /= 255;
            
            const max = Math.max(r, g, b);
            const min = Math.min(r, g, b);
            let h, s, l = (max + min) / 2;
            
            if (max === min) {
                h = s = 0;
            } else {
                const d = max - min;
                s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
                
                switch (max) {
                    case r: h = ((g - b) / d + (g < b ? 6 : 0)) / 6; break;
                    case g: h = ((b - r) / d + 2) / 6; break;
                    case b: h = ((r - g) / d + 4) / 6; break;
                }
            }
            
            return { h: h * 360, s: s * 100, l: l * 100 };
        },
        
        generateShades() {
            const rgb = this.hexToRgb(this.color);
            this.shades = [];
            
            // Generate 5 shades (lighter to darker)
            for (let i = 0; i < 5; i++) {
                const factor = (i - 2) * 0.2; // -0.4, -0.2, 0, 0.2, 0.4
                let r = Math.round(rgb.r + (255 - rgb.r) * factor * (factor < 0 ? -1 : 1));
                let g = Math.round(rgb.g + (255 - rgb.g) * factor * (factor < 0 ? -1 : 1));
                let b = Math.round(rgb.b + (255 - rgb.b) * factor * (factor < 0 ? -1 : 1));
                
                r = Math.max(0, Math.min(255, r));
                g = Math.max(0, Math.min(255, g));
                b = Math.max(0, Math.min(255, b));
                
                this.shades.push(`#${((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1)}`);
            }
        },
        
        async copyValue(value, format) {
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
