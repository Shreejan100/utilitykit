@extends('layouts.app')

@section('title', 'Meta Tag Generator - SEO Meta Tags | UtilityKit')
@section('meta_description', 'Free meta tag generator. Create SEO-optimized meta tags, Open Graph tags, and Twitter Cards for your website instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'SEO Tools', 'url' => url('/seo-tools')],
        ['label' => 'Meta Tag Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Meta Tag Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate SEO-optimized meta tags, Open Graph tags, and Twitter Cards for your website. Improve your social media sharing and search engine visibility.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="metaTagGenerator()">
            <!-- Input Form -->
            <div class="space-y-6 mb-6">
                <!-- Basic Meta Tags -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Meta Tags</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                Page Title <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text"
                                x-model="title"
                                @input="generateTags"
                                placeholder="My Awesome Website - Best Products"
                                maxlength="60"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">
                                <span x-text="title.length"></span>/60 characters (recommended: 50-60)
                            </p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                Meta Description <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                x-model="description"
                                @input="generateTags"
                                rows="3"
                                placeholder="A compelling description of your page that will appear in search results..."
                                maxlength="160"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
                            <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">
                                <span x-text="description.length"></span>/160 characters (recommended: 150-160)
                            </p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                Keywords (comma-separated)
                            </label>
                            <input 
                                type="text"
                                x-model="keywords"
                                @input="generateTags"
                                placeholder="web design, seo, digital marketing"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                Page URL
                            </label>
                            <input 
                                type="url"
                                x-model="url"
                                @input="generateTags"
                                placeholder="https://example.com/page"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                    </div>
                </div>
                
                <!-- Open Graph Tags -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Open Graph (Facebook)</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                OG Image URL
                            </label>
                            <input 
                                type="url"
                                x-model="ogImage"
                                @input="generateTags"
                                placeholder="https://example.com/image.jpg"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">
                                Recommended: 1200x630px (1.91:1 ratio)
                            </p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                OG Type
                            </label>
                            <select 
                                x-model="ogType"
                                @change="generateTags"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="website">Website</option>
                                <option value="article">Article</option>
                                <option value="product">Product</option>
                                <option value="profile">Profile</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Twitter Card Tags -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Twitter Card</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                Twitter Card Type
                            </label>
                            <select 
                                x-model="twitterCard"
                                @change="generateTags"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="summary">Summary</option>
                                <option value="summary_large_image">Summary with Large Image</option>
                                <option value="app">App</option>
                                <option value="player">Player</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                                Twitter Username (optional)
                            </label>
                            <input 
                                type="text"
                                x-model="twitterSite"
                                @input="generateTags"
                                placeholder="@yourusername"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Generate Button -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="generateTags"
                    :disabled="!title || !description"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                    Generate Meta Tags
                </button>
                <button 
                    @click="reset"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Reset
                </button>
            </div>
            
            <!-- Generated Tags Output -->
            <div x-show="metaTags" x-cloak>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Generated Meta Tags</h3>
                    <button 
                        @click="copyTags"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        Copy All Tags
                    </button>
                </div>
                <pre class="bg-gray-900 dark:bg-slate-950 text-emerald-400 p-4 rounded-lg overflow-x-auto text-sm font-mono"><code x-text="metaTags"></code></pre>
                <p class="mt-2 text-xs text-gray-600 dark:text-slate-400">
                    Copy these tags and paste them inside the &lt;head&gt; section of your HTML document.
                </p>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Meta Tag Generator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Fill in your page title and description (required fields)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Add optional information like keywords, URL, and social media images</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Configure Open Graph and Twitter Card settings for better social sharing</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Generate Meta Tags" to create your customized meta tags</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Copy the generated code and paste it into your HTML &lt;head&gt; section</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why are meta tags important for SEO?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Meta tags help search engines understand your page content and display relevant information in search results. They also control how your pages appear when shared on social media.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What are Open Graph tags?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Open Graph tags are meta tags that control how your page appears when shared on Facebook, LinkedIn, and other social platforms. They specify the title, image, description, and type of content.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the ideal meta description length?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The ideal meta description length is 150-160 characters. Google typically displays up to 160 characters in search results, so keeping it within this range ensures your full description is visible.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Do I need different meta tags for each page?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Each page should have unique meta tags that accurately describe that specific page's content. Duplicate meta tags across pages can hurt your SEO performance.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Robots.txt Generator"
                description="Generate robots.txt file for SEO"
                icon="🤖"
                href="{{ url('/seo-tools/robots-txt-generator') }}"
            />
            <x-tool-card 
                title="Lorem Ipsum Generator"
                description="Generate placeholder text"
                icon="📝"
                href="{{ url('/miscellaneous/lorem-ipsum-generator') }}"
            />
            <x-tool-card 
                title="Word Counter"
                description="Count words and characters"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function metaTagGenerator() {
    return {
        title: '',
        description: '',
        keywords: '',
        url: '',
        ogImage: '',
        ogType: 'website',
        twitterCard: 'summary_large_image',
        twitterSite: '',
        metaTags: '',
        
        generateTags() {
            if (!this.title || !this.description) {
                return;
            }
            
            let tags = [];
            
            // Basic Meta Tags
            tags.push(`<title>${this.escapeHtml(this.title)}</title>`);
            tags.push(`<meta name="description" content="${this.escapeHtml(this.description)}">`);
            
            if (this.keywords) {
                tags.push(`<meta name="keywords" content="${this.escapeHtml(this.keywords)}">`);
            }
            
            tags.push(`<meta name="viewport" content="width=device-width, initial-scale=1.0">`);
            tags.push(`<meta charset="UTF-8">`);
            
            // Open Graph Tags
            tags.push(`\n<!-- Open Graph / Facebook -->`);
            tags.push(`<meta property="og:type" content="${this.ogType}">`);
            tags.push(`<meta property="og:title" content="${this.escapeHtml(this.title)}">`);
            tags.push(`<meta property="og:description" content="${this.escapeHtml(this.description)}">`);
            
            if (this.url) {
                tags.push(`<meta property="og:url" content="${this.escapeHtml(this.url)}">`);
            }
            
            if (this.ogImage) {
                tags.push(`<meta property="og:image" content="${this.escapeHtml(this.ogImage)}">`);
            }
            
            // Twitter Card Tags
            tags.push(`\n<!-- Twitter -->`);
            tags.push(`<meta name="twitter:card" content="${this.twitterCard}">`);
            tags.push(`<meta name="twitter:title" content="${this.escapeHtml(this.title)}">`);
            tags.push(`<meta name="twitter:description" content="${this.escapeHtml(this.description)}">`);
            
            if (this.twitterSite) {
                tags.push(`<meta name="twitter:site" content="${this.escapeHtml(this.twitterSite)}">`);
            }
            
            if (this.ogImage) {
                tags.push(`<meta name="twitter:image" content="${this.escapeHtml(this.ogImage)}">`);
            }
            
            this.metaTags = tags.join('\n');
        },
        
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },
        
        async copyTags() {
            try {
                await navigator.clipboard.writeText(this.metaTags);
                this.showToast('Meta tags copied to clipboard!');
            } catch (err) {
                alert('Failed to copy to clipboard');
            }
        },
        
        reset() {
            this.title = '';
            this.description = '';
            this.keywords = '';
            this.url = '';
            this.ogImage = '';
            this.ogType = 'website';
            this.twitterCard = 'summary_large_image';
            this.twitterSite = '';
            this.metaTags = '';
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
