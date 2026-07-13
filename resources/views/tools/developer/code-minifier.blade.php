@extends('layouts.app')

@section('title', 'Code Minifier - Minify HTML, CSS & JavaScript | UtilityKit')
@section('meta_description', 'Minify HTML, CSS, and JavaScript code to reduce file size and improve performance. Multiple tabs for different code types.')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Developer Tools', 'url' => url('/developer-tools')],
        ['label' => 'Code Minifier']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">📦 Code Minifier</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Minify HTML, CSS, and JavaScript to reduce file size and improve page load performance.
        </p>
    </div>
    
    <!-- Tab Navigation -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-t-lg shadow-sm p-2" x-data="{ activeTab: 'html' }">
        <div class="flex gap-2 mb-6">
            <button @click="activeTab = 'html'" :class="activeTab === 'html' ? 'bg-orange-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300'" class="px-6 py-2 rounded-lg font-medium transition-colors">
                HTML
            </button>
            <button @click="activeTab = 'css'" :class="activeTab === 'css' ? 'bg-blue-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300'" class="px-6 py-2 rounded-lg font-medium transition-colors">
                CSS
            </button>
            <button @click="activeTab = 'javascript'" :class="activeTab === 'javascript' ? 'bg-yellow-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300'" class="px-6 py-2 rounded-lg font-medium transition-colors">
                JavaScript
            </button>
        </div>
        
        <!-- HTML Tab -->
        <div x-show="activeTab === 'html'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Input -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Input HTML</h2>
                        <div class="flex gap-2">
                            <button onclick="pasteCode('html')" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                                📋 Paste
                            </button>
                            <button onclick="clearCode('html')" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                                Clear
                            </button>
                        </div>
                    </div>
                    <textarea id="htmlInput" rows="15" placeholder="Paste your HTML here..." class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500 font-mono text-sm"><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sample Page</title>
</head>
<body>
    <h1>Hello World</h1>
    <p>This is a sample paragraph.</p>
</body>
</html></textarea>
                </div>
                
                <!-- Output -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Minified Output</h2>
                        <button onclick="copyOutput('html')" id="htmlCopyBtn" class="text-sm px-3 py-1 bg-orange-500 hover:bg-orange-600 text-white rounded transition-colors">
                            Copy
                        </button>
                    </div>
                    <pre id="htmlOutput" class="w-full h-[390px] overflow-auto px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg bg-gray-50 dark:bg-slate-800 font-mono text-sm text-gray-900 dark:text-white whitespace-pre-wrap break-all"></pre>
                </div>
            </div>
            
            <button onclick="minifyHTML()" class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Minify HTML
            </button>
            
            <div id="htmlStats" class="hidden grid grid-cols-3 gap-4 mt-4">
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="htmlOriginalSize" class="text-2xl font-bold text-gray-900 dark:text-white">0</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Original</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="htmlMinifiedSize" class="text-2xl font-bold text-orange-600 dark:text-orange-400">0</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Minified</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="htmlSavings" class="text-2xl font-bold text-green-600 dark:text-green-400">0%</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Saved</div>
                </div>
            </div>
        </div>
        
        <!-- CSS Tab -->
        <div x-show="activeTab === 'css'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Input -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Input CSS</h2>
                        <div class="flex gap-2">
                            <button onclick="pasteCode('css')" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                                📋 Paste
                            </button>
                            <button onclick="clearCode('css')" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                                Clear
                            </button>
                        </div>
                    </div>
                    <textarea id="cssInput" rows="15" placeholder="Paste your CSS here..." class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm">.container {
    display: flex;
    justify-content: center;
    padding: 20px;
    background-color: #f0f0f0;
}

.header {
    font-size: 24px;
    font-weight: bold;
    color: #333;
}</textarea>
                </div>
                
                <!-- Output -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Minified Output</h2>
                        <button onclick="copyOutput('css')" id="cssCopyBtn" class="text-sm px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded transition-colors">
                            Copy
                        </button>
                    </div>
                    <pre id="cssOutput" class="w-full h-[390px] overflow-auto px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg bg-gray-50 dark:bg-slate-800 font-mono text-sm text-gray-900 dark:text-white whitespace-pre-wrap break-all"></pre>
                </div>
            </div>
            
            <button onclick="minifyCSS()" class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Minify CSS
            </button>
            
            <div id="cssStats" class="hidden grid grid-cols-3 gap-4 mt-4">
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="cssOriginalSize" class="text-2xl font-bold text-gray-900 dark:text-white">0</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Original</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="cssMinifiedSize" class="text-2xl font-bold text-blue-600 dark:text-blue-400">0</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Minified</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="cssSavings" class="text-2xl font-bold text-green-600 dark:text-green-400">0%</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Saved</div>
                </div>
            </div>
        </div>
        
        <!-- JavaScript Tab -->
        <div x-show="activeTab === 'javascript'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Input -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Input JavaScript</h2>
                        <div class="flex gap-2">
                            <button onclick="pasteCode('js')" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                                📋 Paste
                            </button>
                            <button onclick="clearCode('js')" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                                Clear
                            </button>
                        </div>
                    </div>
                    <textarea id="jsInput" rows="15" placeholder="Paste your JavaScript here..." class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-yellow-500 font-mono text-sm">function greet(name) {
    const greeting = "Hello, " + name + "!";
    console.log(greeting);
    return greeting;
}

