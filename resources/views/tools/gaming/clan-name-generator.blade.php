@extends('layouts.app')

@section('title', 'Clan Name Generator - Unique Team & Guild Names 2026 | UtilityKit')
@section('meta_description', 'Generate unique clan, team, and guild names for any game. Create stylish gaming clan names with symbols and cool fonts.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Gaming Tools', 'url' => url('/gaming-tools')],
        ['label' => 'Clan Name Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">👥 Clan Name Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create unique and stylish clan, team, and guild names for PUBG, Free Fire, BGMI, COD, and any other game. Stand out in 2026!
        </p>
    </div>
    
    <!-- Name Input Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Enter Clan Keyword or Theme</label>
            <input 
                type="text" 
                id="nameInput"
                placeholder="e.g., Elite, Warriors, Phoenix..."
                maxlength="20"
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
            >
        </div>
        
        <button onclick="generateNames()" class="w-full px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-lg transition-all transform hover:scale-105 text-lg shadow-lg">
            👥 Generate Clan Names
        </button>
    </div>
    
    <!-- Generated Names Output -->
    <div id="namesOutput" class="hidden">
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">✨ Your Stylish Clan Names</h2>
            <div id="namesList" class="space-y-3"></div>
        </div>
    </div>
    
    <!-- Pre-made Stylish Names -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">🏆 Trending Clan Names 2026</h2>
        <div class="grid grid-cols-1 gap-3" id="trendingNames"></div>
    </div>
    
    <!-- Name Categories -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Popular Clan Themes</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gradient-to-br from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <h3 class="font-semibold text-red-900 dark:text-red-300 mb-2">⚔️ Warriors & Fighters</h3>
                <p class="text-sm text-red-700 dark:text-red-400 mb-2">Battle-themed clan names</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Warriors</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Knights</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Soldiers</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                <h3 class="font-semibold text-blue-900 dark:text-blue-300 mb-2">👑 Royalty & Power</h3>
                <p class="text-sm text-blue-700 dark:text-blue-400 mb-2">Regal clan names</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Kings</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Empire</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Dynasty</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
                <h3 class="font-semibold text-purple-900 dark:text-purple-300 mb-2">🌟 Legends & Myths</h3>
                <p class="text-sm text-purple-700 dark:text-purple-400 mb-2">Mythological themes</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Titans</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Phoenix</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Dragons</span>
                </div>
            </div>
            <div class="p-4 bg-gradient-to-br from-green-50 to-teal-50 dark:from-green-900/20 dark:to-teal-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <h3 class="font-semibold text-green-900 dark:text-green-300 mb-2">🎯 Elite & Pro</h3>
                <p class="text-sm text-green-700 dark:text-green-400 mb-2">Professional teams</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Elite</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Legends</span>
                    <span class="px-2 py-1 bg-white dark:bg-slate-800 rounded text-xs">Champions</span>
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
                <span>Enter a keyword or theme that represents your clan's identity</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click "Generate Clan Names" to create 25+ unique variations</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Browse through trending names or generated options</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Copy" and use it for your gaming clan or team</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I use these clan names in any game?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! These clan names work in all games including PUBG Mobile, Free Fire, BGMI, Call of Duty Mobile, Fortnite, and more.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I create a clan in my game?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Each game has its own process. Generally: Go to Clan/Guild section → Create Clan → Enter your chosen name → Set clan logo and description → Invite members.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What makes a good clan name?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    A good clan name is memorable, unique, represents your team's identity, and sounds professional. It should be easy to pronounce and not too long.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are clan names case-sensitive?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    It depends on the game. Most games treat clan names as case-insensitive, but symbols and special characters make each name unique even if the letters are the same.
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
                title="Free Fire Name Generator"
                description="Create stylish Free Fire names"
                icon="🔥"
                href="{{ url('/gaming-tools/free-fire-name-generator') }}"
            />
            <x-tool-card 
                title="BGMI Name Generator"
                description="Generate stylish BGMI names"
                icon="⚔️"
                href="{{ url('/gaming-tools/bgmi-name-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Clan-specific decorations
const symbols = ['×', 'ツ', '⚡', '★', '♛', '♔', '々', 'ᴘʀᴏ', '彡', 'メ', '꧁', '꧂', '༒', '✘', '〆', '⚔', '๖ۣۜ', '†'];
const prefixes = ['Tʜᴇ ', '×', '꧁', '༒', '★', '⚡', '♛', '⚔', '๖ۣۜ'];
const suffixes = ['×', '꧂', '༒', '★', '⚡', '♛', '⚔', 'Cʟᴀɴ', 'Tᴇᴀᴍ', 'Sǫᴜᴀᴅ'];
const clanWords = ['Cʟᴀɴ', 'Tᴇᴀᴍ', 'Gᴜɪʟᴅ', 'Sǫᴜᴀᴅ', 'Cʀᴇᴡ', 'Fᴀᴍɪʟʏ', 'Lᴇɢɪᴏɴ', 'Fᴏʀᴄᴇ'];

// Trending clan names
const trendingNames = [
    '×Dᴀʀᴋ Wᴀʀʀɪᴏʀs×', 'ᴘʀᴏ•Eʟɪᴛᴇ Cʟᴀɴ', '꧁Lᴇɢᴇɴᴅ Kɪɴɢs꧂', '⚡Tɪᴛᴀɴ Sǫᴜᴀᴅ⚡',
    'ツPhoenix Rɪsᴇツ', '★Iᴍᴍᴏʀᴛᴀʟ Fᴏʀᴄᴇ★', '×Sᴀᴠᴀɢᴇ Hᴜɴᴛᴇʀs×', '༒Dᴇᴀᴛʜ Sǫᴜᴀᴅ༒',
    'メNɪɢʜᴛ Rᴀɪᴅᴇʀsメ', '♛Rᴏʏᴀʟ Eᴍᴘɪʀᴇ♛', '彡Gʜᴏsᴛ Lᴇɢɪᴏɴ彡', '×Vɪᴘᴇʀ Cʀᴇᴡ×',
    'ツDʀᴀɢᴏɴ Cʟᴀɴツ', '⚡Tʜᴜɴᴅᴇʀ Sᴛʀɪᴋᴇ⚡', '★Cʏʙᴇʀ Wᴀʀʀɪᴏʀs★', '꧁Fɪʀᴇ Nᴀᴛɪᴏɴ꧂',
    '×Dᴇᴍᴏɴ Hᴜɴᴛᴇʀs×', 'ツSʜᴀᴅᴏᴡ Assᴀssɪɴsツ', '༒Bʟᴏᴏᴅ Bʀᴏᴛʜᴇʀs༒', '♛Gᴏʟᴅᴇɴ Aʀᴍʏ♛'
];

// Display trending names on load
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('trendingNames');
    trendingNames.forEach(name => {
        const div = document.createElement('div');
        div.className = 'flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 border border-purple-200 dark:border-purple-800 rounded-lg hover:border-purple-400 dark:hover:border-purple-600 transition-colors';
        div.innerHTML = `
            <div class="text-xl font-bold text-gray-900 dark:text-white">${name}</div>
            <button onclick="copyName('${name}', this)" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-medium rounded-lg transition-colors text-sm">
                Copy
            </button>
        `;
        container.appendChild(div);
    });
});

