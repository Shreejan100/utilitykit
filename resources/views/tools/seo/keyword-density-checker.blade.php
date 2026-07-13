@extends('layouts.app')

@section('title', 'Keyword Density Checker - Analyze SEO Keywords | UtilityKit')
@section('meta_description', 'Free keyword density checker. Analyze keyword frequency and density in your content for better SEO optimization.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'SEO Tools', 'url' => url('/seo-tools')],
        ['label' => 'Keyword Density Checker']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Keyword Density Checker</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Analyze keyword frequency and density in your content. Perfect for SEO optimization and content analysis.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="keywordDensity()">
            <!-- Input Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Enter Your Content
                </label>
                <textarea 
                    x-model="content"
                    @input="analyze"
                    rows="10"
                    placeholder="Paste your article, blog post, or web page content here to analyze keyword density..."
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Total Words</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="stats.totalWords"></div>
                </div>
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Unique Words</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="stats.uniqueWords"></div>
                </div>
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Characters</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="stats.characters"></div>
                </div>
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Reading Time</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="stats.readingTime + ' min'"></div>
                </div>
            </div>
            
            <!-- Keyword Table -->
            <div x-show="keywords.length > 0" x-cloak>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Top Keywords</h3>
                    <select 
                        x-model.number="minLength"
                        @change="analyze"
                        class="px-3 py-1.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="1">All words</option>
                        <option value="3">3+ characters</option>
                        <option value="4">4+ characters</option>
                        <option value="5">5+ characters</option>
                    </select>
                </div>
                
                <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-slate-800">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-900 dark:text-white">#</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-900 dark:text-white">Keyword</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Count</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Density</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-900 dark:text-white">Visual</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-dark-border">
                                <template x-for="(keyword, index) in keywords.slice(0, 30)" :key="index">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50">
                                        <td class="px-4 py-3 text-gray-600 dark:text-slate-400" x-text="index + 1"></td>
                                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white" x-text="keyword.word"></td>
                                        <td class="px-4 py-3 text-right text-gray-900 dark:text-white" x-text="keyword.count"></td>
                                        <td class="px-4 py-3 text-right font-semibold text-primary-600 dark:text-primary-400" x-text="keyword.density + '%'"></td>
                                        <td class="px-4 py-3">
                                            <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-2">
                                                <div class="bg-primary-500 h-2 rounded-full" :style="`width: ${keyword.density}%`"></div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4 text-sm text-gray-600 dark:text-slate-400 text-center">
                    Showing top <span x-text="Math.min(30, keywords.length)"></span> of <span x-text="keywords.length"></span> keywords
                </div>
            </div>
            
            <!-- Empty State -->
            <div x-show="!content.trim()" class="text-center py-12">
                <svg class="w-16 h-16 text-gray-400 dark:text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-gray-600 dark:text-slate-400">Paste your content to analyze keyword density</p>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Keyword Density Checker</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Paste your article, blog post, or web page content into the text area</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>View instant statistics including total words, unique words, and reading time</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Browse the keyword table to see frequency and density percentages</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Filter keywords by minimum character length to focus on meaningful words</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is keyword density?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Keyword density is the percentage of times a keyword appears in your content compared to the total word count. It helps ensure your content is optimized without keyword stuffing.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the ideal keyword density for SEO?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Most SEO experts recommend 1-2% keyword density. Higher densities may be considered keyword stuffing by search engines. Focus on natural, readable content first.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Should I optimize for single keywords only?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! Modern SEO also considers semantic keywords, long-tail keywords, and related terms. This tool helps you identify your main keywords, but natural variation is important.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this tool filter stop words?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Common stop words (the, is, at, which, on, etc.) are automatically filtered out so you can focus on meaningful keywords in your content.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Word Counter"
                description="Count words and characters"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Meta Tag Generator"
                description="Generate SEO meta tags"
                icon="🏷️"
                href="{{ url('/seo-tools/meta-tag-generator') }}"
            />
            <x-tool-card 
                title="Character Counter"
                description="Count characters in text"
                icon="🔤"
                href="{{ url('/text-tools/character-counter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function keywordDensity() {
    // Common stop words to filter out
    const stopWords = new Set([
        'a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 
        'as', 'at', 'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 
        'by', 'can', 'did', 'do', 'does', 'doing', 'down', 'during', 'each', 'few', 'for', 'from', 
        'further', 'had', 'has', 'have', 'having', 'he', 'her', 'here', 'hers', 'herself', 'him', 
        'himself', 'his', 'how', 'i', 'if', 'in', 'into', 'is', 'it', 'its', 'itself', 'just', 'me', 
        'might', 'more', 'most', 'must', 'my', 'myself', 'no', 'nor', 'not', 'now', 'of', 'off', 
        'on', 'once', 'only', 'or', 'other', 'our', 'ours', 'ourselves', 'out', 'over', 'own', 's', 
        'same', 'she', 'should', 'so', 'some', 'such', 't', 'than', 'that', 'the', 'their', 'theirs', 
        'them', 'themselves', 'then', 'there', 'these', 'they', 'this', 'those', 'through', 'to', 
        'too', 'under', 'until', 'up', 'very', 'was', 'we', 'were', 'what', 'when', 'where', 'which', 
        'while', 'who', 'whom', 'why', 'will', 'with', 'would', 'you', 'your', 'yours', 'yourself', 
        'yourselves'
    ]);
    
    return {
        content: '',
        keywords: [],
        minLength: 3,
        stats: {
            totalWords: 0,
            uniqueWords: 0,
            characters: 0,
            readingTime: 0
        },
        
        analyze() {
            if (!this.content.trim()) {
                this.keywords = [];
                this.stats = { totalWords: 0, uniqueWords: 0, characters: 0, readingTime: 0 };
                return;
            }
            
            // Calculate basic stats
            const words = this.content.toLowerCase().match(/\b[a-z]+\b/gi) || [];
            this.stats.totalWords = words.length;
            this.stats.characters = this.content.length;
            this.stats.readingTime = Math.ceil(words.length / 200); // 200 words per minute
            
            // Count word frequency
            const wordCount = {};
            words.forEach(word => {
                if (word.length >= this.minLength && !stopWords.has(word)) {
                    wordCount[word] = (wordCount[word] || 0) + 1;
                }
            });
            
            this.stats.uniqueWords = Object.keys(wordCount).length;
            
            // Convert to array and calculate density
            this.keywords = Object.entries(wordCount)
                .map(([word, count]) => ({
                    word: word,
                    count: count,
                    density: ((count / this.stats.totalWords) * 100).toFixed(2)
                }))
                .sort((a, b) => b.count - a.count);
        }
    }
}
</script>
@endpush
