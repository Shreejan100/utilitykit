@extends('layouts.app')

@section('title', 'Barcode Generator - Create Barcodes Online | UtilityKit')
@section('meta_description', 'Free online barcode generator. Create barcodes in Code 39, Code 128, EAN-13, UPC-A formats. Customize and download instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'QR & Barcode Tools', 'url' => url('/qr-barcode-tools')],
        ['label' => 'Barcode Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Barcode Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate barcodes in multiple formats instantly. Perfect for inventory, retail, and product management.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="barcodeGenerator()">
            <!-- Input Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Barcode Value
                </label>
                <input 
                    type="text"
                    x-model="value"
                    @input="generateBarcode"
                    placeholder="Enter text or numbers..."
                    maxlength="100"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <div class="flex justify-between mt-1">
                    <p class="text-xs text-gray-500 dark:text-slate-400">
                        Enter the value to encode in the barcode
                    </p>
                    <p class="text-xs text-gray-500 dark:text-slate-400">
                        <span x-text="value.length"></span>/100
                    </p>
                </div>
            </div>
            
            <!-- Format Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Barcode Format
                </label>
                <select 
                    x-model="format"
                    @change="generateBarcode"
                    class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="CODE128">Code 128 (Alphanumeric)</option>
                    <option value="CODE39">Code 39 (Alphanumeric + Special)</option>
                    <option value="EAN13">EAN-13 (13 digits)</option>
                    <option value="EAN8">EAN-8 (8 digits)</option>
                    <option value="UPC">UPC-A (12 digits)</option>
                    <option value="ITF14">ITF-14 (14 digits)</option>
                </select>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1" x-text="getFormatDescription()"></p>
            </div>
            
            <!-- Settings -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Width -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Width: <span x-text="width"></span>
                    </label>
                    <input 
                        type="range"
                        x-model.number="width"
                        @input="generateBarcode"
                        min="1"
                        max="5"
                        step="0.5"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>Narrow</span>
                        <span>Wide</span>
                    </div>
                </div>
                
                <!-- Height -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Height: <span x-text="height"></span>px
                    </label>
                    <input 
                        type="range"
                        x-model.number="height"
                        @input="generateBarcode"
                        min="50"
                        max="200"
                        step="10"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>50px</span>
                        <span>200px</span>
                    </div>
                </div>
            </div>
            
            <!-- Display Options -->
            <div class="flex items-center gap-6 mb-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input 
                        type="checkbox"
                        x-model="displayValue"
                        @change="generateBarcode"
                        class="w-4 h-4 text-primary-600 bg-white dark:bg-slate-800 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-sm text-gray-700 dark:text-slate-300">Display text below barcode</span>
                </label>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <p class="text-sm text-red-800 dark:text-red-300" x-text="error"></p>
            </div>
            
            <!-- Preview -->
            <div x-show="value.trim() && !error" x-cloak class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Barcode Preview</h3>
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-8 flex items-center justify-center overflow-x-auto">
                    <svg id="barcode"></svg>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="value.trim() && !error" x-cloak class="flex flex-wrap items-center gap-3 mb-6">
                <button 
                    @click="downloadBarcode('png')"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download PNG
                </button>
                <button 
                    @click="downloadBarcode('svg')"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download SVG
                </button>
                <button 
                    @click="reset"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Reset
                </button>
            </div>
            
            <!-- Quick Examples -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-2">Quick Examples:</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-blue-800 dark:text-blue-300">
                    <button @click="setExample('code128')" class="text-left hover:underline">Code 128: HELLO123</button>
                    <button @click="setExample('code39')" class="text-left hover:underline">Code 39: ABC-123</button>
                    <button @click="setExample('ean13')" class="text-left hover:underline">EAN-13: 5901234123457</button>
                    <button @click="setExample('upc')" class="text-left hover:underline">UPC-A: 123456789012</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Barcode Generator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter the value you want to encode (text, numbers, or product codes)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Select the appropriate barcode format from the dropdown</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Adjust width and height sliders to customize the barcode size</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Toggle "Display text" to show or hide the value below the barcode</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Preview your barcode in real-time as you make changes</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">6</span>
                <span>Download as PNG for printing or SVG for scalable graphics</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Which barcode format should I use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Code 128 is best for general alphanumeric data. EAN-13 and UPC-A are standard for retail products. Code 39 supports more special characters. Choose based on your industry standards and data type.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between EAN-13 and UPC-A?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    EAN-13 uses 13 digits and is the international standard used worldwide. UPC-A uses 12 digits and is primarily used in North America. Both include a check digit for validation.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I use these barcodes for commercial products?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    For retail products, you need officially registered UPC/EAN codes from GS1. This tool generates the barcode image, but you must obtain valid product codes from GS1 for commercial use.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Which format is better for printing: PNG or SVG?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    SVG is better for printing as it's scalable without quality loss. Use SVG for professional printing and labels. PNG is good for digital use and when you need a specific size.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Barcode Scanner"
                description="Scan barcodes with your camera"
                icon="📲"
                href="{{ url('/qr-barcode-tools/barcode-scanner') }}"
            />
            <x-tool-card 
                title="QR Code Generator"
                description="Generate QR codes instantly"
                icon="📷"
                href="{{ url('/qr-barcode-tools/qr-code-generator') }}"
            />
            <x-tool-card 
                title="Random Number Generator"
                description="Generate random numbers"
                icon="🎲"
                href="{{ url('/miscellaneous/random-number-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
function barcodeGenerator() {
    return {
        value: '',
        format: 'CODE128',
        width: 2,
        height: 100,
        displayValue: true,
        error: '',
        
        generateBarcode() {
            if (!this.value.trim()) {
                this.error = '';
                return;
            }
            
            this.error = '';
            
            try {
                JsBarcode("#barcode", this.value, {
                    format: this.format,
                    width: this.width,
                    height: this.height,
                    displayValue: this.displayValue,
                    margin: 10,
                    background: getComputedStyle(document.documentElement).getPropertyValue('--barcode-bg') || '#ffffff',
                    lineColor: getComputedStyle(document.documentElement).getPropertyValue('--barcode-fg') || '#000000'
                });
            } catch (e) {
                this.error = e.message || 'Invalid input for selected format. Please check the format requirements.';
            }
        },
        
        getFormatDescription() {
            const descriptions = {
                'CODE128': 'Best for alphanumeric data, most versatile',
                'CODE39': 'Supports letters, numbers, and some special characters',
                'EAN13': 'Requires exactly 13 digits (12 + check digit)',
                'EAN8': 'Requires exactly 8 digits (7 + check digit)',
                'UPC': 'Requires exactly 12 digits (11 + check digit)',
                'ITF14': 'Requires exactly 14 digits, used for packaging'
            };
            return descriptions[this.format] || '';
        },
        
        setExample(type) {
            switch(type) {
                case 'code128':
                    this.format = 'CODE128';
                    this.value = 'HELLO123';
                    break;
                case 'code39':
                    this.format = 'CODE39';
                    this.value = 'ABC-123';
                    break;
                case 'ean13':
                    this.format = 'EAN13';
                    this.value = '5901234123457';
                    break;
                case 'upc':
                    this.format = 'UPC';
                    this.value = '123456789012';
                    break;
            }
            this.generateBarcode();
        },
        
        downloadBarcode(format) {
            const svg = document.getElementById('barcode');
            if (!svg) return;
            
            if (format === 'svg') {
                const svgData = new XMLSerializer().serializeToString(svg);
                const blob = new Blob([svgData], { type: 'image/svg+xml' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = `barcode-${Date.now()}.svg`;
                link.click();
                URL.revokeObjectURL(url);
            } else if (format === 'png') {
                const svgData = new XMLSerializer().serializeToString(svg);
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const img = new Image();
                
                img.onload = () => {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0);
                    
                    canvas.toBlob((blob) => {
                        const url = URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = url;
                        link.download = `barcode-${Date.now()}.png`;
                        link.click();
                        URL.revokeObjectURL(url);
                    });
                };
                
                img.src = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgData)));
            }
        },
        
        reset() {
            this.value = '';
            this.format = 'CODE128';
            this.width = 2;
            this.height = 100;
            this.displayValue = true;
            this.error = '';
            const svg = document.getElementById('barcode');
            if (svg) {
                svg.innerHTML = '';
            }
        }
    }
}
</script>
@endpush
