@extends('layouts.app')

@section('title', 'Image Format Converter - Convert JPG, PNG, WebP | UtilityKit')
@section('meta_description', 'Free online image format converter. Convert between JPG, PNG, and WebP formats instantly. High-quality image conversion.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Image Tools', 'url' => url('/image-tools')],
        ['label' => 'Image Converter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Image Format Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert images between JPG, PNG, and WebP formats. Fast, easy, and maintains image quality.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="imageConverter()">
            <!-- Upload Area -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Upload Image
                </label>
                <div 
                    @drop.prevent="handleDrop($event)"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    :class="dragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-300 dark:border-dark-border'"
                    class="relative border-2 border-dashed rounded-lg p-12 text-center transition-colors duration-150 cursor-pointer hover:border-primary-400">
                    <input 
                        type="file" 
                        @change="handleFileSelect($event)"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-2">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-dark-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <p class="text-base text-gray-600 dark:text-dark-text-secondary">
                            <span class="font-semibold text-primary-600 dark:text-primary-400">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-sm text-gray-500 dark:text-dark-text-muted">PNG, JPG, WebP up to 10MB</p>
                    </div>
                </div>
            </div>
            
            <!-- Original Image Preview -->
            <div x-show="originalImage" x-cloak class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Original Image</h3>
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <img :src="originalImage" class="max-w-full h-auto rounded-lg mx-auto" style="max-height: 400px">
                    <div class="mt-3 text-sm text-gray-600 dark:text-slate-400 text-center">
                        Current format: <span class="font-semibold uppercase" x-text="originalFormat"></span>
                    </div>
                </div>
            </div>
            
            <!-- Format Selection -->
            <div x-show="originalImage" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Convert To
                </label>
                <div class="grid grid-cols-3 gap-3">
                    <button 
                        @click="targetFormat = 'jpg'"
                        :class="targetFormat === 'jpg' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                        class="px-4 py-3 font-medium rounded-lg transition-colors">
                        JPG
                    </button>
                    <button 
                        @click="targetFormat = 'png'"
                        :class="targetFormat === 'png' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                        class="px-4 py-3 font-medium rounded-lg transition-colors">
                        PNG
                    </button>
                    <button 
                        @click="targetFormat = 'webp'"
                        :class="targetFormat === 'webp' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                        class="px-4 py-3 font-medium rounded-lg transition-colors">
                        WebP
                    </button>
                </div>
                <p class="mt-2 text-xs text-gray-600 dark:text-slate-400">
                    <strong>JPG:</strong> Best for photos, smaller files. 
                    <strong>PNG:</strong> Supports transparency, lossless. 
                    <strong>WebP:</strong> Modern format, great compression.
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="originalImage" x-cloak class="flex items-center gap-3 mb-6">
                <button 
                    @click="convertImage"
                    :disabled="processing || !targetFormat || originalFormat === targetFormat"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!processing">Convert Image</span>
                    <span x-show="processing">Converting...</span>
                </button>
                <button 
                    @click="reset"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Reset
                </button>
            </div>
            
            <!-- Same Format Warning -->
            <div x-show="originalImage && originalFormat === targetFormat" x-cloak class="mb-6 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
                <p class="text-sm text-amber-800 dark:text-amber-300">
                    The image is already in <span class="font-semibold uppercase" x-text="targetFormat"></span> format. Please select a different format to convert.
                </p>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <p class="text-sm text-red-800 dark:text-red-300" x-text="error"></p>
            </div>
            
            <!-- Converted Image Result -->
            <div x-show="convertedImage" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Converted Image</h3>
                
                <!-- Format Comparison -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                        <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Original Format</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white uppercase" x-text="originalFormat"></div>
                        <div class="text-sm text-gray-600 dark:text-slate-400 mt-2" x-text="formatFileSize(originalFileSize)"></div>
                    </div>
                    <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                        <div class="text-sm text-primary-800 dark:text-primary-300 mb-1">Converted Format</div>
                        <div class="text-2xl font-bold text-primary-700 dark:text-primary-300 uppercase" x-text="targetFormat"></div>
                        <div class="text-sm text-primary-800 dark:text-primary-300 mt-2" x-text="formatFileSize(convertedFileSize)"></div>
                    </div>
                </div>
                
                <!-- Converted Image Display -->
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4 mb-4">
                    <img :src="convertedImage" class="max-w-full h-auto rounded-lg mx-auto" style="max-height: 400px">
                </div>
                
                <!-- Download Button -->
                <button 
                    @click="downloadImage"
                    class="w-full px-5 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download Converted Image
                </button>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Image Converter</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Upload your image by clicking or dragging and dropping</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Select your desired output format (JPG, PNG, or WebP)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Convert Image" to process the conversion</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Preview the converted image and download it</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">When should I use JPG vs PNG?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Use JPG for photographs and complex images where file size matters. Use PNG for images with transparency, logos, graphics, or when you need lossless quality.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is WebP format?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    WebP is a modern image format developed by Google. It provides superior compression (smaller file sizes) compared to JPG and PNG while maintaining high quality. It supports both lossy and lossless compression, plus transparency.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does conversion reduce quality?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    PNG conversions are lossless. JPG and WebP use compression, so some quality loss may occur. However, our tool uses high-quality settings to maintain excellent image quality.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I convert PNG with transparency to JPG?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, but JPG doesn't support transparency. Transparent areas will be replaced with a white background during conversion.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Image Compressor"
                description="Reduce image file size"
                icon="🗜️"
                href="{{ url('/image-tools/image-compressor') }}"
            />
            <x-tool-card 
                title="Image Resizer"
                description="Resize images to custom dimensions"
                icon="📐"
                href="{{ url('/image-tools/image-resizer') }}"
            />
            <x-tool-card 
                title="Image Cropper"
                description="Crop images precisely"
                icon="✂️"
                href="{{ url('/image-tools/image-cropper') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function imageConverter() {
    return {
        dragging: false,
        originalImage: null,
        originalFileName: '',
        originalFile: null,
        originalFormat: '',
        originalFileSize: 0,
        targetFormat: 'png',
        convertedImage: null,
        convertedFileSize: 0,
        processing: false,
        error: '',
        
        handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                this.loadImage(file);
            }
        },
        
        handleDrop(event) {
            this.dragging = false;
            const file = event.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                this.loadImage(file);
            }
        },
        
        loadImage(file) {
            this.error = '';
            this.convertedImage = null;
            
            if (file.size > 10 * 1024 * 1024) {
                this.error = 'File size must be less than 10MB';
                return;
            }
            
            this.originalFile = file;
            this.originalFileName = file.name;
            this.originalFileSize = file.size;
            
            // Detect format from MIME type
            const mimeType = file.type;
            if (mimeType === 'image/jpeg' || mimeType === 'image/jpg') {
                this.originalFormat = 'jpg';
                this.targetFormat = 'png'; // Default to different format
            } else if (mimeType === 'image/png') {
                this.originalFormat = 'png';
                this.targetFormat = 'jpg';
            } else if (mimeType === 'image/webp') {
                this.originalFormat = 'webp';
                this.targetFormat = 'png';
            }
            
            const reader = new FileReader();
            reader.onload = (e) => {
                this.originalImage = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        
        async convertImage() {
            if (!this.originalFile || !this.targetFormat) return;
            
            if (this.originalFormat === this.targetFormat) {
                this.error = 'Please select a different format to convert to.';
                return;
            }
            
            this.processing = true;
            this.error = '';
            
            const formData = new FormData();
            formData.append('image', this.originalFile);
            formData.append('format', this.targetFormat);
            
            try {
                const response = await fetch('/api/image/convert', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.convertedImage = 'data:' + data.mime_type + ';base64,' + data.image;
                    this.convertedFileSize = data.size;
                } else {
                    this.error = 'Conversion failed. Please try again.';
                }
            } catch (err) {
                this.error = 'An error occurred. Please try again.';
                console.error(err);
            } finally {
                this.processing = false;
            }
        },
        
        downloadImage() {
            const link = document.createElement('a');
            link.href = this.convertedImage;
            const nameWithoutExt = this.originalFileName.replace(/\.[^/.]+$/, '');
            link.download = nameWithoutExt + '.' + this.targetFormat;
            link.click();
        },
        
        formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        },
        
        reset() {
            this.originalImage = null;
            this.originalFileName = '';
            this.originalFile = null;
            this.originalFormat = '';
            this.originalFileSize = 0;
            this.targetFormat = 'png';
            this.convertedImage = null;
            this.convertedFileSize = 0;
            this.error = '';
        }
    }
}
</script>
@endpush
