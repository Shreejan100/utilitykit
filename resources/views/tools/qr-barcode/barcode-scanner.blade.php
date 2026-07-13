@extends('layouts.app')

@section('title', 'Barcode Scanner - Scan Barcodes Online | UtilityKit')
@section('meta_description', 'Free online barcode scanner. Use your camera to scan and decode barcodes in multiple formats instantly. Works on mobile and desktop.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'QR & Barcode Tools', 'url' => url('/qr-barcode-tools')],
        ['label' => 'Barcode Scanner']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Barcode Scanner</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Scan barcodes using your device camera. Supports multiple formats including EAN, UPC, Code 128, and more.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <!-- HTTPS Warning -->
        <div x-data="{ showHttpsWarning: window.location.protocol !== 'https:' && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1' }" 
             x-show="showHttpsWarning" 
             x-cloak 
             class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <p class="text-sm font-medium text-yellow-800 dark:text-yellow-300">HTTPS Required</p>
                    <p class="text-xs text-yellow-700 dark:text-yellow-400 mt-1">
                        Camera access requires a secure connection (HTTPS). This tool may not work over HTTP. Please access via HTTPS or use localhost for testing.
                    </p>
                </div>
            </div>
        </div>
        
        <div x-data="barcodeScanner()">
            <!-- Scanner Section -->
            <div class="mb-6">
                <!-- Scanning Tips -->
                <div x-show="isScanning && !result" x-cloak class="mb-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm text-blue-800 dark:text-blue-300">
                            <strong>Scanning Tips:</strong>
                            <ul class="list-disc list-inside mt-1 space-y-1">
                                <li>Hold the barcode steady within the frame</li>
                                <li>Ensure good lighting - avoid shadows and glare</li>
                                <li>Keep the barcode flat and fully visible</li>
                                <li>Try moving closer or farther from the camera</li>
                                <li>Make sure the barcode isn't blurry or damaged</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div x-show="!isScanning && !result" class="text-center py-12">
                    <div class="w-24 h-24 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Ready to Scan</h3>
                    <p class="text-gray-600 dark:text-slate-400 mb-6">
                        Click the button below to start scanning barcodes
                    </p>
                    <button 
                        @click="startScanning"
                        class="px-6 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center gap-2 mx-auto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        </svg>
                        Start Camera
                    </button>
                </div>
                
                <!-- Video Preview -->
                <div x-show="isScanning" x-cloak>
                    <div class="relative bg-black rounded-lg overflow-hidden" style="min-height: 400px;">
                        <div id="reader" style="width: 100%; border: none;"></div>
                        <div class="absolute top-4 right-4 z-10">
                            <button 
                                @click="stopScanning"
                                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg shadow-lg transition-colors duration-150 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Stop
                            </button>
                        </div>
                        <!-- Scanning indicator -->
                        <div class="absolute top-4 left-4 z-10">
                            <div class="bg-green-500 text-white px-3 py-1.5 rounded-lg shadow-lg flex items-center gap-2 text-sm font-medium">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                                </span>
                                Scanning...
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-slate-400 mt-2 text-center">
                        Position the barcode within the frame. Hold steady and ensure good lighting.
                    </p>
                </div>
            </div>
            
            <!-- Camera Selection -->
            <div x-show="cameras.length > 1 && isScanning" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Select Camera
                </label>
                <select 
                    x-model="selectedCamera"
                    @change="switchCamera"
                    class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <template x-for="camera in cameras" :key="camera.id">
                        <option :value="camera.id" x-text="camera.label"></option>
                    </template>
                </select>
            </div>
            
            <!-- Continuous Scan Mode -->
            <div x-show="isScanning" x-cloak class="mb-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input 
                        type="checkbox" 
                        x-model="continuousScan"
                        class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <span class="text-sm font-medium text-gray-700 dark:text-slate-300">
                        Continuous Scan Mode (scan multiple barcodes without stopping)
                    </span>
                </label>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-red-800 dark:text-red-300" x-text="error"></p>
                        <p class="text-xs text-red-700 dark:text-red-400 mt-1">
                            Make sure you've granted camera permissions and your browser supports camera access.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Result Section -->
            <div x-show="result" x-cloak class="mb-6">
                <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-6">
                    <div class="flex items-start gap-3 mb-4">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-emerald-900 dark:text-emerald-300 mb-2">Barcode Decoded</h3>
                            
                            <!-- Barcode Value -->
                            <div class="bg-white dark:bg-slate-800 border border-emerald-200 dark:border-emerald-700 rounded-lg p-4 mb-3">
                                <div class="text-xs text-gray-500 dark:text-slate-400 mb-1">Value:</div>
                                <p class="text-gray-900 dark:text-white break-all font-mono text-sm" x-text="result"></p>
                            </div>
                            
                            <!-- Barcode Format -->
                            <div x-show="format" class="bg-white dark:bg-slate-800 border border-emerald-200 dark:border-emerald-700 rounded-lg p-4 mb-3">
                                <div class="text-xs text-gray-500 dark:text-slate-400 mb-1">Format:</div>
                                <p class="text-gray-900 dark:text-white font-medium" x-text="format"></p>
                            </div>
                            
                            <div class="flex flex-wrap gap-2">
                                <button 
                                    @click="copyResult"
                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-medium rounded-lg transition-colors duration-150 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                                <button 
                                    @click="searchOnline"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-150 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Search Product
                                </button>
                                <button 
                                    @click="scanAgain"
                                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                                    Scan Again
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Scan History -->
            <div x-show="history.length > 0" x-cloak class="mb-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Scans</h3>
                    <button 
                        @click="clearHistory"
                        class="text-sm text-red-600 dark:text-red-400 hover:underline">
                        Clear History
                    </button>
                </div>
                <div class="space-y-2">
                    <template x-for="(item, index) in history.slice(0, 5)" :key="index">
                        <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-3">
                            <div class="flex items-center justify-between gap-3 mb-1">
                                <span class="text-xs text-gray-500 dark:text-slate-400" x-text="item.format"></span>
                                <button 
                                    @click="copyToClipboard(item.value)"
                                    class="text-gray-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-sm text-gray-700 dark:text-slate-300 truncate font-mono" x-text="item.value"></p>
                        </div>
                    </template>
                </div>
            </div>
            
            <!-- Supported Formats -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-2">Supported Formats:</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs text-blue-800 dark:text-blue-300">
                    <span>• EAN-13 / EAN-8</span>
                    <span>• UPC-A / UPC-E</span>
                    <span>• Code 128</span>
                    <span>• Code 39</span>
                    <span>• ITF</span>
                    <span>• Codabar</span>
                    <span>• RSS-14</span>
                    <span>• QR Code</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Barcode Scanner</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click the "Start Camera" button to begin scanning</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Grant camera permission when prompted by your browser</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Position the barcode within the camera frame</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>The scanner will automatically detect and decode the barcode</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>View the decoded value and barcode format</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">6</span>
                <span>Copy the value or search for product information online</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What barcode formats are supported?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The scanner supports all major barcode formats including EAN-13, EAN-8, UPC-A, UPC-E, Code 128, Code 39, ITF, Codabar, RSS-14, and even QR codes. It automatically detects the format.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my camera data secure?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    <p class="mb-2">Yes! All scanning happens entirely in your browser. Your camera feed is processed locally and never sent to any server. No images or data leave your device.</p>
                    <p class="mt-2">If you see "NotReadableError" or "Camera is already in use", this means another application is using your camera. Common culprits:</p>
                    <ul class="list-disc list-inside space-y-1 ml-2">
                        <li>OBS Studio or OBS Virtual Camera</li>
                        <li>Zoom, Skype, Microsoft Teams, or other video call apps</li>
                        <li>Discord or Slack with camera active</li>
                        <li>Another browser tab using the camera</li>
                        <li>Windows Camera app running in background</li>
                    </ul>
                    <p class="mt-2">Close these applications completely and try again. Also ensure:</p>
                    <ul class="list-disc list-inside space-y-1 ml-2">
                        <li>You've granted camera permission to your browser</li>
                        <li>Camera access requires HTTPS (or localhost)</li>
                        <li>Your browser supports the camera API (Chrome, Firefox, Safari 11+)</li>
                    </ul>
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I look up product information?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! After scanning, click "Search Product" to look up the barcode on Google. This can help you find product details, prices, and reviews.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why can't my camera read the barcode?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Ensure good lighting and hold the camera steady. Keep the barcode within the frame and at the right distance (not too close or far). Try cleaning the camera lens if scanning fails repeatedly.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Barcode Generator"
                description="Create custom barcodes"
                icon="📊"
                href="{{ url('/qr-barcode-tools/barcode-generator') }}"
            />
            <x-tool-card 
                title="QR Code Scanner"
                description="Scan QR codes with your camera"
                icon="🔍"
                href="{{ url('/qr-barcode-tools/qr-code-scanner') }}"
            />
            <x-tool-card 
                title="QR Code Generator"
                description="Generate custom QR codes"
                icon="📷"
                href="{{ url('/qr-barcode-tools/qr-code-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<style>
/* Override html5-qrcode library styles to ensure video displays */
#reader {
    position: relative !important;
    width: 100% !important;
    max-width: 100% !important;
    border: none !important;
}

