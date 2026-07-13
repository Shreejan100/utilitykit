@extends('layouts.app')

@section('title', 'Image Watermark Tool - Add Watermark to Images | UtilityKit')
@section('meta_description', 'Free online image watermark tool. Add text watermarks to protect your images. Customize position, size, and opacity.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Image Tools', 'url' => url('/image-tools')],
        ['label' => 'Image Watermark']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Image Watermark Tool</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Add text watermarks to your images to protect copyright and brand your content. Customize position, size, and transparency.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="imageWatermark()">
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
                </div>
            </div>
            
            <!-- Watermark Settings -->
            <div x-show="originalImage" x-cloak class="space-y-6 mb-6">
                <!-- Watermark Text -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Watermark Text
                    </label>
                    <input 
                        type="text"
                        x-model="watermarkText"
                        placeholder="© 2026 Your Brand"
                        maxlength="255"
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">
                        Enter the text you want to display as a watermark
                    </p>
                </div>
                
                <!-- Position Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-3">
                        Watermark Position
                    </label>
                    <div class="grid grid-cols-3 gap-2">
                        <button 
                            @click="position = 'top-left'"
                            :class="position === 'top-left' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Top Left
                        </button>
                        <button 
                            @click="position = 'top-center'"
                            :class="position === 'top-center' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Top Center
                        </button>
                        <button 
                            @click="position = 'top-right'"
                            :class="position === 'top-right' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Top Right
                        </button>
                        <button 
                            @click="position = 'center-left'"
                            :class="position === 'center-left' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Middle Left
                        </button>
                        <button 
                            @click="position = 'center'"
                            :class="position === 'center' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Center
                        </button>
                        <button 
                            @click="position = 'center-right'"
                            :class="position === 'center-right' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Middle Right
                        </button>
                        <button 
                            @click="position = 'bottom-left'"
                            :class="position === 'bottom-left' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Bottom Left
                        </button>
                        <button 
                            @click="position = 'bottom-center'"
                            :class="position === 'bottom-center' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Bottom Center
                        </button>
                        <button 
                            @click="position = 'bottom-right'"
                            :class="position === 'bottom-right' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-dark-border hover:border-primary-400'"
                            class="px-3 py-2 border rounded-lg text-sm font-medium transition-colors">
                            Bottom Right
                        </button>
                    </div>
                </div>
                
                <!-- Font Size Slider -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Font Size: <span x-text="fontSize"></span>px
                    </label>
                    <input 
                        type="range"
                        x-model.number="fontSize"
                        min="12"
                        max="72"
                        step="2"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>12px</span>
                        <span>72px</span>
                    </div>
                </div>
                
                <!-- Watermark Color -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-3">
                        Watermark Color
                    </label>
                    <div class="flex gap-3 items-center">
                        <!-- Color Picker -->
                        <div class="flex-shrink-0">
                            <input 
                                type="color"
                                x-model="color"
                                class="w-16 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border cursor-pointer bg-white dark:bg-slate-800">
                        </div>
                        <!-- Quick Color Presets -->
                        <div class="flex gap-2 flex-wrap">
                            <button 
                                @click="color = '#ffffff'"
                                :class="color === '#ffffff' ? 'ring-2 ring-primary-500 ring-offset-2' : ''"
                                class="w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border bg-white shadow-sm hover:scale-110 transition-transform"
                                title="White"></button>
                            <button 
                                @click="color = '#000000'"
                                :class="color === '#000000' ? 'ring-2 ring-primary-500 ring-offset-2' : ''"
                                class="w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border bg-black shadow-sm hover:scale-110 transition-transform"
                                title="Black"></button>
                            <button 
                                @click="color = '#ef4444'"
                                :class="color === '#ef4444' ? 'ring-2 ring-primary-500 ring-offset-2' : ''"
                                class="w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border shadow-sm hover:scale-110 transition-transform"
                                style="background-color: #ef4444;"
                                title="Red"></button>
                            <button 
                                @click="color = '#3b82f6'"
                                :class="color === '#3b82f6' ? 'ring-2 ring-primary-500 ring-offset-2' : ''"
                                class="w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border shadow-sm hover:scale-110 transition-transform"
                                style="background-color: #3b82f6;"
                                title="Blue"></button>
                            <button 
                                @click="color = '#22c55e'"
                                :class="color === '#22c55e' ? 'ring-2 ring-primary-500 ring-offset-2' : ''"
                                class="w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border shadow-sm hover:scale-110 transition-transform"
                                style="background-color: #22c55e;"
                                title="Green"></button>
                            <button 
                                @click="color = '#f59e0b'"
                                :class="color === '#f59e0b' ? 'ring-2 ring-primary-500 ring-offset-2' : ''"
                                class="w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border shadow-sm hover:scale-110 transition-transform"
                                style="background-color: #f59e0b;"
                                title="Orange"></button>
                            <button 
                                @click="color = '#a855f7'"
                                :class="color === '#a855f7' ? 'ring-2 ring-primary-500 ring-offset-2' : ''"
                                class="w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-dark-border shadow-sm hover:scale-110 transition-transform"
                                style="background-color: #a855f7;"
                                title="Purple"></button>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-slate-400">
                        Choose a color or click quick presets. White/light colors work best on dark images, black on light images.
                    </p>
                </div>
                
                <!-- Opacity Slider -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Opacity: <span x-text="opacity"></span>%
                    </label>
                    <input 
                        type="range"
                        x-model.number="opacity"
                        min="10"
                        max="100"
                        step="5"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>10% (More Transparent)</span>
                        <span>100% (Opaque)</span>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="originalImage" x-cloak class="flex items-center gap-3 mb-6">
                <button 
                    @click="addWatermark"
                    :disabled="processing || !watermarkText.trim()"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!processing">Add Watermark</span>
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
            
            <!-- Watermarked Image Result -->
            <div x-show="watermarkedImage" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Watermarked Image</h3>
                
                <!-- Preview -->
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4 mb-4">
                    <img :src="watermarkedImage" class="max-w-full h-auto rounded-lg mx-auto" style="max-height: 500px">
                </div>
                
                <!-- Download Button -->
                <button 
                    @click="downloadImage"
                    class="w-full px-5 py-3 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download Watermarked Image
                </button>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Image Watermark Tool</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click the upload area or drag and drop your image (JPG, PNG, WebP up to 10MB)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter your watermark text (e.g., "© 2026 Your Brand" or "Your Website")</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Select the position where you want the watermark to appear (9 options available)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Adjust the font size (12-72px) to make the watermark more or less prominent</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Choose a watermark color using the color picker or quick presets - white for dark images, black for light images</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">6</span>
                <span>Set the opacity (10-100%) - lower values create subtle watermarks, higher values are more visible</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">7</span>
                <span>Click "Add Watermark" to process your image</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">8</span>
                <span>Preview the result and click "Download Watermarked Image" to save</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why add watermarks to images?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Watermarks protect copyright, prevent unauthorized use, provide branding, and help track image distribution. They're essential for photographers, artists, and content creators sharing work online.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the best opacity for watermarks?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    For subtle protection: 20-40% opacity. For clear branding: 60-80%. For maximum visibility: 90-100%. The ideal opacity balances visibility with not overpowering the image content.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Where should I place the watermark?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Bottom right is most common and least intrusive. Bottom center works for landscapes. Center position is harder to remove but more distracting. Choose based on your image composition and protection needs.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can watermarks be removed?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Simple watermarks can be removed with photo editing tools, but they still deter casual theft. For stronger protection, use center placement, larger size, or multiple watermarks across the image.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 5 ? null : 5" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are my images stored on your server?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 5" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, your images are processed and immediately deleted. We don't store or keep any copies. Your privacy and security are guaranteed.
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
function imageWatermark() {
    return {
        dragging: false,
        originalImage: null,
        originalFileName: '',
        originalFile: null,
        watermarkText: '',
        position: 'bottom-right',
        fontSize: 24,
        opacity: 50,
        color: '#ffffff',
        watermarkedImage: null,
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
            this.watermarkedImage = null;
            
            if (file.size > 10 * 1024 * 1024) {
                this.error = 'File size must be less than 10MB';
                return;
            }
            
            this.originalFile = file;
            this.originalFileName = file.name;
            
            const reader = new FileReader();
            reader.onload = (e) => {
                this.originalImage = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        
        async addWatermark() {
            if (!this.originalFile || !this.watermarkText.trim()) return;
            
            this.processing = true;
            this.error = '';
            
            const formData = new FormData();
            formData.append('image', this.originalFile);
            formData.append('watermark_text', this.watermarkText);
            formData.append('position', this.position);
            formData.append('opacity', this.opacity);
            formData.append('font_size', this.fontSize);
            formData.append('color', this.color);
            
            try {
                const response = await fetch('/api/image/watermark', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.watermarkedImage = 'data:' + data.mime_type + ';base64,' + data.image;
                } else {
                    this.error = 'Watermark failed. Please try again.';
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
            link.href = this.watermarkedImage;
            link.download = 'watermarked-' + this.originalFileName;
            link.click();
        },
        
        reset() {
            this.originalImage = null;
            this.originalFileName = '';
            this.originalFile = null;
            this.watermarkText = '';
            this.position = 'bottom-right';
            this.fontSize = 24;
            this.opacity = 50;
            this.color = '#ffffff';
            this.watermarkedImage = null;
            this.error = '';
        }
    }
}
</script>
@endpush
