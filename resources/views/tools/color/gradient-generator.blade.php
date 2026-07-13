@extends('layouts.app')

@section('title', 'CSS Gradient Generator - Create Beautiful Gradients | UtilityKit')
@section('meta_description', 'Free CSS gradient generator. Create beautiful linear and radial gradients with live preview. Copy CSS code instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Color Tools', 'url' => url('/color-tools')],
        ['label' => 'Gradient Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">CSS Gradient Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create beautiful CSS gradients with live preview. Generate linear and radial gradients with custom colors and directions.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="gradientGenerator()">
            <!-- Gradient Preview -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Gradient Preview
                </label>
                <div 
                    class="w-full h-64 rounded-lg border-2 border-gray-200 dark:border-dark-border shadow-inner"
                    :style="gradientStyle">
                </div>
            </div>
            
            <!-- Gradient Type -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Gradient Type
                </label>
                <div class="flex gap-3">
                    <button 
                        @click="type = 'linear'; updateGradient()"
                        class="flex-1 px-4 py-3 rounded-lg font-medium transition-colors"
                        :class="type === 'linear' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'">
                        Linear
                    </button>
                    <button 
                        @click="type = 'radial'; updateGradient()"
                        class="flex-1 px-4 py-3 rounded-lg font-medium transition-colors"
                        :class="type === 'radial' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-slate-600'">
                        Radial
                    </button>
                </div>
            </div>
            
            <!-- Direction (Linear only) -->
            <div x-show="type === 'linear'" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Direction: <span x-text="direction + '°'"></span>
                </label>
                <input 
                    type="range"
                    x-model.number="direction"
                    @input="updateGradient"
                    min="0"
                    max="360"
                    step="1"
                    class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                    <span>0° (↑)</span>
                    <span>90° (→)</span>
                    <span>180° (↓)</span>
                    <span>270° (←)</span>
                </div>
            </div>
            
            <!-- Color Stops -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-3">
                    <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                        Color Stops
                    </label>
                    <button 
                        @click="addColorStop"
                        :disabled="colors.length >= 5"
                        class="px-3 py-1.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        + Add Color
                    </button>
                </div>
                
                <div class="space-y-3">
                    <template x-for="(color, index) in colors" :key="index">
                        <div class="flex items-center gap-3">
                            <input 
                                type="color"
                                x-model="colors[index]"
                                @input="updateGradient"
                                class="w-12 h-12 rounded-lg cursor-pointer border-2 border-gray-200 dark:border-dark-border">
                            <input 
                                type="text"
                                x-model="colors[index]"
                                @input="updateGradient"
                                class="flex-1 px-4 py-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono uppercase focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <button 
                                @click="removeColorStop(index)"
                                x-show="colors.length > 2"
                                class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
            
            <!-- CSS Output -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                        CSS Code
                    </label>
                    <button 
                        @click="copyCSS"
                        class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-md hover:bg-gray-50 dark:hover:bg-slate-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        Copy CSS
                    </button>
                </div>
                <pre class="bg-gray-900 dark:bg-slate-950 text-emerald-400 p-4 rounded-lg overflow-x-auto text-sm font-mono"><code x-text="cssCode"></code></pre>
            </div>
            
            <!-- Preset Gradients -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Preset Gradients</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <button 
                        @click="applyPreset(['#667eea', '#764ba2'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%)">
                    </button>
                    <button 
                        @click="applyPreset(['#f093fb', '#f5576c'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%)">
                    </button>
                    <button 
                        @click="applyPreset(['#4facfe', '#00f2fe'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)">
                    </button>
                    <button 
                        @click="applyPreset(['#43e97b', '#38f9d7'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)">
                    </button>
                    <button 
                        @click="applyPreset(['#fa709a', '#fee140'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%)">
                    </button>
                    <button 
                        @click="applyPreset(['#30cfd0', '#330867'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%)">
                    </button>
                    <button 
                        @click="applyPreset(['#a8edea', '#fed6e3'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)">
                    </button>
                    <button 
                        @click="applyPreset(['#ff9a9e', '#fecfef', '#fecfef'])"
                        class="h-20 rounded-lg border-2 border-gray-200 dark:border-dark-border hover:scale-105 transition-transform"
                        style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%)">
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Gradient Generator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Choose between Linear or Radial gradient type</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>For linear gradients, adjust the direction slider (0-360 degrees)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Pick colors for each stop using the color pickers or by typing HEX codes</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Add or remove color stops (2-5 colors supported)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Copy CSS" to copy the generated code to your clipboard</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">6</span>
                <span>Try preset gradients for quick inspiration</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between linear and radial gradients?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Linear gradients transition colors along a straight line in a specified direction. Radial gradients transition colors from a center point outward in a circular pattern.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I use the generated CSS?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Copy the CSS code and paste it into your stylesheet as the background property of any element. For example: .my-div { background: [paste code here]; }
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are CSS gradients supported in all browsers?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, CSS gradients are well-supported in all modern browsers including Chrome, Firefox, Safari, and Edge. They work on both desktop and mobile browsers.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I add more than 5 colors?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    This tool supports up to 5 color stops for simplicity. However, CSS gradients can have unlimited color stops. You can manually edit the CSS code to add more.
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
                description="Pick colors with HEX, RGB, HSL output"
                icon="🎨"
                href="{{ url('/color-tools/color-picker') }}"
            />
            <x-tool-card 
                title="HEX ↔ RGB Converter"
                description="Convert between color formats"
                icon="🔄"
                href="{{ url('/color-tools/hex-rgb-converter') }}"
            />
            <x-tool-card 
                title="Image Tools"
                description="Edit and optimize images"
                icon="🖼️"
                href="{{ url('/image-tools') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function gradientGenerator() {
    return {
        type: 'linear',
        direction: 90,
        colors: ['#667eea', '#764ba2'],
        gradientStyle: '',
        cssCode: '',
        
        init() {
            this.updateGradient();
        },
        
        updateGradient() {
            if (this.type === 'linear') {
                const colorStops = this.colors.join(', ');
                this.gradientStyle = `background: linear-gradient(${this.direction}deg, ${colorStops})`;
                this.cssCode = `background: linear-gradient(${this.direction}deg, ${colorStops});`;
            } else {
                const colorStops = this.colors.join(', ');
                this.gradientStyle = `background: radial-gradient(circle, ${colorStops})`;
                this.cssCode = `background: radial-gradient(circle, ${colorStops});`;
            }
        },
        
        addColorStop() {
            if (this.colors.length < 5) {
                this.colors.push('#ff6b6b');
                this.updateGradient();
            }
        },
        
        removeColorStop(index) {
            if (this.colors.length > 2) {
                this.colors.splice(index, 1);
                this.updateGradient();
            }
        },
        
        applyPreset(colors) {
            this.colors = [...colors];
            this.updateGradient();
        },
        
        async copyCSS() {
            try {
                await navigator.clipboard.writeText(this.cssCode);
                this.showToast('CSS code copied to clipboard!');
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
