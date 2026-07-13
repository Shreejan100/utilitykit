@extends('layouts.app')

@section('title', 'Image Resizer - Resize Images Online | UtilityKit')
@section('meta_description', 'Free online image resizer. Resize images to custom dimensions with aspect ratio control. Supports JPG, PNG, WebP formats.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Image Tools', 'url' => url('/image-tools')],
        ['label' => 'Image Resizer']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Image Resizer</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Resize images to custom dimensions. Maintain aspect ratio or set exact width and height for your needs.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="imageResizer()">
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
                        accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-2">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-dark-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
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
                        <span x-text="originalWidth"></span> × <span x-text="originalHeight"></span> px
                    </div>
                </div>
            </div>
            
            <!-- Resize Options -->
            <div x-show="originalImage" x-cloak class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Resize Options</h3>
                
                <!-- Maintain Aspect Ratio Toggle -->
                <div class="mb-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="maintainRatio" @change="updateDimensions" class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-slate-300">Maintain aspect ratio</span>
                    </label>
                </div>
                
                <!-- Dimension Inputs -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Width (px)
                        </label>
                        <input 
                            type="number"
                            x-model.number="newWidth"
                            @input="updateHeight"
                            min="1"
                            :max="originalWidth * 2"
                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Height (px)
                        </label>
                        <input 
                            type="number"
                            x-model.number="newHeight"
                            @input="updateWidth"
                            min="1"
                            :max="originalHeight * 2"
                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
                
                <!-- Quick Size Presets -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Quick Presets
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                        <button @click="applyPreset(800, 600)" class="px-3 py-2 text-sm bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                            800×600
                        </button>
                        <button @click="applyPreset(1024, 768)" class="px-3 py-2 text-sm bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                            1024×768
                        </button>
                        <button @click="applyPreset(1920, 1080)" class="px-3 py-2 text-sm bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                            1920×1080
                        </button>
                        <button @click="applyPreset(2560, 1440)" class="px-3 py-2 text-sm bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                            2560×1440
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="originalImage" x-cloak class="flex items-center gap-3 mb-6">
                <button 
                    @click="resizeImage"
                    :disabled="processing || !newWidth || !newHeight"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!processing">Resize Image</span>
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
            
            <!-- Resized Image Result -->
            <div x-show="resizedImage" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Resized Image</h3>
                
                <!-- Dimension Comparison -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                        <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Original</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                            <span x-text="originalWidth"></span> × <span x-text="originalHeight"></span> px
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                        <div class="text-sm text-primary-800 dark:text-primary-300 mb-1">Resized</div>
                        <div class="text-2xl font-bold text-primary-700 dark:text-primary-300">
                            <span x-text="resizedWidth"></span> × <span x-text="resizedHeight"></span> px
                        </div>
                    </div>
                </div>
                
                <!-- Resized Image Display -->
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4 mb-4">
                    <img :src="resizedImage" class="max-w-full h-auto rounded-lg mx-auto" style="max-height: 400px">
                </div>
                
                <!-- Download Button -->
                <button 
                    @click="downloadImage"
                    class="w-full px-5 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download Resized Image
                </button>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Image Resizer</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Upload your image by clicking or dragging and dropping</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Choose whether to maintain aspect ratio or set exact dimensions</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Enter custom width and height, or use quick presets</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Resize Image" to process</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Download your resized image</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What does "maintain aspect ratio" mean?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Maintaining aspect ratio keeps the proportions of your image consistent. When enabled, changing width automatically adjusts height (and vice versa) to prevent distortion.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I make images larger?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, but enlarging images beyond their original size may reduce quality. For best results, it's recommended to resize images to smaller or similar dimensions.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What are the common image sizes?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Common sizes: 1920×1080 (Full HD), 1280×720 (HD), 1024×768 (standard), 800×600 (small web), 150×150 (profile pictures). Use our presets for quick resizing.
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
                title="Image Cropper"
                description="Crop images precisely"
                icon="✂️"
                href="{{ url('/image-tools/image-cropper') }}"
            />
            <x-tool-card 
                title="Image Converter"
                description="Convert image formats"
                icon="🔄"
                href="{{ url('/image-tools/jpg-to-png') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function imageResizer() {
    return {
        dragging: false,
        originalImage: null,
        originalFileName: '',
        originalFile: null,
        originalWidth: 0,
        originalHeight: 0,
        newWidth: 0,
        newHeight: 0,
        maintainRatio: true,
        resizedImage: null,
        resizedWidth: 0,
        resizedHeight: 0,
        processing: false,
        error: '',
        aspectRatio: 1,
        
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
            this.resizedImage = null;
            
            if (file.size > 10 * 1024 * 1024) {
                this.error = 'File size must be less than 10MB';
                return;
            }
            
            this.originalFile = file;
            this.originalFileName = file.name;
            
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = new Image();
                img.onload = () => {
                    this.originalWidth = img.width;
                    this.originalHeight = img.height;
                    this.newWidth = img.width;
                    this.newHeight = img.height;
                    this.aspectRatio = img.width / img.height;
                    this.originalImage = e.target.result;
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        
        updateHeight() {
            if (this.maintainRatio && this.newWidth) {
                this.newHeight = Math.round(this.newWidth / this.aspectRatio);
            }
        },
        
        updateWidth() {
            if (this.maintainRatio && this.newHeight) {
                this.newWidth = Math.round(this.newHeight * this.aspectRatio);
            }
        },
        
        updateDimensions() {
            if (this.maintainRatio) {
                this.updateHeight();
            }
        },
        
        applyPreset(width, height) {
            if (this.maintainRatio) {
                // Calculate which dimension to use based on aspect ratio
                const presetRatio = width / height;
                if (this.aspectRatio > presetRatio) {
                    this.newWidth = width;
                    this.updateHeight();
                } else {
                    this.newHeight = height;
                    this.updateWidth();
                }
            } else {
                this.newWidth = width;
                this.newHeight = height;
            }
        },
        
        async resizeImage() {
            if (!this.originalFile || !this.newWidth || !this.newHeight) return;
            
            this.processing = true;
            this.error = '';
            
            const formData = new FormData();
            formData.append('image', this.originalFile);
            formData.append('width', this.newWidth);
            formData.append('height', this.newHeight);
            formData.append('maintain_ratio', this.maintainRatio ? '1' : '0');
            
            try {
                const response = await fetch('/api/image/resize', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.resizedImage = 'data:' + data.mime_type + ';base64,' + data.image;
                    this.resizedWidth = data.width;
                    this.resizedHeight = data.height;
                } else {
                    this.error = 'Resize failed. Please try again.';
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
            link.href = this.resizedImage;
            link.download = 'resized-' + this.originalFileName;
            link.click();
        },
        
        reset() {
            this.originalImage = null;
            this.originalFileName = '';
            this.originalFile = null;
            this.originalWidth = 0;
            this.originalHeight = 0;
            this.newWidth = 0;
            this.newHeight = 0;
            this.resizedImage = null;
            this.resizedWidth = 0;
            this.resizedHeight = 0;
            this.maintainRatio = true;
            this.error = '';
        }
    }
}
</script>
@endpush
