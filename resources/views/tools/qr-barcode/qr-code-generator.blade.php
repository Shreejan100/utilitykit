@extends('layouts.app')

@section('title', 'QR Code Generator - Create Custom QR Codes | UtilityKit')
@section('meta_description', 'Free online QR code generator. Create QR codes for URLs, text, WiFi, vCard, and more. Customize size, colors, and download instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'QR & Barcode Tools', 'url' => url('/qr-barcode-tools')],
        ['label' => 'QR Code Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">QR Code Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create custom QR codes instantly. Perfect for URLs, WiFi credentials, contact cards, and more.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="qrCodeGenerator()">
            <!-- Input Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Content
                </label>
                <textarea 
                    x-model="content"
                    @input="generateQR"
                    placeholder="Enter URL, text, or any content..."
                    rows="4"
                    maxlength="2000"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
                <div class="flex justify-between mt-1">
                    <p class="text-xs text-gray-500 dark:text-slate-400">
                        Enter the content you want to encode
                    </p>
                    <p class="text-xs text-gray-500 dark:text-slate-400">
                        <span x-text="content.length"></span>/2000
                    </p>
                </div>
            </div>
            
            <!-- Quick Presets -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-3">
                    Quick Presets
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                    <button 
                        @click="setPreset('url')"
                        class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded-lg text-sm font-medium transition-colors">
                        🌐 URL
                    </button>
                    <button 
                        @click="setPreset('wifi')"
                        class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded-lg text-sm font-medium transition-colors">
                        📶 WiFi
                    </button>
                    <button 
                        @click="setPreset('email')"
                        class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded-lg text-sm font-medium transition-colors">
                        📧 Email
                    </button>
                    <button 
                        @click="setPreset('sms')"
                        class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded-lg text-sm font-medium transition-colors">
                        💬 SMS
                    </button>
                </div>
            </div>
            
            <!-- Settings -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Size -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Size: <span x-text="size"></span>px
                    </label>
                    <input 
                        type="range"
                        x-model.number="size"
                        @input="generateQR"
                        min="128"
                        max="512"
                        step="32"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>Small (128px)</span>
                        <span>Large (512px)</span>
                    </div>
                </div>
                
                <!-- Error Correction -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Error Correction Level
                    </label>
                    <select 
                        x-model="errorCorrectionLevel"
                        @change="generateQR"
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="L">Low (7% recovery)</option>
                        <option value="M">Medium (15% recovery)</option>
                        <option value="Q">Quartile (25% recovery)</option>
                        <option value="H">High (30% recovery)</option>
                    </select>
                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                        Higher levels create more complex QR codes
                    </p>
                </div>
            </div>
            
            <!-- Colors -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Foreground Color
                    </label>
                    <div class="flex gap-2">
                        <input 
                            type="color"
                            x-model="colorDark"
                            @change="generateQR"
                            class="h-10 w-20 rounded cursor-pointer">
                        <input 
                            type="text"
                            x-model="colorDark"
                            @input="generateQR"
                            class="flex-1 px-4 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Background Color
                    </label>
                    <div class="flex gap-2">
                        <input 
                            type="color"
                            x-model="colorLight"
                            @change="generateQR"
                            class="h-10 w-20 rounded cursor-pointer">
                        <input 
                            type="text"
                            x-model="colorLight"
                            @input="generateQR"
                            class="flex-1 px-4 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
            </div>
            
            <!-- Preview -->
            <div x-show="content.trim()" x-cloak class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">QR Code Preview</h3>
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-8 flex items-center justify-center">
                    <div id="qrcode" class="inline-block"></div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="content.trim()" x-cloak class="flex flex-wrap items-center gap-3 mb-6">
                <button 
                    @click="downloadQR('png')"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download PNG
                </button>
                <button 
                    @click="reset"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Reset
                </button>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the QR Code Generator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter your content (URL, text, contact info, etc.) in the text area</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Use quick presets for common formats like WiFi, Email, or SMS</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Adjust the size slider to your desired dimensions (128-512px)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Select error correction level (higher = more robust against damage)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Customize foreground and background colors to match your branding</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">6</span>
                <span>Preview your QR code in real-time as you make changes</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">7</span>
                <span>Click "Download PNG" to save your QR code image</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What error correction level should I use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Use Low (L) for clean environments and large codes. Medium (M) is recommended for most uses. High (H) is best when the code might be damaged or partially obscured. Higher levels make the code more complex.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I use custom colors for my QR code?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! You can customize both foreground and background colors. Ensure good contrast between the two colors for reliable scanning. Dark foreground on light background works best.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the WiFi preset format?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The WiFi preset uses this format: WIFI:S:NetworkName;T:WPA;P:Password;; Replace NetworkName and Password with your credentials. T: can be WPA, WEP, or nopass for open networks.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my data stored or sent to servers?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! All QR code generation happens entirely in your browser using JavaScript. Your data never leaves your device. This ensures complete privacy and security.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="QR Code Scanner"
                description="Scan QR codes with your camera"
                icon="🔍"
                href="{{ url('/qr-barcode-tools/qr-code-scanner') }}"
            />
            <x-tool-card 
                title="Barcode Generator"
                description="Generate various barcode formats"
                icon="📊"
                href="{{ url('/qr-barcode-tools/barcode-generator') }}"
            />
            <x-tool-card 
                title="URL Encoder"
                description="Encode URLs for safe transmission"
                icon="🔗"
                href="{{ url('/seo-tools/url-encoder') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
function qrCodeGenerator() {
    return {
        content: '',
        size: 256,
        errorCorrectionLevel: 'M',
        colorDark: '#000000',
        colorLight: '#ffffff',
        qrcode: null,
        
        init() {
            this.$nextTick(() => {
                this.initQRCode();
            });
        },
        
        initQRCode() {
            const container = document.getElementById('qrcode');
            if (container && this.content.trim()) {
                container.innerHTML = '';
                this.qrcode = new QRCode(container, {
                    text: this.content,
                    width: this.size,
                    height: this.size,
                    colorDark: this.colorDark,
                    colorLight: this.colorLight,
                    correctLevel: QRCode.CorrectLevel[this.errorCorrectionLevel]
                });
            }
        },
        
        generateQR() {
            if (this.content.trim()) {
                this.initQRCode();
            }
        },
        
        setPreset(type) {
            switch(type) {
                case 'url':
                    this.content = 'https://example.com';
                    break;
                case 'wifi':
                    this.content = 'WIFI:S:NetworkName;T:WPA;P:Password;;';
                    break;
                case 'email':
                    this.content = 'mailto:example@email.com?subject=Hello&body=Message';
                    break;
                case 'sms':
                    this.content = 'sms:+1234567890?body=Hello';
                    break;
            }
            this.generateQR();
        },
        
        downloadQR(format) {
            if (!this.qrcode) return;
            
            const canvas = document.querySelector('#qrcode canvas');
            if (canvas) {
                const link = document.createElement('a');
                link.download = `qrcode-${Date.now()}.${format}`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            }
        },
        
        reset() {
            this.content = '';
            this.size = 256;
            this.errorCorrectionLevel = 'M';
            this.colorDark = '#000000';
            this.colorLight = '#ffffff';
            const container = document.getElementById('qrcode');
            if (container) {
                container.innerHTML = '';
            }
            this.qrcode = null;
        }
    }
}
</script>
@endpush
