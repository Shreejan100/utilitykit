@extends('layouts.app')

@section('title', 'Image Cropper - Crop Images Online | UtilityKit')
@section('meta_description', 'Free online image cropper. Crop images to exact dimensions with visual selector. Supports preset aspect ratios and custom dimensions.')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Image Tools', 'url' => url('/image-tools')],
        ['label' => 'Image Cropper']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Image Cropper</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Crop images to exact dimensions with visual selection. Choose preset aspect ratios or set custom dimensions.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="imageCropper()">
            <!-- Upload Area -->
            <div x-show="!originalImage" class="mb-6">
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-base text-gray-600 dark:text-dark-text-secondary">
                            <span class="font-semibold text-primary-600 dark:text-primary-400">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-sm text-gray-500 dark:text-dark-text-muted">PNG, JPG, WebP up to 10MB</p>
                    </div>
                </div>
            </div>
            
            <!-- Crop Interface -->
            <div x-show="originalImage && !croppedImage" x-cloak>
                <!-- Aspect Ratio Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Aspect Ratio
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-2">
                        <button 
                            @click="setAspectRatio('free')"
                            :class="aspectRatio === 'free' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            Free
                        </button>
                        <button 
                            @click="setAspectRatio('1:1')"
                            :class="aspectRatio === '1:1' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            1:1
                        </button>
                        <button 
                            @click="setAspectRatio('4:3')"
                            :class="aspectRatio === '4:3' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            4:3
                        </button>
                        <button 
                            @click="setAspectRatio('16:9')"
                            :class="aspectRatio === '16:9' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            16:9
                        </button>
                        <button 
                            @click="setAspectRatio('3:2')"
                            :class="aspectRatio === '3:2' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            3:2
                        </button>
                    </div>
                </div>
                
                <!-- Image Preview with Crop Area -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Select Crop Area (Drag to Select)
                    </label>
                    <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                        <div class="max-w-full" style="max-height: 500px;">
                            <img 
                                x-ref="cropImage"
                                :src="originalImage" 
                                class="max-w-full"
                                style="max-height: 500px; display: block;"
                                @load="initializeCropper">
                        </div>
                    </div>
                    <div class="mt-2 flex items-center gap-2 text-xs text-gray-600 dark:text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Drag the corners to resize, drag inside to move the crop area</span>
                    </div>
                </div>
                
                <!-- Crop Dimensions (Read-only Display) -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Crop Dimensions (Updated Automatically)
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <label class="text-xs text-gray-600 dark:text-slate-400 mb-1 block">X Position</label>
                            <div class="w-full px-3 py-2 bg-gray-100 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-sm">
                                <span x-text="Math.round(cropX)"></span> px
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-600 dark:text-slate-400 mb-1 block">Y Position</label>
                            <div class="w-full px-3 py-2 bg-gray-100 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-sm">
                                <span x-text="Math.round(cropY)"></span> px
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-600 dark:text-slate-400 mb-1 block">Width</label>
                            <div class="w-full px-3 py-2 bg-gray-100 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-sm">
                                <span x-text="Math.round(cropWidth)"></span> px
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-600 dark:text-slate-400 mb-1 block">Height</label>
                            <div class="w-full px-3 py-2 bg-gray-100 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-sm">
                                <span x-text="Math.round(cropHeight)"></span> px
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex items-center gap-3">
                    <button 
                        @click="cropImage"
                        :disabled="processing"
                        class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!processing">Crop Image</span>
                        <span x-show="processing">Processing...</span>
                    </button>
                    <button 
                        @click="reset"
                        class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                        Cancel
                    </button>
                </div>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <p class="text-sm text-red-800 dark:text-red-300" x-text="error"></p>
            </div>
            
            <!-- Cropped Image Result -->
            <div x-show="croppedImage" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Cropped Image</h3>
                
                <!-- Dimension Display -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                        <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Original</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                            <span x-text="imageWidth"></span> × <span x-text="imageHeight"></span> px
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                        <div class="text-sm text-primary-800 dark:text-primary-300 mb-1">Cropped</div>
                        <div class="text-2xl font-bold text-primary-700 dark:text-primary-300">
                            <span x-text="croppedWidth"></span> × <span x-text="croppedHeight"></span> px
                        </div>
                    </div>
                </div>
                
                <!-- Cropped Image Display -->
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4 mb-4">
                    <img :src="croppedImage" class="max-w-full h-auto rounded-lg mx-auto">
                </div>
                
                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button 
                        @click="downloadImage"
                        class="flex-1 px-5 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download Cropped Image
                    </button>
                    <button 
                        @click="reset"
                        class="px-5 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                        Crop Another
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Image Cropper</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Upload your image by clicking or dragging and dropping</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Select an aspect ratio (Free, 1:1, 4:3, 16:9, or 3:2) - or leave it free for custom dimensions</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span><strong>Drag the corners</strong> of the crop box to resize, <strong>drag inside</strong> the box to move it to the desired position</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Watch the dimensions update automatically as you adjust the crop area</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Crop Image" to process and download your cropped image</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What are aspect ratios?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Aspect ratio is the proportional relationship between width and height. 1:1 is square, 4:3 is standard photo, 16:9 is widescreen, 3:2 is classic photography. "Free" lets you crop to any dimensions.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I crop to exact pixel dimensions?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Use the dimension inputs to specify exact X, Y position and width/height in pixels. This gives you precise control over the crop area.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does cropping reduce image quality?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, cropping simply removes parts of the image. The cropped area retains the same quality as the original. No compression or quality loss occurs.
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
                title="Image Compressor"
                description="Reduce image file size"
                icon="🗜️"
                href="{{ url('/image-tools/image-compressor') }}"
            />
            <x-tool-card 
                title="Image Converter"
                description="Convert between image formats"
                icon="🔄"
                href="{{ url('/image-tools/image-converter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
