@extends('layouts.app')

@section('title', 'Bubble Text Generator - Circled Letters | UtilityKit')
@section('meta_description', 'Generate bubble text with circled letters (Ⓐ Ⓑ Ⓒ) for unique social media posts, bios, and messages.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Bubble Text Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">🔮 Bubble Text Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create bubble text with circled letters (Ⓐ Ⓑ Ⓒ) and circled numbers (① ② ③) for Instagram, Twitter, and social media.
        </p>
    </div>
    
    <!-- Generator Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Enter Your Text</label>
            <textarea 
                id="textInput"
                rows="4"
                placeholder="Type your text here..."
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 resize-none"
            ></textarea>
        </div>
        
        <!-- Style Options -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <button onclick="convertStyle('circled')" class="px-4 py-3 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border-2 border-blue-300 dark:border-blue-700 hover:border-blue-500 dark:hover:border-blue-500 rounded-lg transition-colors">
                <div class="font-medium text-blue-900 dark:text-blue-300 mb-1">Ⓒⓘⓡⓒⓛⓔⓓ</div>
                <div class="text-xs text-blue-600 dark:text-blue-400">White Circles</div>
            </button>
            <button onclick="convertStyle('circled-neg')" class="px-4 py-3 bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 border-2 border-purple-300 dark:border-purple-700 hover:border-purple-500 dark:hover:border-purple-500 rounded-lg transition-colors">
                <div class="font-medium text-purple-900 dark:text-purple-300 mb-1">🅒🅘🅡🅒🅛🅔🅓</div>
                <div class="text-xs text-purple-600 dark:text-purple-400">Black Circles</div>
            </button>
            <button onclick="convertStyle('squared')" class="px-4 py-3 bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 border-2 border-green-300 dark:border-green-700 hover:border-green-500 dark:hover:border-green-500 rounded-lg transition-colors">
                <div class="font-medium text-green-900 dark:text-green-300 mb-1">🅂🅀🅄🅰🅁🅴🅳</div>
                <div class="text-xs text-green-600 dark:text-green-400">White Squares</div>
            </button>
        </div>
        
        <!-- Output Section -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Result</label>
            <div id="output" class="w-full min-h-[100px] px-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-2xl break-words">
            </div>
        </div>
        
        <div class="flex gap-3">
            <button onclick="copyResult()" class="flex-1 px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                Copy Text
            </button>
            <button onclick="clearAll()" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors">
                Clear
            </button>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Type or paste your text in the input box</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click one of the style buttons (Circled, Black Circles, or Squared)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Copy Text" and paste it on Instagram, Twitter, Discord, or anywhere!</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is bubble text?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Bubble text uses Unicode circled letter characters (Ⓐ Ⓑ Ⓒ) that have circles around each letter, giving a unique bubble-like appearance perfect for social media.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does it work on Instagram and Twitter?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Bubble text works on Instagram, Twitter, Facebook, Discord, WhatsApp, TikTok, and all platforms that support Unicode characters.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I use numbers in bubble text?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Numbers 0-9 are converted to circled numbers (⓪ ① ② ③ ④ ⑤ ⑥ ⑦ ⑧ ⑨) in the white circle style.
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
                description="Create fancy text with 30+ cool Unicode fonts"
                icon="✨"
                href="{{ url('/text-tools/stylish-font-generator') }}"
            />
            <x-tool-card 
                title="Zalgo Text Generator"
                description="Create creepy glitch and cursed text effects"
                icon="😈"
                href="{{ url('/text-tools/zalgo-text-generator') }}"
            />
            <x-tool-card 
                title="Invisible Character"
                description="Generate invisible blank characters"
                icon="👻"
                href="{{ url('/text-tools/invisible-character') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentOutput = '';

document.getElementById('textInput').addEventListener('input', function() {
    // Clear output when text changes
    document.getElementById('output').textContent = '';
    currentOutput = '';
});

function convertStyle(style) {
    const text = document.getElementById('textInput').value;
    if (!text) {
        alert('Please enter some text first!');
        return;
    }
    
    let result = '';
    
    if (style === 'circled') {
        result = convertCircled(text);
    } else if (style === 'circled-neg') {
        result = convertCircledNeg(text);
    } else if (style === 'squared') {
        result = convertSquared(text);
    }
    
    currentOutput = result;
    document.getElementById('output').textContent = result;
}

function convertCircled(text) {
    const map = {
        a:'ⓐ',b:'ⓑ',c:'ⓒ',d:'ⓓ',e:'ⓔ',f:'ⓕ',g:'ⓖ',h:'ⓗ',i:'ⓘ',j:'ⓙ',k:'ⓚ',l:'ⓛ',m:'ⓜ',n:'ⓝ',o:'ⓞ',p:'ⓟ',q:'ⓠ',r:'ⓡ',s:'ⓢ',t:'ⓣ',u:'ⓤ',v:'ⓥ',w:'ⓦ',x:'ⓧ',y:'ⓨ',z:'ⓩ',
        A:'Ⓐ',B:'Ⓑ',C:'Ⓒ',D:'Ⓓ',E:'Ⓔ',F:'Ⓕ',G:'Ⓖ',H:'Ⓗ',I:'Ⓘ',J:'Ⓙ',K:'Ⓚ',L:'Ⓛ',M:'Ⓜ',N:'Ⓝ',O:'Ⓞ',P:'Ⓟ',Q:'Ⓠ',R:'Ⓡ',S:'Ⓢ',T:'Ⓣ',U:'Ⓤ',V:'Ⓥ',W:'Ⓦ',X:'Ⓧ',Y:'Ⓨ',Z:'Ⓩ',
        '0':'⓪','1':'①','2':'②','3':'③','4':'④','5':'⑤','6':'⑥','7':'⑦','8':'⑧','9':'⑨'
    };
    return text.split('').map(char => map[char] || char).join('');
}

function convertCircledNeg(text) {
    const map = {
        A:'🅐',B:'🅑',C:'🅒',D:'🅓',E:'🅔',F:'🅕',G:'🅖',H:'🅗',I:'🅘',J:'🅙',K:'🅚',L:'🅛',M:'🅜',N:'🅝',O:'🅞',P:'🅟',Q:'🅠',R:'🅡',S:'🅢',T:'🅣',U:'🅤',V:'🅥',W:'🅦',X:'🅧',Y:'🅨',Z:'🅩',
        a:'🅐',b:'🅑',c:'🅒',d:'🅓',e:'🅔',f:'🅕',g:'🅖',h:'🅗',i:'🅘',j:'🅙',k:'🅚',l:'🅛',m:'🅜',n:'🅝',o:'🅞',p:'🅟',q:'🅠',r:'🅡',s:'🅢',t:'🅣',u:'🅤',v:'🅥',w:'🅦',x:'🅧',y:'🅨',z:'🅩'
    };
    return text.split('').map(char => map[char] || char).join('');
}

function convertSquared(text) {
    const map = {
        A:'🄰',B:'🄱',C:'🄲',D:'🄳',E:'🄴',F:'🄵',G:'🄶',H:'🄷',I:'🄸',J:'🄹',K:'🄺',L:'🄻',M:'🄼',N:'🄽',O:'🄾',P:'🄿',Q:'🅀',R:'🅁',S:'🅂',T:'🅃',U:'🅄',V:'🅅',W:'🅆',X:'🅇',Y:'🅈',Z:'🅉',
        a:'🄰',b:'🄱',c:'🄲',d:'🄳',e:'🄴',f:'🄵',g:'🄶',h:'🄷',i:'🄸',j:'🄹',k:'🄺',l:'🄻',m:'🄼',n:'🄽',o:'🄾',p:'🄿',q:'🅀',r:'🅁',s:'🅂',t:'🅃',u:'🅄',v:'🅅',w:'🅆',x:'🅇',y:'🅈',z:'🅉'
    };
    return text.split('').map(char => map[char] || char).join('');
}

function copyResult() {
    if (!currentOutput) {
        alert('Please generate some text first by clicking a style button!');
        return;
    }
    
    navigator.clipboard.writeText(currentOutput).then(() => {
        const btn = event.target;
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

function clearAll() {
    document.getElementById('textInput').value = '';
    document.getElementById('output').textContent = '';
    currentOutput = '';
}
</script>
@endpush
