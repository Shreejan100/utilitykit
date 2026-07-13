@extends('layouts.app')

@section('title', 'Sitemap Generator - Create XML Sitemaps | UtilityKit')
@section('meta_description', 'Free XML sitemap generator. Create search engine-friendly sitemaps for better website indexing and SEO.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'SEO Tools', 'url' => url('/seo-tools')],
        ['label' => 'Sitemap Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Sitemap Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create XML sitemaps for better search engine indexing. Add URLs with priority and update frequency settings.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="sitemapGenerator()">
            <!-- Add URL Form -->
            <div class="space-y-4 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            URL <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="url"
                            x-model="newUrl.loc"
                            @keydown.enter="addUrl"
                            placeholder="https://example.com/page"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Priority
                        </label>
                        <select 
                            x-model="newUrl.priority"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="1.0">1.0 (Highest)</option>
                            <option value="0.9">0.9</option>
                            <option value="0.8">0.8</option>
                            <option value="0.7">0.7</option>
                            <option value="0.6">0.6</option>
                            <option value="0.5">0.5 (Medium)</option>
                            <option value="0.4">0.4</option>
                            <option value="0.3">0.3</option>
                            <option value="0.2">0.2</option>
                            <option value="0.1">0.1 (Lowest)</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Change Frequency
                        </label>
                        <select 
                            x-model="newUrl.changefreq"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="always">Always</option>
                            <option value="hourly">Hourly</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                            <option value="never">Never</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Last Modified (Optional)
                        </label>
                        <input 
                            type="date"
                            x-model="newUrl.lastmod"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                
                <button 
                    @click="addUrl"
                    class="w-full md:w-auto px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    + Add URL
                </button>
            </div>
            
            <!-- URLs List -->
            <div x-show="urls.length > 0" x-cloak class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        URLs (<span x-text="urls.length"></span>)
                    </h3>
                    <button 
                        @click="clearAll"
                        class="text-sm text-red-600 dark:text-red-400 hover:underline">
                        Clear All
                    </button>
                </div>
                
                <div class="space-y-2">
                    <template x-for="(url, index) in urls" :key="index">
                        <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="url.loc"></div>
                                    <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">
                                        Priority: <span x-text="url.priority"></span> • 
                                        Change: <span x-text="url.changefreq"></span>
                                        <template x-if="url.lastmod">
                                            • Last Modified: <span x-text="url.lastmod"></span>
                                        </template>
                                    </div>
                                </div>
                                <button 
                                    @click="removeUrl(index)"
                                    class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="urls.length > 0" x-cloak class="flex items-center gap-3 mb-6">
                <button 
                    @click="generateSitemap"
                    class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    Generate Sitemap
                </button>
                <button 
                    @click="downloadSitemap"
                    :disabled="!sitemapXml"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    Download sitemap.xml
                </button>
                <button 
                    @click="copySitemap"
                    :disabled="!sitemapXml"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                    Copy XML
                </button>
            </div>
            
            <!-- Generated Sitemap -->
            <div x-show="sitemapXml" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Generated XML Sitemap
                </label>
                <textarea 
                    :value="sitemapXml"
                    readonly
                    rows="12"
                    class="w-full px-4 py-3 bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono text-xs resize-none"></textarea>
            </div>
            
            <!-- Empty State -->
            <div x-show="urls.length === 0" class="text-center py-12">
                <svg class="w-16 h-16 text-gray-400 dark:text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-gray-600 dark:text-slate-400 mb-2">No URLs added yet</p>
                <p class="text-sm text-gray-500 dark:text-slate-500">Add your website URLs above to generate a sitemap</p>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Sitemap Generator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter the URL of each page you want to include in your sitemap</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Set the priority (0.0 to 1.0) and change frequency for each URL</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Generate Sitemap" to create the XML sitemap</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Download the sitemap.xml file and upload it to your website's root directory</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Submit your sitemap URL to Google Search Console and Bing Webmaster Tools</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is an XML sitemap?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    An XML sitemap is a file that lists all important pages on your website, helping search engines discover and index your content more efficiently.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What does priority mean?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Priority indicates the relative importance of pages on your site (0.0 to 1.0). Your homepage typically has 1.0, while less important pages have lower values.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Where should I upload the sitemap?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Upload sitemap.xml to your website's root directory (e.g., https://example.com/sitemap.xml), then submit the URL to search engine webmaster tools.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How often should I update my sitemap?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Update your sitemap whenever you add new pages, remove pages, or make significant changes to your site structure. Search engines will recrawl periodically.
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
                description="Create robots.txt files"
                icon="🤖"
                href="{{ url('/seo-tools/robots-txt-generator') }}"
            />
            <x-tool-card 
                title="Meta Tag Generator"
                description="Generate SEO meta tags"
                icon="🏷️"
                href="{{ url('/seo-tools/meta-tag-generator') }}"
            />
            <x-tool-card 
                title="URL Encoder/Decoder"
                description="Encode and decode URLs"
                icon="🔗"
                href="{{ url('/seo-tools/url-encoder-decoder') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function sitemapGenerator() {
    return {
        urls: [],
        newUrl: {
            loc: '',
            priority: '0.8',
            changefreq: 'weekly',
            lastmod: ''
        },
        sitemapXml: '',
        
        addUrl() {
            if (!this.newUrl.loc.trim()) {
                alert('Please enter a URL');
                return;
            }
            
            // Validate URL
            try {
                new URL(this.newUrl.loc);
            } catch (e) {
                alert('Please enter a valid URL');
                return;
            }
            
            this.urls.push({ ...this.newUrl });
            
            // Reset form
            this.newUrl = {
                loc: '',
                priority: '0.8',
                changefreq: 'weekly',
                lastmod: ''
            };
            
            // Clear sitemap when URLs change
            this.sitemapXml = '';
        },
        
        removeUrl(index) {
            this.urls.splice(index, 1);
            this.sitemapXml = '';
        },
        
        clearAll() {
            if (confirm('Are you sure you want to remove all URLs?')) {
                this.urls = [];
                this.sitemapXml = '';
            }
        },
        
        generateSitemap() {
            let xml = '<' + '?xml version="1.0" encoding="UTF-8"?' + '>\n';
            xml += '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n';
            
            this.urls.forEach(url => {
                xml += '  <url>\n';
                xml += `    <loc>${this.escapeXml(url.loc)}</loc>\n`;
                if (url.lastmod) {
                    xml += `    <lastmod>${url.lastmod}</lastmod>\n`;
                }
                xml += `    <changefreq>${url.changefreq}</changefreq>\n`;
                xml += `    <priority>${url.priority}</priority>\n`;
                xml += '  </url>\n';
            });
            
            xml += '</urlset>';
            
            this.sitemapXml = xml;
        },
        
        escapeXml(text) {
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&apos;');
        },
        
        downloadSitemap() {
            const blob = new Blob([this.sitemapXml], { type: 'application/xml' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'sitemap.xml';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            
            this.showToast('Sitemap downloaded!');
        },
        
        async copySitemap() {
            try {
                await navigator.clipboard.writeText(this.sitemapXml);
                this.showToast('XML copied to clipboard!');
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
