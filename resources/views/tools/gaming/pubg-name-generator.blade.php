@extends('layouts.app')

@section('title', 'PUBG Stylish Name Generator - Cool PUBG Names 2026 | UtilityKit')
@section('meta_description', 'Generate stylish PUBG names with symbols, fonts, and cool characters. Create unique PUBG Mobile names for 2026 with one click.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Gaming Tools', 'url' => url('/gaming-tools')],
        ['label' => 'PUBG Name Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">🎮 PUBG Stylish Name Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create unique and stylish PUBG Mobile names with cool symbols, fancy fonts, and special characters. Stand out in 2026!
        </p>
    </div>
    
    <!-- Name Input Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Enter Your Name or Keyword</label>
            <input 
                type="text" 
                id="nameInput"
                placeholder="e.g., Ninja, Warrior, Ghost..."
                maxlength="20"
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
            >
        </div>
        
        <button onclick="generateNames()" class="w-full px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-bold rounded-lg transition-all transform hover:scale-105 text-lg shadow-lg">
            🎮 Generate PUBG Names
        </button>
    </div>
    
    <!-- Generated Names Output -->
    <div id="namesOutput" class="hidden">
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">✨ Your Stylish PUBG Names</h2>
            <div id="namesList" class="space-y-3"></div>
        </div>
    </div>
    
    <!-- Pre-made Stylish Names -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">🔥 Trending PUBG Names 2026</h2>
        <div class="grid grid-cols-1 gap-3" id="trendingNames"></div>
    </div>
    
    <!-- Name Categories -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Popular PUBG Name Styles</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gradient-to-br from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <h3 class="font-semibold text-red-900 dark:text-red-300 mb-2">💀 Aggressive Names</h3>
                <p class="text-sm text-red-700 dark:text-red-400 mb-2">Perfect for aggressive players</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">ᴋɪʟʟᴇʀ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Dᴇᴀᴅʟʏ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Sᴀᴠᴀɢᴇ</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                <h3 class="font-semibold text-blue-900 dark:text-blue-300 mb-2">👑 Pro Names</h3>
                <p class="text-sm text-blue-700 dark:text-blue-400 mb-2">For professional gamers</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">ᴘʀᴏ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Lᴇɢᴇɴᴅ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Mᴀsᴛᴇʀ</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-green-50 to-teal-50 dark:from-green-900/20 dark:to-teal-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <h3 class="font-semibold text-green-900 dark:text-green-300 mb-2">🎯 Sniper Names</h3>
                <p class="text-sm text-green-700 dark:text-green-400 mb-2">For sharpshooters</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Sɴɪᴘᴇʀ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Hᴇᴀᴅsʜᴏᴛ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Aɪᴍ</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-yellow-50 to-orange-50 dark:from-yellow-900/20 dark:to-orange-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                <h3 class="font-semibold text-yellow-900 dark:text-yellow-300 mb-2">⚡ Fast Names</h3>
                <p class="text-sm text-yellow-700 dark:text-yellow-400 mb-2">Speed and agility</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Fᴀsᴛ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Qᴜɪᴄᴋ</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Sᴡɪғᴛ</span>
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
                <span>Enter your name or any word you want to stylize</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click "Generate PUBG Names" to create 20+ stylish variations</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Browse through the generated names and pick your favorite</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Copy" and paste it in PUBG Mobile to change your name</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Will these names work in PUBG Mobile?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! All generated names use Unicode characters that are fully supported by PUBG Mobile. You can use them without any issues.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I change my PUBG name?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Go to PUBG Mobile → Inventory → Rename Card. Paste your stylish name and confirm. Note: Name changes require a Rename Card (costs 180 UC or available free sometimes).
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are these names unique?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The generator creates unique stylish variations. However, if a name is already taken in PUBG, try adding symbols or using a different variation from the list.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I use symbols in PUBG names?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Our generator includes special symbols like ×, ᴘʀᴏ, ツ, ⚡, 々, and more that work perfectly in PUBG Mobile names.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Free Fire Name Generator"
                description="Generate stylish Free Fire names"
                icon="🔥"
                href="{{ url('/gaming-tools/free-fire-name-generator') }}"
            />
            <x-tool-card 
                title="Stylish Font Generator"
                description="Create fancy text with cool fonts"
                icon="✨"
                href="{{ url('/text-tools/stylish-font-generator') }}"
            />
            <x-tool-card 
                title="Invisible Character"
                description="Generate invisible characters"
                icon="👻"
                href="{{ url('/text-tools/invisible-character') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Symbols for decoration
const symbols = ['×', 'ツ', '⚡', '★', '♛', '々', 'ᴘʀᴏ', '么', '彡', 'メ', 'ㅤ', '꧁', '꧂', '༒', '✘', '〆', '】', '【'];
const prefixes = ['ツ', '×', '꧁', '༒', '★', '⚡', '♛'];
const suffixes = ['ツ', '×', '꧂', '༒', '★', '⚡', '♛'];

// Trending pre-made names
const trendingNames = [
    '×Gʜᴏsᴛ×', 'ᴘʀᴏ•Kɪʟʟᴇʀ', '꧁Nɪɴᴊᴀ꧂', '⚡Sɴɪᴘᴇʀ⚡', 'ツDeadlyツ',
    '★Lᴇɢᴇɴᴅ★', '×Sᴀᴠᴀɢᴇ×', '༒Wᴀʀʀɪᴏʀ༒', 'メMᴀsᴛᴇʀメ', '♛Kɪɴɢ♛',
    '彡Dᴇᴍᴏɴ彡', '×ᴘʀᴏPʟᴀʏᴇʀ×', 'ツHᴇᴀᴅsʜᴏᴛツ', '⚡Fᴀsᴛ⚡', '★Aᴄᴇ★',
    '꧁Dᴀʀᴋ꧂', '×Vɪᴘᴇʀ×', 'ツBᴇᴀsᴛツ', '༒Hᴜɴᴛᴇʀ༒', '♛Qᴜᴇᴇɴ♛'
];

// Display trending names on load
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('trendingNames');
    trendingNames.forEach(name => {
        const div = document.createElement('div');
        div.className = 'flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-red-50 dark:from-orange-900/20 dark:to-red-900/20 border border-orange-200 dark:border-orange-800 rounded-lg hover:border-orange-400 dark:hover:border-orange-600 transition-colors';
        div.innerHTML = `
            <div class="text-xl font-bold text-gray-900 dark:text-white">${name}</div>
            <button onclick="copyName('${name}', this)" class="px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-medium rounded-lg transition-colors text-sm">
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
    
    // Style 3: With dots
    names.push(toSmallCaps(input).split('').join('•'));
    names.push(`×${toSmallCaps(input)}×`);
    names.push(`ᴘʀᴏ•${toSmallCaps(input)}`);
    names.push(`${toSmallCaps(input)}•ᴘʀᴏ`);
    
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
        btn.classList.remove('bg-primary-500', 'bg-gradient-to-r', 'from-orange-500', 'to-red-500');
        setTimeout(() => {
            btn.textContent = originalText;
            btn.classList.remove('bg-green-500');
            if (btn.closest('#trendingNames')) {
                btn.classList.add('bg-gradient-to-r', 'from-orange-500', 'to-red-500');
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
