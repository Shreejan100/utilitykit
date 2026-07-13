@extends('layouts.app')

@section('title', 'Text Case Converter - UPPERCASE, lowercase, Title Case | UtilityKit')
@section('meta_description', 'Free online text case converter. Convert between UPPERCASE, lowercase, Title Case, Sentence case, and aLtErNaTiNg case instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Case Converter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Text Case Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert text between different cases: UPPERCASE, lowercase, Title Case, Sentence case, and aLtErNaTiNg case.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="caseConverter()">
            <div class="mb-6">
                <label for="text" class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Enter your text
                </label>
                <textarea 
                    id="text" 
                    name="text" 
                    rows="8" 
                    x-model="inputText"
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-shadow duration-150 resize-none" 
                    placeholder="Type or paste your text here..."
                ></textarea>
            </div>
            
            <!-- Conversion Buttons -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
                <button 
                    @click="convertCase('uppercase')"
                    class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors duration-150 text-sm">
                    UPPERCASE
                </button>
                <button 
                    @click="convertCase('lowercase')"
                    class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors duration-150 text-sm">
                    lowercase
                </button>
                <button 
                    @click="convertCase('titlecase')"
                    class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors duration-150 text-sm">
                    Title Case
                </button>
                <button 
                    @click="convertCase('sentencecase')"
                    class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors duration-150 text-sm">
                    Sentence case
                </button>
                <button 
                    @click="convertCase('alternating')"
                    class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors duration-150 text-sm">
                    aLtErNaTiNg
                </button>
            </div>
            
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="clearText"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
                <button 
                    @click="copyToClipboard"
                    x-show="outputText"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    Copy Result
                </button>
            </div>
            
            <!-- Result Display -->
            <div x-show="outputText" x-cloak class="mt-6 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Result</h3>
                    <span class="text-sm text-gray-600 dark:text-slate-400" x-text="caseType"></span>
                </div>
                <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <p class="text-gray-900 dark:text-white whitespace-pre-wrap break-words" x-text="outputText"></p>
                </div>
            </div>
            
            <!-- Toast Notification -->
            <div x-show="showToast" 
                 x-transition
                 @click="showToast = false"
                 class="fixed bottom-4 right-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 px-6 py-3 rounded-lg shadow-lg cursor-pointer z-50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400 dark:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-medium">Copied to clipboard!</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Case Types Explained</h2>
        <div class="space-y-4 text-gray-700 dark:text-slate-300">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1">UPPERCASE</h3>
                <p class="text-sm">Converts all letters to capital letters. Example: "HELLO WORLD"</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1">lowercase</h3>
                <p class="text-sm">Converts all letters to small letters. Example: "hello world"</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Title Case</h3>
                <p class="text-sm">Capitalizes the first letter of each word. Example: "Hello World"</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Sentence case</h3>
                <p class="text-sm">Capitalizes only the first letter of each sentence. Example: "Hello world. This is great."</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1">aLtErNaTiNg CaSe</h3>
                <p class="text-sm">Alternates between lowercase and uppercase letters. Example: "hElLo WoRlD"</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Type or paste your text into the input field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click one of the conversion buttons to transform your text</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Copy the result to your clipboard with one click</span>
            </li>
        </ol>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">FAQ</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">When should I use Title Case?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Title Case is perfect for headlines, titles, article names, and any text where you want each word to start with a capital letter.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this work with multiple paragraphs?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! You can paste text with multiple paragraphs and line breaks. The tool will preserve your formatting while converting the case.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between Sentence case and Title Case?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Sentence case capitalizes only the first letter of each sentence, while Title Case capitalizes the first letter of every word. Use Sentence case for normal paragraphs and Title Case for headings.
                </div>
            </div>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Word Counter"
                description="Count words, characters, and sentences"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Character Counter"
                description="Count all characters including spaces"
                icon="🔤"
                href="{{ url('/text-tools/character-counter') }}"
            />
            <x-tool-card 
                title="Lorem Ipsum Generator"
                description="Generate placeholder text quickly"
                icon="📝"
                href="{{ url('/miscellaneous/lorem-ipsum-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function caseConverter() {
    return {
        inputText: '',
        outputText: '',
        caseType: '',
        showToast: false,
        
        convertCase(type) {
            if (!this.inputText) {
                alert('Please enter some text first');
                return;
            }
            
            switch(type) {
                case 'uppercase':
                    this.outputText = this.inputText.toUpperCase();
                    this.caseType = 'UPPERCASE';
                    break;
                case 'lowercase':
                    this.outputText = this.inputText.toLowerCase();
                    this.caseType = 'lowercase';
                    break;
                case 'titlecase':
                    this.outputText = this.inputText.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
                    this.caseType = 'Title Case';
                    break;
                case 'sentencecase':
                    this.outputText = this.inputText.toLowerCase().replace(/(^\s*\w|[.!?]\s*\w)/g, l => l.toUpperCase());
                    this.caseType = 'Sentence case';
                    break;
                case 'alternating':
                    this.outputText = this.inputText.split('').map((char, i) => 
                        i % 2 === 0 ? char.toLowerCase() : char.toUpperCase()
                    ).join('');
                    this.caseType = 'aLtErNaTiNg CaSe';
                    break;
            }
        },
        
        clearText() {
            this.inputText = '';
            this.outputText = '';
            this.caseType = '';
        },
        
        async copyToClipboard() {
            try {
                await navigator.clipboard.writeText(this.outputText);
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy to clipboard');
            }
        }
    }
}
</script>
@endpush
