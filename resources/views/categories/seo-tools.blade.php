@extends('layouts.app')

@section('title', 'SEO Tools - Meta Tags, Sitemap, Keywords & More | UtilityKit')
@section('meta_description', 'Free SEO tools for meta tag generation, sitemap creation, keyword density checking, and URL encoding.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">🚀</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">SEO Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Optimize your website for search engines with meta tags, sitemaps, keyword analysis, and more.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'SEO Tools']
    ]" />
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="Meta Tag Generator"
            description="Generate HTML meta tags including Open Graph and Twitter Card tags."
            icon="🏷️"
            href="{{ url('/seo-tools/meta-tag-generator') }}"
            badge="Popular"
        />
        
        <x-tool-card 
            title="Robots.txt Generator"
            description="Create robots.txt files to control search engine crawler access."
            icon="🤖"
            href="{{ url('/seo-tools/robots-txt-generator') }}"
        />
        
        <x-tool-card 
            title="URL Encoder/Decoder"
            description="Encode and decode URLs for safe transmission and SEO purposes."
            icon="🔗"
            href="{{ url('/seo-tools/url-encoder-decoder') }}"
        />
        
        <x-tool-card 
            title="Keyword Density Checker"
            description="Analyze keyword density and frequency in your content for SEO optimization."
            icon="📊"
            href="{{ url('/seo-tools/keyword-density-checker') }}"
        />
        
        <x-tool-card 
            title="Sitemap Generator"
            description="Generate XML sitemaps for better search engine indexing."
            icon="🗺️"
            href="{{ url('/seo-tools/sitemap-generator') }}"
        />
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Boost Your SEO</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <div class="text-3xl mb-3">📈</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Better Rankings</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Optimize your website's meta tags and structure for improved search engine rankings.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🎯</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Content Optimization</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Analyze keyword density and optimize your content for target search terms.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🌐</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Site Structure</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Create sitemaps and robots.txt files to help search engines crawl your site effectively.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
