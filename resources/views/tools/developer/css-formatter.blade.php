@extends('layouts.app')

@section('title', 'CSS Formatter - Beautify & Minify CSS Online | UtilityKit')
@section('meta_description', 'Format, beautify, and minify CSS code online. Clean indentation, remove comments, sort properties, and compress CSS for production.')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Developer Tools', 'url' => url('/developer-tools')],
        ['label' => 'CSS Formatter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">🎨 CSS Formatter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Beautify, minify, and optimize CSS code with formatting options and property sorting.
        </p>
    </div>
    
    <!-- Main CSS Editor Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Input Panel -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Input CSS</h2>
                <div class="flex gap-2">
                    <button onclick="pasteFromClipboard()" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                        📋 Paste
                    </button>
                    <button onclick="clearInput()" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                        Clear
                    </button>
                </div>
            </div>
            <textarea 
                id="cssInput"
                rows="20"
                placeholder='Enter or paste your CSS here...'
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-mono text-sm"
            >.container{display:flex;justify-content:center;align-items:center;padding:20px;background-color:#f0f0f0;}.header{font-size:24px;font-weight:bold;color:#333;margin-bottom:10px;}</textarea>
        </div>
        
        <!-- Output Panel -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Formatted Output</h2>
                <button onclick="copyOutput()" id="copyBtn" class="text-sm px-3 py-1 bg-primary-500 hover:bg-primary-600 text-white rounded transition-colors">
                    Copy
                </button>
            </div>
            <div class="relative">
                <pre id="cssOutput" class="w-full h-[510px] overflow-auto px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg bg-gray-50 dark:bg-slate-800 font-mono text-sm text-gray-900 dark:text-white whitespace-pre"></pre>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons & Options -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Format Options -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Format Options</h3>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="indentation" value="2" checked class="w-4 h-4 text-primary-600">
                        <span class="text-sm text-gray-700 dark:text-slate-300">2 spaces indentation</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="indentation" value="4" class="w-4 h-4 text-primary-600">
                        <span class="text-sm text-gray-700 dark:text-slate-300">4 spaces indentation</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="indentation" value="tab" class="w-4 h-4 text-primary-600">
                        <span class="text-sm text-gray-700 dark:text-slate-300">Tab indentation</span>
                    </label>
                </div>
            </div>
            
            <!-- Additional Options -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Additional Options</h3>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="sortProperties" class="w-4 h-4 text-primary-600 rounded">
                        <span class="text-sm text-gray-700 dark:text-slate-300">Sort properties alphabetically</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="removeComments" class="w-4 h-4 text-primary-600 rounded">
                        <span class="text-sm text-gray-700 dark:text-slate-300">Remove comments</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="addSpaceAfterColon" checked class="w-4 h-4 text-primary-600 rounded">
                        <span class="text-sm text-gray-700 dark:text-slate-300">Add space after colon</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <button onclick="beautifyCSS()" class="px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Beautify CSS
            </button>
            <button onclick="minifyCSS()" class="px-4 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Minify CSS
            </button>
            <button onclick="loadSample()" class="px-4 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all">
                Load Sample
            </button>
        </div>
    </div>
    
    <!-- CSS Statistics -->
    <div id="cssStats" class="hidden bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">CSS Statistics</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statOriginalSize" class="text-2xl font-bold text-gray-900 dark:text-white">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Original Size</div>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statOutputSize" class="text-2xl font-bold text-primary-600 dark:text-primary-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Output Size</div>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statSavings" class="text-2xl font-bold text-green-600 dark:text-green-400">0%</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Size Reduction</div>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statRules" class="text-2xl font-bold text-gray-900 dark:text-white">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">CSS Rules</div>
            </div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Paste your CSS code into the input field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Choose your preferred indentation (2 spaces, 4 spaces, or tabs)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Select additional options like sort properties or remove comments</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Beautify" to format or "Minify" to compress CSS</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Copy the formatted CSS to your clipboard</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between beautify and minify?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Beautifying formats CSS with proper indentation and spacing for readability. Minifying removes all unnecessary whitespace and comments to reduce file size for production.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does minifying CSS break anything?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! Minifying only removes whitespace and comments. It preserves all CSS rules and functionality. The minified CSS works exactly the same as the original.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Should I sort CSS properties?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    It's optional. Sorting properties alphabetically can improve readability and make it easier to find specific properties, but it doesn't affect functionality.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my CSS code saved or sent to a server?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! All CSS formatting happens in your browser. Your code never leaves your device and is completely private.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="JSON Formatter"
                description="Format and validate JSON"
                icon="📋"
                href="{{ url('/developer-tools/json-formatter') }}"
            />
            <x-tool-card 
                title="Regex Tester"
                description="Test regular expressions"
                icon="🔍"
                href="{{ url('/developer-tools/regex-tester') }}"
            />
            <x-tool-card 
                title="Timestamp Converter"
                description="Convert Unix timestamps"
                icon="⏰"
                href="{{ url('/developer-tools/timestamp-converter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function getIndentation() {
    const selected = document.querySelector('input[name="indentation"]:checked').value;
    if (selected === 'tab') return '\t';
    return ' '.repeat(parseInt(selected));
}

function beautifyCSS() {
    const input = document.getElementById('cssInput').value.trim();
    if (!input) {
        alert('Please enter CSS code first');
        return;
    }
    
    try {
        let css = input;
        const indent = getIndentation();
        const sortProps = document.getElementById('sortProperties').checked;
        const removeComments = document.getElementById('removeComments').checked;
        const addSpace = document.getElementById('addSpaceAfterColon').checked;
        
        // Remove comments if option selected
        if (removeComments) {
            css = css.replace(/\/\*[\s\S]*?\*\//g, '');
        }
        
        // Remove extra whitespace
        css = css.replace(/\s+/g, ' ').trim();
        
        // Format CSS
        let formatted = '';
        let level = 0;
        let inRule = false;
        
        for (let i = 0; i < css.length; i++) {
            const char = css[i];
            const nextChar = css[i + 1];
            
            if (char === '{') {
                formatted += ' {\n';
                level++;
                inRule = true;
            } else if (char === '}') {
                level--;
                formatted += '\n' + indent.repeat(level) + '}';
                inRule = false;
                if (nextChar && nextChar !== '}') {
                    formatted += '\n\n';
                }
            } else if (char === ';' && inRule) {
                formatted += ';\n';
                // Skip whitespace after semicolon
                while (css[i + 1] === ' ') i++;
            } else if (char === ':' && inRule) {
                formatted += ':';
                if (addSpace) formatted += ' ';
                // Skip whitespace after colon
                while (css[i + 1] === ' ') i++;
            } else if (char === '\n' || (char === ' ' && css[i - 1] === '}')) {
                // Skip
            } else {
                // Add indentation at start of line
                if (formatted.endsWith('\n')) {
                    formatted += indent.repeat(level);
                }
                formatted += char;
            }
        }
        
        // Sort properties if option selected
        if (sortProps) {
            formatted = sortCSSProperties(formatted, indent);
        }
        
        document.getElementById('cssOutput').textContent = formatted.trim();
        showStats(input, formatted);
    } catch (error) {
        alert('Error formatting CSS: ' + error.message);
    }
}

function minifyCSS() {
    const input = document.getElementById('cssInput').value.trim();
    if (!input) {
        alert('Please enter CSS code first');
        return;
    }
    
    try {
        let css = input;
        
        // Remove comments
        css = css.replace(/\/\*[\s\S]*?\*\//g, '');
        
        // Remove extra whitespace
        css = css.replace(/\s+/g, ' ');
        
        // Remove spaces around special characters
        css = css.replace(/\s*{\s*/g, '{');
        css = css.replace(/\s*}\s*/g, '}');
        css = css.replace(/\s*;\s*/g, ';');
        css = css.replace(/\s*:\s*/g, ':');
        css = css.replace(/\s*,\s*/g, ',');
        
        // Remove last semicolon in blocks
        css = css.replace(/;}/g, '}');
        
        const minified = css.trim();
        document.getElementById('cssOutput').textContent = minified;
        showStats(input, minified);
    } catch (error) {
        alert('Error minifying CSS: ' + error.message);
    }
}

function sortCSSProperties(css, indent) {
    return css.replace(/\{([^}]+)\}/g, (match, properties) => {
        const props = properties.split(';').map(p => p.trim()).filter(p => p);
        props.sort();
        return '{\n' + indent + props.join(';\n' + indent) + '\n}';
    });
}

function showStats(original, output) {
    const originalSize = new Blob([original]).size;
    const outputSize = new Blob([output]).size;
    const savings = ((originalSize - outputSize) / originalSize * 100).toFixed(1);
    const ruleCount = (original.match(/\{/g) || []).length;
    
    document.getElementById('statOriginalSize').textContent = originalSize + ' bytes';
    document.getElementById('statOutputSize').textContent = outputSize + ' bytes';
    document.getElementById('statSavings').textContent = savings + '%';
    document.getElementById('statRules').textContent = ruleCount;
    
    document.getElementById('cssStats').classList.remove('hidden');
}

async function copyOutput() {
    const output = document.getElementById('cssOutput').textContent;
    if (!output) {
        alert('No formatted CSS to copy');
        return;
    }
    
    try {
        await navigator.clipboard.writeText(output);
        const btn = document.getElementById('copyBtn');
        btn.textContent = '✓ Copied!';
        btn.classList.add('bg-green-500');
        btn.classList.remove('bg-primary-500');
        setTimeout(() => {
            btn.textContent = 'Copy';
            btn.classList.remove('bg-green-500');
            btn.classList.add('bg-primary-500');
        }, 2000);
    } catch (error) {
        alert('Failed to copy to clipboard');
    }
}

async function pasteFromClipboard() {
    try {
        const text = await navigator.clipboard.readText();
        document.getElementById('cssInput').value = text;
    } catch (error) {
        alert('Failed to paste from clipboard. Please paste manually.');
    }
}

function clearInput() {
    document.getElementById('cssInput').value = '';
    document.getElementById('cssOutput').textContent = '';
    document.getElementById('cssStats').classList.add('hidden');
}

function loadSample() {
    const sample = `.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 80px 20px;
    text-align: center;
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-title {
    font-size: 48px;
    font-weight: bold;
    color: #ffffff;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.btn-primary {
    background-color: #3b82f6;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}`;
    
    document.getElementById('cssInput').value = sample;
    beautifyCSS();
}

// Auto-beautify on load
window.addEventListener('load', () => beautifyCSS());
</script>
@endpush