<script>
function imageCropper() {
    return {
        dragging: false,
        originalImage: null,
        originalFileName: '',
        originalFile: null,
        imageWidth: 0,
        imageHeight: 0,
        cropX: 0,
        cropY: 0,
        cropWidth: 300,
        cropHeight: 300,
        aspectRatio: 'free',
        croppedImage: null,
        croppedWidth: 0,
        croppedHeight: 0,
        processing: false,
        error: '',
        cropper: null,
        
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
            this.croppedImage = null;
            
            if (file.size > 10 * 1024 * 1024) {
                this.error = 'File size must be less than 10MB';
                return;
            }
            
            this.originalFile = file;
            this.originalFileName = file.name;
            
            // Destroy existing cropper if any
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }
            
            const reader = new FileReader();
            reader.onload = (e) => {
                this.originalImage = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        
        initializeCropper() {
            const img = this.$refs.cropImage;
            if (img && !this.cropper) {
                this.imageWidth = img.naturalWidth;
                this.imageHeight = img.naturalHeight;
                
                // Initialize Cropper.js
                this.cropper = new Cropper(img, {
                    viewMode: 1,
                    dragMode: 'move',
                    aspectRatio: NaN, // Free aspect ratio by default
                    autoCropArea: 0.7,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                    crop: (event) => {
                        // Update crop dimensions in real-time
                        this.cropX = event.detail.x;
                        this.cropY = event.detail.y;
                        this.cropWidth = event.detail.width;
                        this.cropHeight = event.detail.height;
                    }
                });
            }
        },
        
        setAspectRatio(ratio) {
            this.aspectRatio = ratio;
            
            if (!this.cropper) return;
            
            const ratios = {
                'free': NaN,
                '1:1': 1,
                '4:3': 4/3,
                '16:9': 16/9,
                '3:2': 3/2
            };
            
            this.cropper.setAspectRatio(ratios[ratio]);
        },
        
        async cropImage() {
            if (!this.originalFile || !this.cropper) return;
            
            this.processing = true;
            this.error = '';
            
            // Get crop data from Cropper.js
            const cropData = this.cropper.getData(true); // true = rounded values
            
            const formData = new FormData();
            formData.append('image', this.originalFile);
            formData.append('x', cropData.x);
            formData.append('y', cropData.y);
            formData.append('width', cropData.width);
            formData.append('height', cropData.height);
            
            try {
                const response = await fetch('/api/image/crop', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.croppedImage = 'data:' + data.mime_type + ';base64,' + data.image;
                    this.croppedWidth = data.width;
                    this.croppedHeight = data.height;
                } else {
                    this.error = data.message || 'Crop failed. Please try again.';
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
            link.href = this.croppedImage;
            link.download = 'cropped-' + this.originalFileName;
            link.click();
        },
        
        reset() {
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }
            this.originalImage = null;
            this.originalFileName = '';
            this.originalFile = null;
            this.imageWidth = 0;
            this.imageHeight = 0;
            this.cropX = 0;
            this.cropY = 0;
            this.cropWidth = 300;
            this.cropHeight = 300;
            this.aspectRatio = 'free';
            this.croppedImage = null;
            this.croppedWidth = 0;
            this.croppedHeight = 0;
            this.error = '';
        }
    }
}
</script>
@endpush