#reader video {
    width: 100% !important;
    height: auto !important;
    display: block !important;
    border-radius: 8px;
}

#reader__scan_region {
    width: 100% !important;
}

#reader__dashboard_section {
    display: none !important;
}

#reader__camera_selection {
    display: none !important;
}

#reader__header_message {
    display: none !important;
}
</style>
<script>
function barcodeScanner() {
    return {
        html5QrCode: null,
        isScanning: false,
        result: '',
        format: '',
        error: '',
        cameras: [],
        selectedCamera: '',
        history: [],
        copied: false,
        continuousScan: false, // New option for continuous scanning
        
        init() {
            this.loadHistory();
        },
        
        async startScanning() {
            this.error = '';
            this.result = '';
            this.format = '';
            
            try {
                const devices = await Html5Qrcode.getCameras();
                if (devices && devices.length) {
                    this.cameras = devices;
                    // Prefer back camera on mobile, or first camera
                    const backCamera = devices.find(d => d.label.toLowerCase().includes('back')) || devices[0];
                    this.selectedCamera = backCamera.id;
                    await this.initScanner(this.selectedCamera);
                } else {
                    this.error = 'No cameras found on this device.';
                }
            } catch (err) {
                console.error('Camera access error:', err);
                if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                    this.error = 'Camera permission denied. Please allow camera access in your browser settings.';
                } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                    this.error = 'Camera is already in use by another application. Please close other apps using the camera (like OBS, Zoom, Skype) and try again.';
                } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                    this.error = 'No camera found. Please connect a camera and try again.';
                } else {
                    this.error = 'Unable to access camera: ' + (err.message || 'Unknown error');
                }
            }
        },
        
        async initScanner(cameraId) {
            if (this.html5QrCode) {
                try {
                    await this.html5QrCode.stop();
                } catch (e) {
                    console.log('Previous scanner stopped');
                }
            }
            
            this.html5QrCode = new Html5Qrcode("reader");
            
            try {
                await this.html5QrCode.start(
                    cameraId,
                    {
                        fps: 60, // Increased to 60 FPS for maximum detection speed
                        qrbox: function(viewfinderWidth, viewfinderHeight) {
                            // Larger scanning area - 80% instead of 70%
                            let minEdgePercentage = 0.8;
                            let minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
                            let qrboxSize = Math.floor(minEdgeSize * minEdgePercentage);
                            return {
                                width: qrboxSize,
                                height: qrboxSize
                            };
                        },
                        aspectRatio: 1.777778, // 16:9 aspect ratio
                        disableFlip: false, // Allow flipped scanning
                        videoConstraints: {
                            facingMode: "environment", // Prefer back camera on mobile
                            width: { ideal: 1920 }, // Request higher resolution
                            height: { ideal: 1080 }
                        },
                        formatsToSupport: [
                            Html5QrcodeSupportedFormats.EAN_13,
                            Html5QrcodeSupportedFormats.EAN_8,
                            Html5QrcodeSupportedFormats.UPC_A,
                            Html5QrcodeSupportedFormats.UPC_E,
                            Html5QrcodeSupportedFormats.CODE_128,
                            Html5QrcodeSupportedFormats.CODE_39,
                            Html5QrcodeSupportedFormats.ITF,
                            Html5QrcodeSupportedFormats.CODABAR,
                            Html5QrcodeSupportedFormats.QR_CODE
                        ],
                        // Advanced settings for better detection
                        experimentalFeatures: {
                            useBarCodeDetectorIfSupported: true // Use native barcode detector if available
                        }
                    },
                    (decodedText, decodedResult) => {
                        this.onScanSuccess(decodedText, decodedResult);
                    },
                    (errorMessage) => {
                        // Scanning errors are expected, don't show them
                        // console.log("Scan error:", errorMessage);
                    }
                );
                this.isScanning = true;
                this.error = '';
                
                // Log success
                console.log('Barcode scanner started successfully at 60 FPS');
            } catch (err) {
                console.error('Scanner init error:', err);
                this.isScanning = false;
                
                if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                    this.error = 'Camera is being used by another application. Please close OBS, Zoom, Skype, or other camera apps and try again.';
                } else if (err.name === 'OverconstrainedError') {
                    this.error = 'Camera does not support the required settings. Try a different camera.';
                } else {
                    this.error = 'Failed to start camera: ' + (err.message || 'Unknown error');
                }
            }
        },
        
        async stopScanning() {
            if (this.html5QrCode && this.isScanning) {
                try {
                    await this.html5QrCode.stop();
                    this.html5QrCode.clear();
                } catch (err) {
                    console.error('Error stopping scanner:', err);
                }
            }
            this.isScanning = false;
            this.html5QrCode = null;
        },
        
        async switchCamera() {
            await this.stopScanning();
            await this.initScanner(this.selectedCamera);
        },
        
        onScanSuccess(decodedText, decodedResult) {
            // Provide haptic feedback
            if (navigator.vibrate) {
                navigator.vibrate(200); // Vibrate for 200ms
            }
            
            // Play success sound
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 800; // Hz
                oscillator.type = 'sine';
                
                gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
                
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.2);
            } catch (e) {
                console.log('Audio feedback not available');
            }
            
            this.result = decodedText;
            this.format = decodedResult.result.format?.formatName || 'Unknown';
            this.addToHistory(decodedText, this.format);
            
            // Show toast notification in continuous mode
            if (this.continuousScan) {
                this.showToast('Barcode Scanned!');
                // Don't stop scanning, just clear result after 2 seconds
                setTimeout(() => {
                    this.result = '';
                    this.format = '';
                }, 2000);
            } else {
                // Stop scanning in normal mode
                this.stopScanning();
            }
        },
        
        copyResult() {
            this.copyToClipboard(this.result);
        },
        
        copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            });
        },
        
        searchOnline() {
            window.open(`https://www.google.com/search?q=${encodeURIComponent(this.result)}`, '_blank');
        },
        
        scanAgain() {
            this.result = '';
            this.format = '';
            this.error = '';
            this.startScanning();
        },
        
        addToHistory(value, format) {
            const item = { value, format, timestamp: Date.now() };
            const existingIndex = this.history.findIndex(h => h.value === value);
            if (existingIndex >= 0) {
                this.history.splice(existingIndex, 1);
            }
            this.history.unshift(item);
            if (this.history.length > 10) {
                this.history = this.history.slice(0, 10);
            }
            this.saveHistory();
        },
        
        loadHistory() {
            const saved = localStorage.getItem('barcode_scan_history');
            if (saved) {
                this.history = JSON.parse(saved);
            }
        },
        
        saveHistory() {
            localStorage.setItem('barcode_scan_history', JSON.stringify(this.history));
        },
        
        clearHistory() {
            this.history = [];
            localStorage.removeItem('barcode_scan_history');
        },
        
        showToast(message) {
            // Create and show a toast notification
            const toast = document.createElement('div');
            toast.className = 'fixed top-20 left-1/2 transform -translate-x-1/2 bg-emerald-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in-down';
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.add('animate-fade-out-up');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 2000);
        }
    }
}
</script>
@endpush
