@extends('layouts.app')

@section('title', 'Free Fire Stylish Name Generator - Cool FF Names 2026 | UtilityKit')
@section('meta_description', 'Generate stylish Free Fire names with symbols, fonts, and special characters. Create unique FF nicknames for 2026 with one click.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Gaming Tools', 'url' => url('/gaming-tools')],
        ['label' => 'Free Fire Name Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">🔥 Free Fire Stylish Name Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create unique and stylish Free Fire nicknames with cool symbols, fancy fonts, and special characters. Stand out in FF 2026!
        </p>
    </div>
    
    <!-- Name Input Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Enter Your Name or Keyword</label>
            <input 
                type="text" 
                id="nameInput"
                placeholder="e.g., Titan, Ace, Dragon..."
                maxlength="20"
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
            >
        </div>
        
        <button onclick="generateNames()" class="w-full px-6 py-3 bg-gradient-to-r from-orange-500 to-yellow-500 hover:from-orange-600 hover:to-yellow-600 text-white font-bold rounded-lg transition-all transform hover:scale-105 text-lg shadow-lg">
            🔥 Generate Free Fire Names
        </button>
    </div>
    
    <!-- Generated Names Output -->
    <div id="namesOutput" class="hidden">
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">✨ Your Stylish FF Names</h2>
            <div id="namesList" class="space-y-3"></div>
        </div>
    </div>
    
    <!-- Pre-made Stylish Names -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">🔥 Trending Free Fire Names 2026</h2>
        <div class="grid grid-cols-1 gap-3" id="trendingNames"></div>
    </div>
    
    <!-- Name Categories -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Popular FF Name Styles</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gradient-to-br from-orange-50 to-red-50 dark:from-orange-900/20 dark:to-red-900/20 border border-orange-200 dark:border-orange-800 rounded-lg">
                <h3 class="font-semibold text-orange-900 dark:text-orange-300 mb-2">🔥 Fire Names</h3>
                <p class="text-sm text-orange-700 dark:text-orange-400 mb-2">Blazing hot names</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">ꜰɪʀᴇ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Bʟᴀᴢᴇ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Iɢɴɪᴛᴇ</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                <h3 class="font-semibold text-blue-900 dark:text-blue-300 mb-2">👑 Pro Names</h3>
                <p class="text-sm text-blue-700 dark:text-blue-400 mb-2">Professional gamer style</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">ᴘʀᴏ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Eʟɪᴛᴇ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Tɪᴛᴀɴ</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
                <h3 class="font-semibold text-purple-900 dark:text-purple-300 mb-2">💎 Rare Names</h3>
                <p class="text-sm text-purple-700 dark:text-purple-400 mb-2">Unique and rare</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Dɪᴀᴍᴏɴᴅ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Rᴀʀᴇ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Uɴɪǫᴜᴇ</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <h3 class="font-semibold text-green-900 dark:text-green-300 mb-2">🎯 Squad Names</h3>
                <p class="text-sm text-green-700 dark:text-green-400 mb-2">Perfect for teams</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Sǫᴜᴀᴅ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Tᴇᴀᴍ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Cʟᴀɴ</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter your desired name or word in the input field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click "Generate Free Fire Names" to create 25+ stylish variations</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Browse the generated names and choose your favorite style</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Copy" button and paste it in Free Fire to update your nickname</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Will these names work in Free Fire?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! All generated names use Unicode characters that are fully supported by Garena Free Fire. You can use them without any issues.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I change my Free Fire name?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Open Free Fire → Profile → Click on your name → Use Name Change Card. Paste your stylish name and confirm. Name changes require diamonds or a free card from events.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I use special symbols in FF?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Our generator includes special symbols like ×, ツ, ⚡, ★, ♛, ༒, 彡 and more that work perfectly in Free Fire nicknames.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are these names free to use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Absolutely! This generator is 100% free to use. Generate unlimited stylish Free Fire names without any registration or payment.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="PUBG Name Generator"
                description="Generate stylish PUBG names"
                icon="🎮"
                href="{{ url('/gaming-tools/pubg-name-generator') }}"
            />
            <x-tool-card 
                title="BGMI Name Generator"
                description="Create stylish BGMI names"
                icon="⚔️"
                href="{{ url('/gaming-tools/bgmi-name-generator') }}"
            />
            <x-tool-card 
                title="Clan Name Generator"
                description="Generate unique clan names"
                icon="👥"
                href="{{ url('/gaming-tools/clan-name-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Symbols for Free Fire decoration
const symbols = ['×', 'ツ', '⚡', '★', '♛', '♔', '々', 'ᴘʀᴏ', '彡', 'メ', '꧁', '꧂', '༒', '✘', '〆', '᭄', '࿐', '✿'];
const prefixes = ['ツ', '×', '꧁', '༒', '★', '⚡', '♛', '᭄', '彡'];
const suffixes = ['ツ', '×', '꧂', '༒', '★', '⚡', '♛', '࿐', '彡'];

// Trending Free Fire names
const trendingNames = [
    '×Dʀᴀɢᴏɴ×', 'ᴘʀᴏ•Tɪᴛᴀɴ', '꧁Aᴄᴇ꧂', '⚡Bʟᴀᴢᴇ⚡', 'ツPhoenixツ',
    '★Lᴇɢᴇɴᴅ★', '×Sᴀᴠᴀɢᴇ×', '༒Hᴜɴᴛᴇʀ༒', 'メMᴀsᴛᴇʀメ', '♛Kɪɴɢ♛',
    '彡Gʜᴏsᴛ彡', '×ᴘʀᴏGᴀᴍᴇʀ×', 'ツNɪɴᴊᴀツ', '⚡Fᴀsᴛ⚡', '★Vɪᴘᴇʀ★',
    '꧁Dᴀʀᴋ꧂', '×Sʜᴀᴅᴏᴡ×', 'ツBᴇᴀsᴛツ', '༒Wᴀʀʀɪᴏʀ༒', '♛Qᴜᴇᴇɴ♛'
];

// Display trending names on load
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('trendingNames');
    trendingNames.forEach(name => {
        const div = document.createElement('div');
        div.className = 'flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-yellow-50 dark:from-orange-900/20 dark:to-yellow-900/20 border border-orange-200 dark:border-orange-800 rounded-lg hover:border-orange-400 dark:hover:border-orange-600 transition-colors';
        div.innerHTML = `
            <div class="text-xl font-bold text-gray-900 dark:text-white">${name}</div>
            <button onclick="copyName('${name}', this)" class="px-4 py-2 bg-gradient-to-r from-orange-500 to-yellow-500 hover:from-orange-600 hover:to-yellow-600 text-white font-medium rounded-lg transition-colors text-sm">
                Copy
            </button>
        `;
        container.appendChild(div);
    });
});