function generateNames() {
    const input = document.getElementById('nameInput').value.trim();
    if (!input) {
        alert('Please enter a keyword or theme first!');
        return;
    }
    
    const names = [];
    const smallCapsInput = toSmallCaps(input);
    
    // Style 1: Plain small caps
    names.push(smallCapsInput);
    
    // Style 2: With clan words
    clanWords.forEach(word => {
        if (names.length < 25) {
            names.push(`${smallCapsInput} ${word}`);
        }
    });
    
    // Style 3: With prefixes
    prefixes.forEach(pre => {
        if (names.length < 25) {
            names.push(`${pre}${smallCapsInput}`);
        }
    });
    
    // Style 4: With suffixes
    suffixes.forEach(suf => {
        if (names.length < 25) {
            if (suf.length === 1) {
                names.push(`${smallCapsInput}${suf}`);
            } else {
                names.push(`${smallCapsInput} ${suf}`);
            }
        }
    });
    
    // Style 5: Combinations
    if (names.length < 25) names.push(`×${smallCapsInput} Cʟᴀɴ×`);
    if (names.length < 25) names.push(`꧁${smallCapsInput} Sǫᴜᴀᴅ꧂`);
    if (names.length < 25) names.push(`Tʜᴇ ${smallCapsInput}`);
    if (names.length < 25) names.push(`⚔${smallCapsInput} Lᴇɢɪᴏɴ⚔`);
    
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
        btn.classList.remove('bg-primary-500', 'bg-gradient-to-r', 'from-purple-600', 'to-pink-600');
        setTimeout(() => {
            btn.textContent = originalText;
            btn.classList.remove('bg-green-500');
            if (btn.closest('#trendingNames')) {
                btn.classList.add('bg-gradient-to-r', 'from-purple-600', 'to-pink-600');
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
