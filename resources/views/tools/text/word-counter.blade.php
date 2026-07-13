@extends('layouts.app')

@section('title', 'Word Counter - Free Online Tool | UtilityKit')
@section('meta_description', 'Count words, characters, sentences, and paragraphs instantly. Free online word counter tool with real-time statistics and reading time estimation.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Word Counter']
    ]" />
    
    <!-- Tool Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Word Counter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Count words, characters, sentences, and paragraphs in your text instantly. Perfect for writers, students, and content creators.
        </p>
    </div>
    
    <!-- Tool Interface Card -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <form action="{{ url('/text-tools/word-counter/process') }}" method="POST" 
              x-data="wordCounter()" 
              @submit.prevent="processText">
            @csrf
            
            <!-- Input Section -->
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
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    type="button"
                    @click="clearText"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 dark:focus:ring-offset-dark-bg">
                    Clear
                </button>
                <button 
                    type="button"
                    @click="pasteFromClipboard"
                    class="px-5 py-2.5 bg-white dark:bg-slate-700 border border-gray-200 dark:border-dark-border hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                    Paste from Clipboard
                </button>
            </div>
            
            <!-- Real-time Statistics Display -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4" x-show="text.length > 0" x-cloak>
                <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-primary-700 dark:text-primary-300" x-text="stats.words"></div>
                    <div class="text-sm font-medium text-primary-600 dark:text-primary-400 mt-1">Words</div>
                </div>
                <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-emerald-700 dark:text-emerald-300" x-text="stats.characters"></div>
                    <div class="text-sm font-medium text-emerald-600 dark:text-emerald-400 mt-1">Characters</div>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-blue-700 dark:text-blue-300" x-text="stats.sentences"></div>
                    <div class="text-sm font-medium text-blue-600 dark:text-blue-400 mt-1">Sentences</div>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                    <div class="text-3xl font-bold text-purple-700 dark:text-purple-300" x-text="stats.paragraphs"></div>
                    <div class="text-sm font-medium text-purple-600 dark:text-purple-400 mt-1">Paragraphs</div>
                </div>
            </div>
            
            <!-- Additional Stats -->
            <div class="mt-6 p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg" x-show="text.length > 0" x-cloak>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-slate-400">Characters (no spaces):</span>
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="stats.charactersNoSpaces"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-slate-400">Reading time:</span>
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="stats.readingTime"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-slate-400">Speaking time:</span>
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="stats.speakingTime"></span>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Word Counter</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Type or paste your text into the text area above</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>View real-time statistics as you type or edit</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Use the "Clear" button to reset the text area</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How accurate is the word count?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The word counter uses standard word counting algorithms similar to Microsoft Word and Google Docs. Words are counted by splitting text on whitespace and punctuation.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my text saved or stored?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, all processing happens in your browser. Your text is never sent to our servers or stored anywhere. Your privacy is guaranteed.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How is reading time calculated?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Reading time is based on an average reading speed of 200 words per minute. Speaking time uses an average of 130 words per minute.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Character Counter"
                description="Count individual characters including spaces and special characters"
                icon="🔤"
                href="{{ url('/text-tools/character-counter') }}"
            />
            <x-tool-card 
                title="Case Converter"
                description="Convert text between uppercase, lowercase, and title case"
                icon="🔠"
                href="{{ url('/text-tools/case-converter') }}"
            />
            <x-tool-card 
                title="Lorem Ipsum Generator"
                description="Generate placeholder text for your designs and mockups"
                icon="📝"
                href="{{ url('/miscellaneous/lorem-ipsum-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function wordCounter() {
    return {
        text: '',
        stats: {
            words: 0,
            characters: 0,
            charactersNoSpaces: 0,
            sentences: 0,
            paragraphs: 0,
            readingTime: '0 min',
            speakingTime: '0 min'
        },
        
        updateStats() {
            if (!this.text || this.text.trim() === '') {
                this.stats = {
                    words: 0,
                    characters: 0,
                    charactersNoSpaces: 0,
                    sentences: 0,
                    paragraphs: 0,
                    readingTime: '0 min',
                    speakingTime: '0 min'
                };
                return;
            }
            
            // Count characters
            this.stats.characters = this.text.length;
            this.stats.charactersNoSpaces = this.text.replace(/\s/g, '').length;
            
            // Count words
            const words = this.text.trim().split(/\s+/).filter(word => word.length > 0);
            this.stats.words = words.length;
            
            // Count sentences
            const sentences = this.text.split(/[.!?]+/).filter(sentence => sentence.trim().length > 0);
            this.stats.sentences = sentences.length;
            
            // Count paragraphs
            const paragraphs = this.text.split(/\n\n+/).filter(para => para.trim().length > 0);
            this.stats.paragraphs = paragraphs.length;
            
            // Calculate reading time (200 words per minute)
            const readingMinutes = Math.ceil(this.stats.words / 200);
            this.stats.readingTime = readingMinutes === 1 ? '1 min' : `${readingMinutes} min`;
            
            // Calculate speaking time (130 words per minute)
            const speakingMinutes = Math.ceil(this.stats.words / 130);
            this.stats.speakingTime = speakingMinutes === 1 ? '1 min' : `${speakingMinutes} min`;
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
        },
        
        processText() {
            // Client-side processing only, no server request needed
            this.updateStats();
        }
    }
}
</script>
@endpush
