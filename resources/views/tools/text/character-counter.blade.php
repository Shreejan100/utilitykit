@extends('layouts.app')

@section('title', 'Character Counter - Count Characters with & without Spaces | UtilityKit')
@section('meta_description', 'Free online character counter to count characters including or excluding spaces, newlines, and special characters.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Character Counter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Character Counter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Count characters in your text including or excluding spaces, newlines, and special characters. Perfect for social media posts and character-limited content.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="characterCounter()">
            <div class="mb-6">
                <label for="text" class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Enter or paste your text
                </label>
                <textarea 
                    id="text" 
                    name="text" 
                    rows="10" 
                    x-model="text"
                    @input="updateStats"
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-shadow duration-150 resize-none" 
                    placeholder="Type or paste your text here..."
                ></textarea>
            </div>
            
            <div class="flex items-center gap-3 mb-6">
                <button 
                    type="button"
                    @click="clearText"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
                <button 
                    type="button"
                    @click="pasteFromClipboard"
                    class="px-5 py-2.5 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Paste
                </button>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4" x-show="text.length > 0" x-cloak>
                <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-primary-700 dark:text-primary-300" x-text="stats.characters"></div>
                    <div class="text-sm font-medium text-primary-600 dark:text-primary-400 mt-1">Total Characters</div>
                </div>
                <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-emerald-700 dark:text-emerald-300" x-text="stats.charactersNoSpaces"></div>
                    <div class="text-sm font-medium text-emerald-600 dark:text-emerald-400 mt-1">Without Spaces</div>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-blue-700 dark:text-blue-300" x-text="stats.letters"></div>
                    <div class="text-sm font-medium text-blue-600 dark:text-blue-400 mt-1">Letters Only</div>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-purple-700 dark:text-purple-300" x-text="stats.numbers"></div>
                    <div class="text-sm font-medium text-purple-600 dark:text-purple-400 mt-1">Numbers</div>
                </div>
            </div>
            
            <div class="mt-6 p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg" x-show="text.length > 0" x-cloak>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-slate-400">Special characters:</span>
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="stats.special"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-slate-400">Spaces:</span>
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="stats.spaces"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-slate-400">Line breaks:</span>
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="stats.lineBreaks"></span>
                    </div>
                </div>
            </div>
            
            <!-- Social Media Character Limits -->
            <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg" x-show="text.length > 0" x-cloak>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Social Media Limits</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 dark:text-slate-300">Twitter/X:</span>
                        <span class="font-medium" :class="stats.characters <= 280 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'">
                            <span x-text="stats.characters"></span> / 280
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 dark:text-slate-300">Facebook Post:</span>
                        <span class="font-medium" :class="stats.characters <= 63206 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'">
                            <span x-text="stats.characters"></span> / 63,206
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 dark:text-slate-300">LinkedIn:</span>
                        <span class="font-medium" :class="stats.characters <= 3000 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'">
                            <span x-text="stats.characters"></span> / 3,000
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 dark:text-slate-300">Instagram Caption:</span>
                        <span class="font-medium" :class="stats.characters <= 2200 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'">
                            <span x-text="stats.characters"></span> / 2,200
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Type or paste your text into the text area</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>View real-time character counts including breakdown by type</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Check if your text fits within social media character limits</span>
            </li>
        </ol>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">FAQ</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this count special characters?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! The tool counts all characters including letters, numbers, spaces, punctuation, and special characters. You can see detailed breakdowns for each type.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are emojis counted as characters?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, emojis are counted. Note that some emojis may count as 2 or more characters depending on how they're encoded.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why use this over other character counters?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Our tool provides detailed breakdowns including letters, numbers, special characters, and shows how your text fits within popular social media character limits.
                </div>
            </div>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Word Counter"
                description="Count words, sentences, and paragraphs with reading time"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Case Converter"
                description="Convert text between uppercase, lowercase, and title case"
                icon="🔠"
                href="{{ url('/text-tools/case-converter') }}"
            />
            <x-tool-card 
                title="Password Generator"
                description="Create strong, secure passwords instantly"
                icon="🔐"
                href="{{ url('/security-tools/password-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function characterCounter() {
    return {
        text: '',
        stats: {
            characters: 0,
            charactersNoSpaces: 0,
            letters: 0,
            numbers: 0,
            special: 0,
            spaces: 0,
            lineBreaks: 0
        },
        
        updateStats() {
            if (!this.text) {
                this.stats = {
                    characters: 0,
                    charactersNoSpaces: 0,
                    letters: 0,
                    numbers: 0,
                    special: 0,
                    spaces: 0,
                    lineBreaks: 0
                };
                return;
            }
            
            this.stats.characters = this.text.length;
            this.stats.charactersNoSpaces = this.text.replace(/\s/g, '').length;
            this.stats.letters = (this.text.match(/[a-zA-Z]/g) || []).length;
            this.stats.numbers = (this.text.match(/[0-9]/g) || []).length;
            this.stats.spaces = (this.text.match(/ /g) || []).length;
            this.stats.lineBreaks = (this.text.match(/\n/g) || []).length;
            this.stats.special = this.stats.characters - this.stats.letters - this.stats.numbers - this.stats.spaces - this.stats.lineBreaks;
        },
        
        clearText() {
            this.text = '';
            this.updateStats();
        },
        
        async pasteFromClipboard() {
            try {
                const clipboardText = await navigator.clipboard.readText();
                this.text = clipboardText;
                this.updateStats();
            } catch (err) {
                alert('Failed to read from clipboard. Please paste manually using Ctrl+V or Cmd+V.');
            }
        }
    }
}
</script>
@endpush