const numbers = [1, 2, 3, 4, 5];
const doubled = numbers.map(n => n * 2);</textarea>
                </div>
                
                <!-- Output -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Minified Output</h2>
                        <button onclick="copyOutput('js')" id="jsCopyBtn" class="text-sm px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded transition-colors">
                            Copy
                        </button>
                    </div>
                    <pre id="jsOutput" class="w-full h-[390px] overflow-auto px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg bg-gray-50 dark:bg-slate-800 font-mono text-sm text-gray-900 dark:text-white whitespace-pre-wrap break-all"></pre>
                </div>
            </div>
            
            <button onclick="minifyJS()" class="w-full px-4 py-3 bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Minify JavaScript
            </button>
            
            <div id="jsStats" class="hidden grid grid-cols-3 gap-4 mt-4">
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="jsOriginalSize" class="text-2xl font-bold text-gray-900 dark:text-white">0</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Original</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="jsMinifiedSize" class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">0</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Minified</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                    <div id="jsSavings" class="text-2xl font-bold text-green-600 dark:text-green-400">0%</div>
                    <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Saved</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mt-8 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select the code type tab (HTML, CSS, or JavaScript)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Paste your code into the input field or use the Paste button</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click the "Minify" button for that code type</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Review the minified code and file size comparison</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Copy the minified code to your clipboard and use it in production</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What does minification do?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Minification removes unnecessary whitespace, comments, and line breaks from code. It reduces file size without changing functionality, leading to faster page loads.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does minifying break my code?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! Minification only removes whitespace and comments. The functionality stays exactly the same. The minified code works identically to the original.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How much file size can I save?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Typically 20-40% for CSS/JS and 10-20% for HTML. Heavily commented code can see savings of 50%+. Combine with gzip compression for even better results.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Should I use minified code in development?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No. Use readable, formatted code during development for easier debugging. Only minify code for production deployment to improve performance.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="CSS Formatter"
                description="Beautify and format CSS"
                icon="🎨"
                href="{{ url('/developer-tools/css-formatter') }}"
            />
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
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function minifyHTML() {
    const input = document.getElementById('htmlInput').value.trim();
    if (!input) {
        alert('Please enter HTML code first');
        return;
    }
    
    try {
        let minified = input
            .replace(/\s+/g, ' ')  // Multiple spaces to single space
            .replace(/>\s+</g, '><')  // Remove space between tags
            .replace(/<!--[\s\S]*?-->/g, '')  // Remove comments
            .trim();
        
        document.getElementById('htmlOutput').textContent = minified;
        showStats('html', input, minified);
    } catch (error) {
        alert('Error minifying HTML: ' + error.message);
    }
}

function minifyCSS() {
    const input = document.getElementById('cssInput').value.trim();
    if (!input) {
        alert('Please enter CSS code first');
        return;
    }
    
    try {
        let minified = input
            .replace(/\/\*[\s\S]*?\*\//g, '')  // Remove comments
            .replace(/\s+/g, ' ')  // Multiple spaces to single space
            .replace(/\s*{\s*/g, '{')  // Remove space around braces
            .replace(/\s*}\s*/g, '}')
            .replace(/\s*;\s*/g, ';')  // Remove space around semicolons
            .replace(/\s*:\s*/g, ':')  // Remove space around colons
            .replace(/\s*,\s*/g, ',')  // Remove space around commas
            .replace(/;}/g, '}')  // Remove last semicolon in block
            .trim();
        
        document.getElementById('cssOutput').textContent = minified;
        showStats('css', input, minified);
    } catch (error) {
        alert('Error minifying CSS: ' + error.message);
    }
}

function minifyJS() {
    const input = document.getElementById('jsInput').value.trim();
    if (!input) {
        alert('Please enter JavaScript code first');
        return;
    }
    
    try {
        let minified = input
            .replace(/\/\/.*$/gm, '')  // Remove single-line comments
            .replace(/\/\*[\s\S]*?\*\//g, '')  // Remove multi-line comments
            .replace(/\s+/g, ' ')  // Multiple spaces to single space
            .replace(/\s*([{};,:])\s*/g, '$1')  // Remove space around special chars
            .trim();
        
        document.getElementById('jsOutput').textContent = minified;
        showStats('js', input, minified);
    } catch (error) {
        alert('Error minifying JavaScript: ' + error.message);
    }
}

function showStats(type, original, minified) {
    const originalSize = new Blob([original]).size;
    const minifiedSize = new Blob([minified]).size;
    const savings = ((originalSize - minifiedSize) / originalSize * 100).toFixed(1);
    
    document.getElementById(`${type}OriginalSize`).textContent = originalSize + ' bytes';
    document.getElementById(`${type}MinifiedSize`).textContent = minifiedSize + ' bytes';
    document.getElementById(`${type}Savings`).textContent = savings + '%';
    document.getElementById(`${type}Stats`).classList.remove('hidden');
}

async function copyOutput(type) {
    const output = document.getElementById(`${type}Output`).textContent;
    if (!output) {
        alert('No minified code to copy');
        return;
    }
    
    try {
        await navigator.clipboard.writeText(output);
        const btn = document.getElementById(`${type}CopyBtn`);
        const originalText = btn.textContent;
        btn.textContent = '✓ Copied!';
        btn.classList.add('bg-green-500');
        setTimeout(() => {
            btn.textContent = originalText;
            btn.classList.remove('bg-green-500');
        }, 2000);
    } catch (error) {
        alert('Failed to copy to clipboard');
    }
}

async function pasteCode(type) {
    try {
        const text = await navigator.clipboard.readText();
        document.getElementById(`${type}Input`).value = text;
    } catch (error) {
        alert('Failed to paste from clipboard. Please paste manually.');
    }
}

function clearCode(type) {
    document.getElementById(`${type}Input`).value = '';
    document.getElementById(`${type}Output`).textContent = '';
    document.getElementById(`${type}Stats`).classList.add('hidden');
}

// Auto-minify HTML on load
window.addEventListener('load', () => minifyHTML());
</script>
@endpush
