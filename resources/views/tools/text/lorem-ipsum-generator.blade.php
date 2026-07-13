@extends('layouts.app')

@section('title', 'Lorem Ipsum Generator - Placeholder Text Generator | UtilityKit')
@section('meta_description', 'Free Lorem Ipsum generator. Create placeholder text for designs, mockups, and development. Generate paragraphs, words, or bytes.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Lorem Ipsum Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Lorem Ipsum Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate Lorem Ipsum placeholder text for your designs, mockups, and development projects. Choose paragraphs, words, or bytes.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="loremGenerator()">
            <!-- Generation Type -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Generate By
                </label>
                <div class="grid grid-cols-3 gap-3">
                    <button 
                        @click="type = 'paragraphs'"
                        :class="type === 'paragraphs' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-200 dark:border-dark-border'"
                        class="px-4 py-2.5 border rounded-lg font-medium transition-colors">
                        Paragraphs
                    </button>
                    <button 
                        @click="type = 'words'"
                        :class="type === 'words' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-200 dark:border-dark-border'"
                        class="px-4 py-2.5 border rounded-lg font-medium transition-colors">
                        Words
                    </button>
                    <button 
                        @click="type = 'bytes'"
                        :class="type === 'bytes' ? 'bg-primary-500 text-white border-primary-500' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-200 dark:border-dark-border'"
                        class="px-4 py-2.5 border rounded-lg font-medium transition-colors">
                        Bytes
                    </button>
                </div>
            </div>
            
            <!-- Amount Input -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    <span x-show="type === 'paragraphs'">Number of Paragraphs</span>
                    <span x-show="type === 'words'" x-cloak>Number of Words</span>
                    <span x-show="type === 'bytes'" x-cloak>Number of Bytes</span>
                </label>
                <input 
                    type="number" 
                    x-model.number="amount"
                    min="1"
                    :max="type === 'paragraphs' ? 20 : (type === 'words' ? 1000 : 10000)"
                    class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            
            <!-- Start with "Lorem ipsum" Option -->
            <div class="mb-6">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="startWithLorem"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Start with "Lorem ipsum dolor sit amet..."
                    </span>
                </label>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="generate"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    Generate
                </button>
                <button 
                    @click="copyText"
                    x-show="text"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    Copy Text
                </button>
            </div>
            
            <!-- Generated Text Display -->
            <div x-show="text" x-cloak class="mt-6">
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-sm text-gray-600 dark:text-slate-400">
                            <span x-text="wordCount"></span> words, <span x-text="charCount"></span> characters
                        </div>
                        <button 
                            @click="copyText"
                            class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 font-medium">
                            Copy
                        </button>
                    </div>
                    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-dark-border rounded-lg p-4 max-h-96 overflow-y-auto">
                        <p class="text-gray-900 dark:text-white whitespace-pre-wrap leading-relaxed" x-text="text"></p>
                    </div>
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
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">What is Lorem Ipsum?</h2>
        <p class="text-gray-700 dark:text-slate-300 mb-3">
            Lorem Ipsum is placeholder text commonly used in the graphic, print, and publishing industries for previewing layouts and visual mockups.
        </p>
        <p class="text-gray-700 dark:text-slate-300">
            It has been the industry's standard dummy text since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Choose generation type: paragraphs, words, or bytes</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter the amount of text you need</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Optionally start with the classic "Lorem ipsum dolor sit amet..."</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Generate" and copy the text to your project</span>
            </li>
        </ol>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Word Counter"
                description="Count words and characters in text"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Random Name Picker"
                description="Pick random names from a list"
                icon="🎲"
                href="{{ url('/miscellaneous/random-name-picker') }}"
            />
            <x-tool-card 
                title="Random Number Generator"
                description="Generate random numbers"
                icon="🔢"
                href="{{ url('/miscellaneous/random-number-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function loremGenerator() {
    return {
        type: 'paragraphs',
        amount: 3,
        startWithLorem: true,
        text: '',
        wordCount: 0,
        charCount: 0,
        showToast: false,
        
        loremWords: [
            'lorem', 'ipsum', 'dolor', 'sit', 'amet', 'consectetur', 'adipiscing', 'elit',
            'sed', 'do', 'eiusmod', 'tempor', 'incididunt', 'ut', 'labore', 'et', 'dolore',
            'magna', 'aliqua', 'enim', 'ad', 'minim', 'veniam', 'quis', 'nostrud',
            'exercitation', 'ullamco', 'laboris', 'nisi', 'aliquip', 'ex', 'ea', 'commodo',
            'consequat', 'duis', 'aute', 'irure', 'in', 'reprehenderit', 'voluptate',
            'velit', 'esse', 'cillum', 'fugiat', 'nulla', 'pariatur', 'excepteur', 'sint',
            'occaecat', 'cupidatat', 'non', 'proident', 'sunt', 'culpa', 'qui', 'officia',
            'deserunt', 'mollit', 'anim', 'id', 'est', 'laborum'
        ],
        
        init() {
            this.generate();
        },
        
        generate() {
            if (this.type === 'paragraphs') {
                this.generateParagraphs();
            } else if (this.type === 'words') {
                this.generateWords();
            } else if (this.type === 'bytes') {
                this.generateBytes();
            }
            
            this.updateStats();
        },
        
        generateParagraphs() {
            const paragraphs = [];
            
            for (let i = 0; i < this.amount; i++) {
                const sentenceCount = Math.floor(Math.random() * 4) + 4; // 4-7 sentences per paragraph
                const sentences = [];
                
                for (let j = 0; j < sentenceCount; j++) {
                    if (i === 0 && j === 0 && this.startWithLorem) {
                        sentences.push('Lorem ipsum dolor sit amet, consectetur adipiscing elit.');
                    } else {
                        sentences.push(this.generateSentence());
                    }
                }
                
                paragraphs.push(sentences.join(' '));
            }
            
            this.text = paragraphs.join('\n\n');
        },
        
        generateWords() {
            const words = [];
            
            if (this.startWithLorem) {
                words.push('Lorem', 'ipsum', 'dolor', 'sit', 'amet');
                for (let i = 5; i < this.amount; i++) {
                    words.push(this.randomWord());
                }
            } else {
                for (let i = 0; i < this.amount; i++) {
                    words.push(this.randomWord());
                }
            }
            
            this.text = words.join(' ') + '.';
        },
        
        generateBytes() {
            let text = '';
            const starter = 'Lorem ipsum dolor sit amet, ';
            
            if (this.startWithLorem) {
                text = starter;
            }
            
            while (text.length < this.amount) {
                text += this.randomWord() + ' ';
            }
            
            this.text = text.substring(0, this.amount);
        },
        
        generateSentence() {
            const wordCount = Math.floor(Math.random() * 8) + 5; // 5-12 words per sentence
            const words = [];
            
            for (let i = 0; i < wordCount; i++) {
                words.push(this.randomWord());
            }
            
            // Capitalize first word
            words[0] = words[0].charAt(0).toUpperCase() + words[0].slice(1);
            
            return words.join(' ') + '.';
        },
        
        randomWord() {
            return this.loremWords[Math.floor(Math.random() * this.loremWords.length)];
        },
        
        updateStats() {
            this.charCount = this.text.length;
            this.wordCount = this.text.trim().split(/\s+/).length;
        },
        
        async copyText() {
            if (!this.text) return;
            
            try {
                await navigator.clipboard.writeText(this.text);
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy text');
            }
        }
    }
}
</script>
@endpush
