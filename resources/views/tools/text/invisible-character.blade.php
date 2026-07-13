@extends('layouts.app')

@section('title', 'Invisible Character Generator - Blank Space Copy | UtilityKit')
@section('meta_description', 'Generate invisible characters for blank text, empty names in games (PUBG, Free Fire), WhatsApp blank status, and invisible spaces.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Invisible Character']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">👻 Invisible Character Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate invisible blank characters for gaming names (PUBG, Free Fire, BGMI), WhatsApp blank status, Discord empty names, and social media.
        </p>
    </div>
    
    <!-- Quick Copy Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Quick Copy Invisible Characters</h2>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg">
                <div>
                    <div class="font-medium text-gray-900 dark:text-white mb-1">Single Invisible Character</div>
                    <div class="text-sm text-gray-500 dark:text-slate-400">Unicode Zero Width Space (U+200B)</div>
                    <div class="mt-2 px-3 py-2 bg-white dark:bg-slate-900 border border-gray-300 dark:border-dark-border rounded font-mono text-sm">
                        <span id="single-char">​</span>
                    </div>
                </div>
                <button onclick="copySingle()" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                    Copy
                </button>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg">
                <div>
                    <div class="font-medium text-gray-900 dark:text-white mb-1">Multiple Invisible Characters</div>
                    <div class="text-sm text-gray-500 dark:text-slate-400">10 invisible spaces</div>
                    <div class="mt-2 px-3 py-2 bg-white dark:bg-slate-900 border border-gray-300 dark:border-dark-border rounded font-mono text-sm">
                        <span id="multi-char">​​​​​​​​​​</span>
                    </div>
                </div>
                <button onclick="copyMulti()" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                    Copy
                </button>
            </div>
        </div>
    </div>
    
    <!-- Custom Generator -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Generate Custom Amount</h2>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                Number of Invisible Characters: <span id="count-display" class="font-bold text-primary-600">1</span>
            </label>
            <input 
                type="range" 
                id="char-count" 
                min="1" 
                max="100" 
                value="1"
                class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
            >
            <div class="flex justify-between text-xs text-gray-500 mt-1">
                <span>1</span>
                <span>100</span>
            </div>
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                Generated Invisible Characters
            </label>
            <div class="px-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg font-mono text-sm min-h-[60px]">
                <span id="generated-chars">​</span>
            </div>
        </div>
        
        <button onclick="copyGenerated()" class="w-full px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
            Copy Generated Characters
        </button>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click "Copy" on any of the invisible character options above</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Paste it in your game name, WhatsApp status, Discord name, or any text field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>For custom amounts, adjust the slider and copy the generated characters</span>
            </li>
        </ol>
    </div>
    
    <!-- Use Cases -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Popular Use Cases</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                <div class="text-lg font-semibold text-blue-900 dark:text-blue-300 mb-2">🎮 Gaming Names</div>
                <p class="text-sm text-blue-700 dark:text-blue-400">Create invisible/blank names in PUBG, Free Fire, BGMI, Call of Duty Mobile, and other games</p>
            </div>
            <div class="p-4 bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 border border-green-200 dark:border-green-800 rounded-lg">
                <div class="text-lg font-semibold text-green-900 dark:text-green-300 mb-2">💬 WhatsApp</div>
                <p class="text-sm text-green-700 dark:text-green-400">Set blank/empty status, send invisible messages, or create space in bio</p>
            </div>
            <div class="p-4 bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 border border-purple-200 dark:border-purple-800 rounded-lg">
                <div class="text-lg font-semibold text-purple-900 dark:text-purple-300 mb-2">🎭 Discord</div>
                <p class="text-sm text-purple-700 dark:text-purple-400">Empty Discord username, blank server name, or invisible channel names</p>
            </div>
            <div class="p-4 bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-800/20 border border-orange-200 dark:border-orange-800 rounded-lg">
                <div class="text-lg font-semibold text-orange-900 dark:text-orange-300 mb-2">📱 Social Media</div>
                <p class="text-sm text-orange-700 dark:text-orange-400">Instagram bio spacing, Twitter blank tweets, TikTok invisible text</p>
            </div>
        </div>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is an invisible character?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    An invisible character is a Unicode character that has zero width and appears as blank space. It's commonly used to create empty names in games, blank WhatsApp status, and invisible text on social media.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this work in PUBG and Free Fire?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! These invisible characters work in PUBG Mobile, Free Fire, BGMI, Call of Duty Mobile, and most other mobile games that accept Unicode text.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why do I need multiple invisible characters?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Some platforms don't accept a single invisible character. Using multiple characters (5-10) increases the success rate and ensures the blank name/text is accepted.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is this safe to use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, completely safe! These are standard Unicode characters supported by all platforms. No ban risk or account issues. It's just text formatting.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Stylish Font Generator"
                description="Create fancy text with cool Unicode fonts"
                icon="✨"
                href="{{ url('/text-tools/stylish-font-generator') }}"
            />
            <x-tool-card 
                title="Word Counter"
                description="Count words, characters, and sentences"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Case Converter"
                description="Convert text case styles"
                icon="🔠"
                href="{{ url('/text-tools/case-converter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const invisibleChar = '\u200B'; // Zero Width Space

document.getElementById('char-count').addEventListener('input', function() {
    const count = parseInt(this.value);
    document.getElementById('count-display').textContent = count;
    document.getElementById('generated-chars').textContent = invisibleChar.repeat(count);
});

function copySingle() {
    copyToClipboard(invisibleChar, event.target);
}

function copyMulti() {
    copyToClipboard(invisibleChar.repeat(10), event.target);
}

function copyGenerated() {
    const count = parseInt(document.getElementById('char-count').value);
    copyToClipboard(invisibleChar.repeat(count), event.target);
}

function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const originalText = btn.textContent;
        btn.textContent = '✓ Copied!';
        btn.classList.add('bg-green-500');
        btn.classList.remove('bg-primary-500', 'hover:bg-primary-600');
        setTimeout(() => {
            btn.textContent = originalText;
            btn.classList.remove('bg-green-500');
            btn.classList.add('bg-primary-500', 'hover:bg-primary-600');
        }, 2000);
    }).catch(() => {
        alert('Failed to copy. Please try again.');
    });
}
</script>
@endpush
