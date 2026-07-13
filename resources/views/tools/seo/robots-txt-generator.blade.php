@extends('layouts.app')

@section('title', 'Robots.txt Generator - Create SEO Robots File | UtilityKit')
@section('meta_description', 'Free robots.txt generator. Create SEO-friendly robots.txt files with allow/disallow rules for search engine crawlers.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'SEO Tools', 'url' => url('/seo-tools')],
        ['label' => 'Robots.txt Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Robots.txt Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create a robots.txt file for your website to control how search engines crawl your content. Generate rules for different user agents.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="robotsTxtGenerator()">
            <!-- Quick Templates -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Quick Templates
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <button 
                        @click="applyTemplate('allow-all')"
                        class="px-4 py-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-900 dark:text-emerald-300 font-medium rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-900/30 transition-colors">
                        Allow All Crawlers
                    </button>
                    <button 
                        @click="applyTemplate('block-all')"
                        class="px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-300 font-medium rounded-lg hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors">
                        Block All Crawlers
                    </button>
                    <button 
                        @click="applyTemplate('standard')"
                        class="px-4 py-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 text-blue-900 dark:text-blue-300 font-medium rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-colors">
                        Standard Template
                    </button>
                </div>
            </div>
            
            <!-- Configuration -->
            <div class="space-y-6 mb-6">
                <!-- Sitemap URL -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Sitemap URL (optional)
                    </label>
                    <input 
                        type="url"
                        x-model="sitemapUrl"
                        @input="generateRobotsTxt"
                        placeholder="https://example.com/sitemap.xml"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">
                        Add your sitemap URL to help search engines discover your content
                    </p>
                </div>
                
                <!-- Crawl Delay -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Crawl Delay (seconds, optional)
                    </label>
                    <input 
                        type="number"
                        x-model.number="crawlDelay"
                        @input="generateRobotsTxt"
                        min="0"
                        max="60"
                        placeholder="0"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-600 dark:text-slate-400">
                        Set delay between crawler requests (0 = no delay)
                    </p>
                </div>
                
                <!-- Rules -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                            Crawl Rules
                        </label>
                        <button 
                            @click="addRule"
                            class="px-3 py-1.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white text-sm font-medium rounded-lg transition-colors">
                            + Add Rule
                        </button>
                    </div>
                    
                    <div class="space-y-3">
                        <template x-for="(rule, index) in rules" :key="index">
                            <div class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg">
                                <select 
                                    x-model="rules[index].type"
                                    @change="generateRobotsTxt"
                                    class="px-3 py-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    <option value="Allow">Allow</option>
                                    <option value="Disallow">Disallow</option>
                                </select>
                                <input 
                                    type="text"
                                    x-model="rules[index].path"
                                    @input="generateRobotsTxt"
                                    placeholder="/path/ or /page.html"
                                    class="flex-1 px-4 py-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <button 
                                    @click="removeRule(index)"
                                    class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- Common Paths to Block -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Common Paths to Block (check to add)
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <label class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-800">
                            <input type="checkbox" @change="toggleCommonPath('/admin/')" class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                            <span class="text-sm text-gray-900 dark:text-white font-mono">/admin/</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-800">
                            <input type="checkbox" @change="toggleCommonPath('/wp-admin/')" class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                            <span class="text-sm text-gray-900 dark:text-white font-mono">/wp-admin/</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-800">
                            <input type="checkbox" @change="toggleCommonPath('/cgi-bin/')" class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                            <span class="text-sm text-gray-900 dark:text-white font-mono">/cgi-bin/</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-800">
                            <input type="checkbox" @change="toggleCommonPath('/private/')" class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                            <span class="text-sm text-gray-900 dark:text-white font-mono">/private/</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Generated Robots.txt -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                        Generated Robots.txt
                    </label>
                    <button 
                        @click="copyRobotsTxt"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        Copy Robots.txt
                    </button>
                </div>
                <pre class="bg-gray-900 dark:bg-slate-950 text-emerald-400 p-4 rounded-lg overflow-x-auto text-sm font-mono min-h-[200px]"><code x-text="robotsTxt"></code></pre>
                <p class="mt-2 text-xs text-gray-600 dark:text-slate-400">
                    Save this content as "robots.txt" and upload it to your website's root directory.
                </p>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Robots.txt Generator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Choose a quick template or build custom rules from scratch</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Add your sitemap URL to help search engines discover your content</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Set crawl delay if needed (useful for rate-limiting crawlers)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Add Allow/Disallow rules for specific paths you want to control</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Copy the generated content and save it as "robots.txt"</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">6</span>
                <span>Upload robots.txt to your website's root directory (e.g., https://example.com/robots.txt)</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is a robots.txt file?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    A robots.txt file tells search engine crawlers which pages or sections of your site they can or cannot access. It's placed in your website's root directory.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Do I need a robots.txt file?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    While not mandatory, a robots.txt file is recommended for most websites. It helps control crawler access, prevent indexing of private pages, and direct crawlers to your sitemap.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does robots.txt block pages from search results?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, robots.txt only prevents crawling, not indexing. Pages can still appear in search results if linked from other sites. Use noindex meta tags for true blocking from search results.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I have multiple robots.txt files?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, you can only have one robots.txt file per domain, and it must be in the root directory. Subdirectories cannot have their own robots.txt files.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Meta Tag Generator"
                description="Generate SEO meta tags"
                icon="🏷️"
                href="{{ url('/seo-tools/meta-tag-generator') }}"
            />
            <x-tool-card 
                title="Word Counter"
                description="Count words and characters"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Lorem Ipsum Generator"
                description="Generate placeholder text"
                icon="📝"
                href="{{ url('/miscellaneous/lorem-ipsum-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function robotsTxtGenerator() {
    return {
        sitemapUrl: '',
        crawlDelay: 0,
        rules: [],
        robotsTxt: '',
        
        init() {
            this.applyTemplate('standard');
        },
        
        applyTemplate(template) {
            this.rules = [];
            
            if (template === 'allow-all') {
                this.rules = [{ type: 'Allow', path: '/' }];
            } else if (template === 'block-all') {
                this.rules = [{ type: 'Disallow', path: '/' }];
            } else if (template === 'standard') {
                this.rules = [
                    { type: 'Allow', path: '/' },
                    { type: 'Disallow', path: '/admin/' },
                    { type: 'Disallow', path: '/private/' }
                ];
            }
            
            this.generateRobotsTxt();
        },
        
        addRule() {
            this.rules.push({ type: 'Disallow', path: '/' });
            this.generateRobotsTxt();
        },
        
        removeRule(index) {
            this.rules.splice(index, 1);
            this.generateRobotsTxt();
        },
        
        toggleCommonPath(path) {
            const index = this.rules.findIndex(r => r.path === path && r.type === 'Disallow');
            if (index >= 0) {
                this.rules.splice(index, 1);
            } else {
                this.rules.push({ type: 'Disallow', path: path });
            }
            this.generateRobotsTxt();
        },
        
        generateRobotsTxt() {
            let content = [];
            
            // Header comment
            content.push('# robots.txt generated by UtilityKit');
            content.push('# https://www.robotstxt.org/robotstxt.html');
            content.push('');
            
            // User-agent
            content.push('User-agent: *');
            
            // Rules
            if (this.rules.length > 0) {
                this.rules.forEach(rule => {
                    if (rule.path && rule.path.trim()) {
                        content.push(`${rule.type}: ${rule.path}`);
                    }
                });
            } else {
                content.push('Allow: /');
            }
            
            // Crawl delay
            if (this.crawlDelay && this.crawlDelay > 0) {
                content.push('');
                content.push(`Crawl-delay: ${this.crawlDelay}`);
            }
            
            // Sitemap
            if (this.sitemapUrl && this.sitemapUrl.trim()) {
                content.push('');
                content.push(`Sitemap: ${this.sitemapUrl}`);
            }
            
            this.robotsTxt = content.join('\n');
        },
        
        async copyRobotsTxt() {
            try {
                await navigator.clipboard.writeText(this.robotsTxt);
                this.showToast('Robots.txt copied to clipboard!');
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
