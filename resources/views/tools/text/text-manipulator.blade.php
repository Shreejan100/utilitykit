@extends('layouts.app')

@section('title', 'Text Manipulator - Remove Duplicates, Sort, Reverse | UtilityKit')
@section('meta_description', 'Powerful text manipulation tools: remove duplicate lines, remove extra spaces, sort lines alphabetically, reverse text, and more.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Text Manipulator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">🔧 Text Manipulator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Swiss army knife for text manipulation: sort lines, reverse text, trim spaces, and clean up messy text with 8 powerful operations.
        </p>
    </div>
    
    <!-- Main Tool Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Input Text</label>
            <textarea 
                id="inputText"
                rows="10"
                placeholder="Enter or paste your text here..."
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 resize-none font-mono text-sm"
            ></textarea>
        </div>
        
        <!-- Action Buttons Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
            <button onclick="sortAscending()" class="px-4 py-3 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg transition-colors text-sm">
                Sort A→Z
            </button>
            <button onclick="sortDescending()" class="px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors text-sm">
                Sort Z→A
            </button>
            <button onclick="reverseLines()" class="px-4 py-3 bg-purple-500 hover:bg-purple-600 text-white font-medium rounded-lg transition-colors text-sm">
                Reverse Lines
            </button>
            <button onclick="reverseText()" class="px-4 py-3 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors text-sm">
                Reverse Text
            </button>
            <button onclick="removeExtraSpaces()" class="px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg transition-colors text-sm">
                Remove Extra Spaces
            </button>
            <button onclick="removeEmptyLines()" class="px-4 py-3 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition-colors text-sm">
                Remove Empty Lines
            </button>
            <button onclick="trimLines()" class="px-4 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition-colors text-sm">
                Trim Lines
            </button>
            <button onclick="addLineNumbers()" class="px-4 py-3 bg-indigo-500 hover:bg-indigo-600 text-white font-medium rounded-lg transition-colors text-sm">
                Add Line Numbers
            </button>
        </div>
        
        <!-- Output Section -->
        <div class="mb-4">
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300">Output Text</label>
                <span id="lineCount" class="text-sm text-gray-500 dark:text-slate-400">0 lines</span>
            </div>
            <textarea 
                id="outputText"
                rows="10"
                readonly
                class="w-full px-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white resize-none font-mono text-sm"
                placeholder="Result will appear here..."
            ></textarea>
        </div>
        
        <div class="flex gap-3">
            <button onclick="copyOutput()" class="flex-1 px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                Copy Output
            </button>
            <button onclick="clearAll()" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors">
                Clear All
            </button>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Available Operations</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <h3 class="font-semibold text-green-900 dark:text-green-300 mb-1">Sort Lines</h3>
                <p class="text-sm text-green-700 dark:text-green-400">Sort lines alphabetically (A→Z or Z→A)</p>
            </div>
            <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
                <h3 class="font-semibold text-purple-900 dark:text-purple-300 mb-1">Reverse</h3>
                <p class="text-sm text-purple-700 dark:text-purple-400">Reverse line order or reverse entire text</p>
            </div>
            <div class="p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-lg">
                <h3 class="font-semibold text-orange-900 dark:text-orange-300 mb-1">Remove Extra Spaces</h3>
                <p class="text-sm text-orange-700 dark:text-orange-400">Replace multiple spaces with single space</p>
            </div>
            <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <h3 class="font-semibold text-red-900 dark:text-red-300 mb-1">Remove Empty Lines</h3>
                <p class="text-sm text-red-700 dark:text-red-400">Delete all blank lines from text</p>
            </div>
            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                <h3 class="font-semibold text-yellow-900 dark:text-yellow-300 mb-1">Trim Lines</h3>
                <p class="text-sm text-yellow-700 dark:text-yellow-400">Remove leading/trailing spaces from each line</p>
            </div>
            <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg">
                <h3 class="font-semibold text-indigo-900 dark:text-indigo-300 mb-1">Add Line Numbers</h3>
                <p class="text-sm text-indigo-700 dark:text-indigo-400">Prefix each line with line number</p>
            </div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Paste or type your text in the input box</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click any operation button to manipulate the text</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>View the result in the output box</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Copy the output or perform another operation</span>
            </li>
        </ol>
    </div>
    
    <!-- Use Cases Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Common Use Cases</h2>
        <div class="space-y-3 text-gray-700 dark:text-slate-300">
            <div class="flex items-start gap-3">
                <span class="text-2xl">📋</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Clean Up Lists</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Remove duplicates from contact lists, email lists, or any data list</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">📊</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Organize Data</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Sort names, URLs, or any list alphabetically</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">✍️</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Format Text</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Clean up messy text by removing extra spaces and empty lines</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">💻</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Code & Data Processing</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Format CSV data, clean log files, organize code snippets</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Word Counter"
                description="Count words, characters, and lines"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Case Converter"
                description="Convert text case styles"
                icon="🔠"
                href="{{ url('/text-tools/case-converter') }}"
            />
            <x-tool-card 
                title="Stylish Font Generator"
                description="Create fancy Unicode text"
                icon="✨"
                href="{{ url('/text-tools/stylish-font-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function getInputLines() {
    const text = document.getElementById('inputText').value;
    if (!text.trim()) {
        alert('Please enter some text first!');
        return null;
    }
    return text.split('\n');
}

