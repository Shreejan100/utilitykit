@extends('layouts.app')

@section('title', 'Zalgo Text Generator - Glitch Text, Cursed Text | UtilityKit')
@section('meta_description', 'Create scary zalgo text, glitch text, and cursed text with creepy effects. Perfect for memes, Discord, and social media.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Zalgo Text Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">😈 Zalgo Text Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create creepy zalgo text, glitch text, and cursed text effects. Perfect for memes, Discord, Twitter, and spooky social media posts.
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
        
        <!-- Intensity Controls -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Chaos Up ↑: <span id="up-display" class="font-bold text-primary-600">5</span>
                </label>
                <input 
                    type="range" 
                    id="chaos-up" 
                    min="0" 
                    max="20" 
                    value="5"
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Chaos Middle: <span id="middle-display" class="font-bold text-primary-600">2</span>
                </label>
                <input 
                    type="range" 
                    id="chaos-middle" 
                    min="0" 
                    max="10" 
                    value="2"
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Chaos Down ↓: <span id="down-display" class="font-bold text-primary-600">5</span>
                </label>
                <input 
                    type="range" 
                    id="chaos-down" 
                    min="0" 
                    max="20" 
                    value="5"
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
                >
            </div>
        </div>
        
        <!-- Quick Presets -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Quick Presets</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <button onclick="setPreset(3, 1, 3)" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors text-sm font-medium">
                    Mini
                </button>
                <button onclick="setPreset(5, 2, 5)" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors text-sm font-medium">
                    Normal
                </button>
                <button onclick="setPreset(10, 5, 10)" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors text-sm font-medium">
                    Maxi
                </button>
                <button onclick="setPreset(20, 10, 20)" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors text-sm font-medium">
                    Ultimate
                </button>
            </div>
        </div>
        
        <!-- Output Section -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Zalgo Text Result</label>
            <div id="output" class="w-full min-h-[120px] px-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white text-xl break-words overflow-auto">
            </div>
        </div>
        
        <div class="flex gap-3">
            <button onclick="copyResult()" class="flex-1 px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                Copy Zalgo Text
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
                <span>Adjust the chaos sliders to control glitch intensity (up, middle, down)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Use quick presets for instant effects (Mini, Normal, Maxi, Ultimate)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Copy Zalgo Text" and paste anywhere - Discord, Twitter, memes!</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is Zalgo text?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Zalgo text is text with special Unicode combining characters stacked above and below letters, creating a creepy glitch or corrupted effect. It's also known as "glitch text" or "cursed text."
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does Zalgo text work on Discord and Twitter?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Zalgo text works on Discord, Twitter, Facebook, Instagram, Reddit, and most platforms that support Unicode characters. Some platforms may limit extreme zalgo effects.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What do the chaos sliders control?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    "Chaos Up" adds marks above letters, "Chaos Down" adds marks below letters, and "Chaos Middle" adds marks through the middle. Higher values create more extreme glitch effects.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is Zalgo text safe to use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, completely safe! It's just Unicode text formatting. However, excessive zalgo can make text hard to read and may annoy others, so use it responsibly.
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
                title="Invisible Character"
                description="Generate invisible blank characters for games"
                icon="👻"
                href="{{ url('/text-tools/invisible-character') }}"
            />
            <x-tool-card 
                title="Case Converter"
                description="Convert text between different cases"
                icon="🔠"
                href="{{ url('/text-tools/case-converter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Zalgo combining characters
const zalgoUp = [
    '\u030d', '\u030e', '\u0304', '\u0305', '\u033f', '\u0311', '\u0306', '\u0310', '\u0352', '\u0357',
    '\u0351', '\u0307', '\u0308', '\u030a', '\u0342', '\u0343', '\u0344', '\u034a', '\u034b', '\u034c',
    '\u0303', '\u0302', '\u030c', '\u0350', '\u0300', '\u0301', '\u030b', '\u030f', '\u0312', '\u0313',
    '\u0314', '\u033d', '\u0309', '\u0363', '\u0364', '\u0365', '\u0366', '\u0367', '\u0368', '\u0369',
    '\u036a', '\u036b', '\u036c', '\u036d', '\u036e', '\u036f', '\u033e', '\u035b', '\u0346', '\u031a'
];

const zalgoDown = [
    '\u0316', '\u0317', '\u0318', '\u0319', '\u031c', '\u031d', '\u031e', '\u031f', '\u0320', '\u0324',
    '\u0325', '\u0326', '\u0329', '\u032a', '\u032b', '\u032c', '\u032d', '\u032e', '\u032f', '\u0330',
    '\u0331', '\u0332', '\u0333', '\u0339', '\u033a', '\u033b', '\u033c', '\u0345', '\u0347', '\u0348',
    '\u0349', '\u034d', '\u034e', '\u0353', '\u0354', '\u0355', '\u0356', '\u0359', '\u035a', '\u0323'
];

const zalgoMiddle = [
    '\u0315', '\u031b', '\u0340', '\u0341', '\u0358', '\u0321', '\u0322', '\u0327', '\u0328', '\u0334',
    '\u0335', '\u0336', '\u034f', '\u035c', '\u035d', '\u035e', '\u035f', '\u0360', '\u0362', '\u0338',
    '\u0337', '\u0361', '\u0489'
];

let currentOutput = '';

// Event listeners
document.getElementById('textInput').addEventListener('input', generateZalgo);
document.getElementById('chaos-up').addEventListener('input', function() {
    document.getElementById('up-display').textContent = this.value;
    generateZalgo();
});
document.getElementById('chaos-middle').addEventListener('input', function() {
    document.getElementById('middle-display').textContent = this.value;
    generateZalgo();
});
document.getElementById('chaos-down').addEventListener('input', function() {
    document.getElementById('down-display').textContent = this.value;
    generateZalgo();
});

function generateZalgo() {
    const text = document.getElementById('textInput').value;
    if (!text) {
        document.getElementById('output').textContent = '';
        currentOutput = '';
        return;
    }
    
    const up = parseInt(document.getElementById('chaos-up').value);
    const middle = parseInt(document.getElementById('chaos-middle').value);
    const down = parseInt(document.getElementById('chaos-down').value);
    
    let result = '';
    for (let char of text) {
        if (char === ' ' || char === '\n') {
            result += char;
            continue;
        }
        
        result += char;
        
        // Add up marks
        for (let i = 0; i < up; i++) {
            result += zalgoUp[Math.floor(Math.random() * zalgoUp.length)];
        }
        
        // Add middle marks
        for (let i = 0; i < middle; i++) {
            result += zalgoMiddle[Math.floor(Math.random() * zalgoMiddle.length)];
        }
        
        // Add down marks
        for (let i = 0; i < down; i++) {
            result += zalgoDown[Math.floor(Math.random() * zalgoDown.length)];
        }
    }
    
    currentOutput = result;
    document.getElementById('output').textContent = result;
}

function setPreset(up, middle, down) {
    document.getElementById('chaos-up').value = up;
    document.getElementById('chaos-middle').value = middle;
    document.getElementById('chaos-down').value = down;
    document.getElementById('up-display').textContent = up;
    document.getElementById('middle-display').textContent = middle;
    document.getElementById('down-display').textContent = down;
    generateZalgo();
}

function copyResult() {
    if (!currentOutput) {
        alert('Please generate some zalgo text first!');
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
