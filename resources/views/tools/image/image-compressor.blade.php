@extends('layouts.app')

@section('title', 'Image Compressor - Reduce Image Size | UtilityKit')
@section('meta_description', 'Free online image compressor. Reduce image file size while maintaining quality. Supports JPG, PNG, WebP formats.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Image Tools', 'url' => url('/image-tools')],
        ['label' => 'Image Compressor']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Image Compressor</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Reduce image file size while maintaining quality. Perfect for optimizing images for web use and faster loading times.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="imageCompressor()">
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
                    class="relative border-2 border-dashed rounded-lg p-12 text-center transition-colors duration-150 cursor-pointer hover:border-primary-400 dark:hover:border-primary-600">
                    <input 
                        type="file" 
                        @change="handleFileSelect($event)"
                        accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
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
                        <span x-text="originalFileName"></span> - <span x-text="formatFileSize(originalFileSize)"></span>
                    </div>
                </div>
            </div>
            
            <!-- Quality Slider -->
            <div x-show="originalImage" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Compression Quality: <span x-text="quality"></span>%
                </label>
                <input 
                    type="range"
                    x-model.number="quality"
                    min="1"
                    max="100"
                    step="1"
                    class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                    <span>Lower Quality (Smaller File)</span>
                    <span>Higher Quality (Larger File)</span>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="originalImage" x-cloak class="flex items-center gap-3 mb-6">
                <button 
                    @click="compressImage"
                    :disabled="processing"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!processing">Compress Image</span>
                    <span x-show="processing">Processing...</span>
                </button>
                <button 
                    @click="reset"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Reset
                </button>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <p class="text-sm text-red-800 dark:text-red-300" x-text="error"></p>
            </div>
            
            <!-- Compressed Image Result -->
            <div x-show="compressedImage" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Compressed Image</h3>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-4">
                        <div class="text-sm text-emerald-800 dark:text-emerald-300 mb-1">Original Size</div>
                        <div class="text-2xl font-bold text-emerald-700 dark:text-emerald-300" x-text="formatFileSize(originalFileSize)"></div>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                        <div class="text-sm text-blue-800 dark:text-blue-300 mb-1">Compressed Size</div>
                        <div class="text-2xl font-bold text-blue-700 dark:text-blue-300" x-text="formatFileSize(compressedFileSize)"></div>
                    </div>
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                        <div class="text-sm text-purple-800 dark:text-purple-300 mb-1">Size Reduction</div>
                        <div class="text-2xl font-bold text-purple-700 dark:text-purple-300" x-text="savingsPercent.toFixed(1) + '%'"></div>
                    </div>
                </div>
                
                <!-- Compressed Image Display -->
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4 mb-4">
                    <img :src="compressedImage" class="max-w-full h-auto rounded-lg mx-auto" style="max-height: 400px">
                </div>
                
                <!-- Download Button -->
                <button 
                    @click="downloadImage"
                    class="w-full px-5 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download Compressed Image
                </button>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Image Compressor</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click the upload area or drag and drop your image (JPG, PNG, WebP up to 10MB)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Adjust the quality slider to set your desired compression level (1-100%)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Compress Image" to process your image</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Review the compression statistics and preview the result</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Download Compressed Image" to save your optimized image</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Will compression reduce image quality?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, compression reduces quality slightly, but you control the balance. Higher quality settings (80-100) maintain excellent visual quality while still reducing file size. For web use, 70-80% is often ideal.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What quality level should I use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    For web images: 70-80% offers the best balance. For photos to be printed: use 85-95%. For thumbnails or backgrounds: 50-70% is often sufficient. Experiment to find the sweet spot for your needs.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are my images stored on your server?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, your images are processed and immediately deleted. We don't store or keep any copies of your uploaded images. Your privacy is guaranteed.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What image formats are supported?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    We support JPG, JPEG, PNG, GIF, and WebP formats. Maximum file size is 10MB per image.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Image Resizer"
                description="Resize images to custom dimensions"
                icon="📐"
                href="{{ url('/image-tools/image-resizer') }}"
            />
            <x-tool-card 
                title="Image Converter"
                description="Convert between image formats"
                icon="🔄"
                href="{{ url('/image-tools/jpg-to-png') }}"
            />
            <x-tool-card 
                title="Image Cropper"
                description="Crop images to exact dimensions"
                icon="✂️"
                href="{{ url('/image-tools/image-cropper') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function imageCompressor() {
    return {
        dragging: false,
        originalImage: null,
        originalFileName: '',
        originalFileSize: 0,
        originalFile: null,
        quality: 80,
        compressedImage: null,
        compressedFileSize: 0,
        savingsPercent: 0,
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
            this.compressedImage = null;
            
            if (file.size > 10 * 1024 * 1024) {
                this.error = 'File size must be less than 10MB';
                return;
            }
            
            this.originalFile = file;
            this.originalFileName = file.name;
            this.originalFileSize = file.size;
            
            const reader = new FileReader();
            reader.onload = (e) => {
                this.originalImage = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        
        async compressImage() {
            if (!this.originalFile) return;
            
            this.processing = true;
            this.error = '';
            
            const formData = new FormData();
            formData.append('image', this.originalFile);
            formData.append('quality', this.quality);
            
            try {
                const response = await fetch('/api/image/compress', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.compressedImage = 'data:' + data.mime_type + ';base64,' + data.image;
                    this.compressedFileSize = data.compressed_size;
                    this.savingsPercent = data.savings_percent;
                } else {
                    this.error = data.message || 'Compression failed. Please try again.';
                }
            } catch (err) {
                this.error = 'An error occurred: ' + err.message + '. Please enable GD extension in php.ini';
                console.error('Compression error:', err);
            } finally {
                this.processing = false;
            }
        },
        
        downloadImage() {
            const link = document.createElement('a');
            link.href = this.compressedImage;
            link.download = 'compressed-' + this.originalFileName;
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
            this.originalFileSize = 0;
            this.originalFile = null;
            this.compressedImage = null;
            this.compressedFileSize = 0;
            this.savingsPercent = 0;
            this.quality = 80;
            this.error = '';
        }
    }
}
</script>
@endpush