function setOutput(lines) {
    const output = Array.isArray(lines) ? lines.join('\n') : lines;
    document.getElementById('outputText').value = output;
    updateLineCount();
}

function updateLineCount() {
    const output = document.getElementById('outputText').value;
    const lines = output ? output.split('\n').length : 0;
    document.getElementById('lineCount').textContent = `${lines} line${lines !== 1 ? 's' : ''}`;
}

function sortAscending() {
    const lines = getInputLines();
    if (!lines) return;
    
    const sorted = [...lines].sort((a, b) => a.localeCompare(b));
    setOutput(sorted);
}

function sortDescending() {
    const lines = getInputLines();
    if (!lines) return;
    
    const sorted = [...lines].sort((a, b) => b.localeCompare(a));
    setOutput(sorted);
}

function reverseLines() {
    const lines = getInputLines();
    if (!lines) return;
    
    const reversed = [...lines].reverse();
    setOutput(reversed);
}

function reverseText() {
    const text = document.getElementById('inputText').value;
    if (!text.trim()) {
        alert('Please enter some text first!');
        return;
    }
    
    const reversed = text.split('').reverse().join('');
    setOutput(reversed);
}

function removeExtraSpaces() {
    const text = document.getElementById('inputText').value;
    if (!text.trim()) {
        alert('Please enter some text first!');
        return;
    }
    
    const cleaned = text.replace(/\s+/g, ' ').trim();
    setOutput(cleaned);
}

function removeEmptyLines() {
    const lines = getInputLines();
    if (!lines) return;
    
    const nonEmpty = lines.filter(line => line.trim() !== '');
    setOutput(nonEmpty);
}

function trimLines() {
    const lines = getInputLines();
    if (!lines) return;
    
    const trimmed = lines.map(line => line.trim());
    setOutput(trimmed);
}

function addLineNumbers() {
    const lines = getInputLines();
    if (!lines) return;
    
    const numbered = lines.map((line, index) => `${index + 1}. ${line}`);
    setOutput(numbered);
}

function copyOutput() {
    const output = document.getElementById('outputText').value;
    if (!output) {
        alert('No output to copy! Please perform an operation first.');
        return;
    }
    
    navigator.clipboard.writeText(output).then(() => {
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
    document.getElementById('inputText').value = '';
    document.getElementById('outputText').value = '';
    updateLineCount();
}

// Update line count on page load
document.addEventListener('DOMContentLoaded', updateLineCount);
</script>
@endpush