function generateNames() {
    const input = document.getElementById('nameInput').value.trim();
    if (!input) {
        alert('Please enter a name or keyword first!');
        return;
    }
    
    const names = [];
    
    // Style 1: Small caps
    names.push(toSmallCaps(input));
    
    // Style 2: With prefix and suffix symbols
    prefixes.forEach(pre => {
        suffixes.forEach(suf => {
            if (names.length < 25) {
                names.push(`${pre}${toSmallCaps(input)}${suf}`);
            }
        });
    });
    
    // Style 3: With dots and special patterns
    names.push(toSmallCaps(input).split('').join('•'));
    names.push(`×${toSmallCaps(input)}×`);
    names.push(`ᴘʀᴏ•${toSmallCaps(input)}`);
    names.push(`${toSmallCaps(input)}•ᴘʀᴏ`);
    names.push(`${toSmallCaps(input)}࿐`);
    names.push(`᭄${toSmallCaps(input)}`);
    
    // Display results
    const outputDiv = document.getElementById('namesOutput');
    const listDiv = document.getElementById('namesList');
    
    listDiv.innerHTML = '';
    names.slice(0, 25).forEach(name => {
        const div = document.createElement('div');
        div.className = 'flex items-center justify-between p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg hover:border-primary-500 dark:hover:border-primary-500 transition-colors';
        div.innerHTML = `
            <div class="text-xl font-bold text-gray-900 dark:text-white break-all">${name}</div>
            <button onclick="copyName('${name.replace(/'/g, "\\'")}', this)" class="flex-shrink-0 ml-4 px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors text-sm">
                Copy
            </button>
        `;
        listDiv.appendChild(div);
    });
    
    outputDiv.classList.remove('hidden');
    outputDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function toSmallCaps(text) {
    const map = {a:'ᴀ',b:'ʙ',c:'ᴄ',d:'ᴅ',e:'ᴇ',f:'ꜰ',g:'ɢ',h:'ʜ',i:'ɪ',j:'ᴊ',k:'ᴋ',l:'ʟ',m:'ᴍ',n:'ɴ',o:'ᴏ',p:'ᴘ',q:'ǫ',r:'ʀ',s:'ꜱ',t:'ᴛ',u:'ᴜ',v:'ᴠ',w:'ᴡ',x:'x',y:'ʏ',z:'ᴢ'};
    return text.split('').map(char => map[char.toLowerCase()] || char.toUpperCase()).join('');
}

function copyName(name, btn) {
    navigator.clipboard.writeText(name).then(() => {
        const originalText = btn.textContent;
        btn.textContent = '✓ Copied!';
        btn.classList.add('bg-green-500');
        btn.classList.remove('bg-primary-500', 'bg-gradient-to-r', 'from-orange-500', 'to-yellow-500');
        setTimeout(() => {
            btn.textContent = originalText;
            btn.classList.remove('bg-green-500');
            if (btn.closest('#trendingNames')) {
                btn.classList.add('bg-gradient-to-r', 'from-orange-500', 'to-yellow-500');
            } else {
                btn.classList.add('bg-primary-500');
            }
        }, 2000);
    }).catch(() => {
        alert('Failed to copy. Please try again.');
    });
}

// Allow Enter key to generate
document.getElementById('nameInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        generateNames();
    }
});
</script>
@endpush
