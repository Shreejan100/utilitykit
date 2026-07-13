@extends('layouts.app')

@section('title', 'JSON Formatter & Validator - Beautify & Minify JSON Online | UtilityKit')
@section('meta_description', 'Format, validate, beautify, and minify JSON data online. Syntax highlighting, error detection, and tree view for JSON.')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Developer Tools', 'url' => url('/developer-tools')],
        ['label' => 'JSON Formatter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">📋 JSON Formatter & Validator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Format, validate, beautify, and minify JSON data with syntax highlighting and error detection.
        </p>
    </div>
    
    <!-- Main JSON Editor Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Input Panel -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Input JSON</h2>
                <button onclick="pasteFromClipboard()" class="text-sm px-3 py-1 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-slate-300 rounded transition-colors">
                    📋 Paste
                </button>
            </div>
            <textarea 
                id="jsonInput"
                rows="18"
                placeholder='Enter or paste your JSON here...'
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-mono text-sm"
            >{"name":"John Doe","age":30,"email":"john@example.com","address":{"street":"123 Main St","city":"New York","zip":"10001"},"hobbies":["coding","reading","gaming"]}</textarea>
            
            <div id="errorMessage" class="hidden mt-3 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <div class="flex gap-2">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <div class="font-semibold text-red-800 dark:text-red-300">Invalid JSON</div>
                        <div id="errorText" class="text-sm text-red-700 dark:text-red-400 mt-1"></div>
                    </div>
                </div>
            </div>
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
                <pre id="jsonOutput" class="w-full h-[450px] overflow-auto px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg bg-gray-50 dark:bg-slate-800 font-mono text-sm text-gray-900 dark:text-white"></pre>
                <div id="validMessage" class="hidden absolute top-3 right-3 px-3 py-1 bg-green-500 text-white text-sm rounded-lg shadow-lg">
                    ✓ Valid JSON
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <button onclick="formatJSON(2)" class="px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Format (2 spaces)
            </button>
            <button onclick="formatJSON(4)" class="px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Format (4 spaces)
            </button>
            <button onclick="minifyJSON()" class="px-4 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-semibold rounded-lg transition-all shadow-md">
                Minify
            </button>
            <button onclick="clearAll()" class="px-4 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all">
                Clear All
            </button>
        </div>
    </div>
    
    <!-- JSON Info -->
    <div id="jsonInfo" class="hidden bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">JSON Statistics</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statSize" class="text-2xl font-bold text-primary-600 dark:text-primary-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Size (bytes)</div>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statLines" class="text-2xl font-bold text-primary-600 dark:text-primary-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Lines</div>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statKeys" class="text-2xl font-bold text-primary-600 dark:text-primary-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Keys</div>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
                <div id="statDepth" class="text-2xl font-bold text-primary-600 dark:text-primary-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Max Depth</div>
            </div>
        </div>
    </div>
    
    <!-- Sample JSON Templates -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Sample JSON Templates</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <button onclick="loadSample('user')" class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">👤 User Profile</div>
                <div class="text-xs text-gray-600 dark:text-slate-400">Basic user information with nested address</div>
            </button>
            
            <button onclick="loadSample('api')" class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">🌐 API Response</div>
                <div class="text-xs text-gray-600 dark:text-slate-400">Typical REST API response structure</div>
            </button>
            
            <button onclick="loadSample('config')" class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">⚙️ Configuration</div>
                <div class="text-xs text-gray-600 dark:text-slate-400">Application configuration file</div>
            </button>
            
            <button onclick="loadSample('product')" class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">🛍️ Product Data</div>
                <div class="text-xs text-gray-600 dark:text-slate-400">E-commerce product information</div>
            </button>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Paste your JSON data into the input field or use the Paste button</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click "Format" to beautify with 2 or 4 space indentation</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Minify" to compress JSON for production use</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Use the Copy button to copy formatted JSON to clipboard</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>View JSON statistics including size, lines, keys, and depth</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between formatting and minifying?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Formatting (beautifying) adds indentation and line breaks to make JSON human-readable. Minifying removes all unnecessary whitespace to reduce file size for production.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my JSON data stored or sent to a server?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! All JSON processing happens in your browser using JavaScript. Your data never leaves your device and is completely private.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What if my JSON has errors?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The validator will detect errors and show you exactly what's wrong with your JSON syntax, helping you fix it quickly.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the maximum JSON size I can format?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    There's no hard limit, but very large files (several MB) may take longer to process. For optimal performance, we recommend keeping files under 1MB.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Regex Tester"
                description="Test regular expressions"
                icon="🔍"
                href="{{ url('/developer-tools/regex-tester') }}"
            />
            <x-tool-card 
                title="Base64 Encoder"
                description="Encode and decode Base64"
                icon="🔤"
                href="{{ url('/security-tools/base64-encoder-decoder') }}"
            />
            <x-tool-card 
                title="Hash Generator"
                description="Generate MD5, SHA hashes"
                icon="🔐"
                href="{{ url('/security-tools/hash-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const samples = {
    user: {
        "id": 12345,
        "username": "johndoe",
        "email": "john.doe@example.com",
        "firstName": "John",
        "lastName": "Doe",
        "age": 30,
        "isActive": true,
        "address": {
            "street": "123 Main Street",
            "city": "New York",
            "state": "NY",
            "zipCode": "10001",
            "country": "USA"
        },
        "hobbies": ["coding", "reading", "gaming", "traveling"],
        "createdAt": "2024-01-15T10:30:00Z"
    },
    api: {
        "status": "success",
        "code": 200,
        "message": "Data retrieved successfully",
        "data": {
            "users": [
                {"id": 1, "name": "Alice", "role": "admin"},
                {"id": 2, "name": "Bob", "role": "user"},
                {"id": 3, "name": "Charlie", "role": "moderator"}
            ],
            "pagination": {
                "page": 1,
                "perPage": 10,
                "total": 3,
                "totalPages": 1
            }
        },
        "timestamp": "2026-06-26T12:00:00Z"
    },
    config: {
        "app": {
            "name": "MyApplication",
            "version": "1.0.0",
            "environment": "production",
            "debug": false,
            "url": "https://example.com"
        },
        "database": {
            "host": "localhost",
            "port": 3306,
            "name": "mydb",
            "charset": "utf8mb4"
        },
        "cache": {
            "driver": "redis",
            "ttl": 3600
        },
        "features": {
            "enableNotifications": true,
            "enableAnalytics": true,
            "maintenanceMode": false
        }
    },
    product: {
        "id": "PROD-001",
        "name": "Wireless Headphones",
        "brand": "AudioTech",
        "price": 99.99,
        "currency": "USD",
        "inStock": true,
        "quantity": 150,
        "categories": ["Electronics", "Audio", "Accessories"],
        "specifications": {
            "color": "Black",
            "weight": "250g",
            "bluetooth": "5.0",
            "batteryLife": "30 hours"
        },
        "ratings": {
            "average": 4.5,
            "count": 1247
        },
        "images": [
            "https://example.com/image1.jpg",
            "https://example.com/image2.jpg"
        ]
    }
};

function formatJSON(spaces) {
    const input = document.getElementById('jsonInput').value.trim();
    if (!input) {
        alert('Please enter JSON data first');
        return;
    }
    
    try {
        const parsed = JSON.parse(input);
        const formatted = JSON.stringify(parsed, null, spaces);
        document.getElementById('jsonOutput').textContent = formatted;
        showSuccess();
        showStats(formatted, parsed);
    } catch (error) {
        showError(error.message);
    }
}

function minifyJSON() {
    const input = document.getElementById('jsonInput').value.trim();
    if (!input) {
        alert('Please enter JSON data first');
        return;
    }
    
    try {
        const parsed = JSON.parse(input);
        const minified = JSON.stringify(parsed);
        document.getElementById('jsonOutput').textContent = minified;
        showSuccess();
        showStats(minified, parsed);
    } catch (error) {
        showError(error.message);
    }
}

function showError(message) {
    document.getElementById('errorMessage').classList.remove('hidden');
    document.getElementById('errorText').textContent = message;
    document.getElementById('validMessage').classList.add('hidden');
    document.getElementById('jsonInfo').classList.add('hidden');
    document.getElementById('jsonOutput').textContent = '';
}

function showSuccess() {
    document.getElementById('errorMessage').classList.add('hidden');
    const validMsg = document.getElementById('validMessage');
    validMsg.classList.remove('hidden');
    setTimeout(() => validMsg.classList.add('hidden'), 3000);
}

function showStats(formatted, parsed) {
    document.getElementById('jsonInfo').classList.remove('hidden');
    document.getElementById('statSize').textContent = new Blob([formatted]).size;
    document.getElementById('statLines').textContent = formatted.split('\n').length;
    document.getElementById('statKeys').textContent = countKeys(parsed);
    document.getElementById('statDepth').textContent = getMaxDepth(parsed);
}

function countKeys(obj) {
    let count = 0;
    if (typeof obj === 'object' && obj !== null) {
        count += Object.keys(obj).length;
        for (let key in obj) {
            if (typeof obj[key] === 'object') {
                count += countKeys(obj[key]);
            }
        }
    }
    return count;
}

function getMaxDepth(obj, depth = 0) {
    if (typeof obj !== 'object' || obj === null) return depth;
    let maxDepth = depth;
    for (let key in obj) {
        const newDepth = getMaxDepth(obj[key], depth + 1);
        if (newDepth > maxDepth) maxDepth = newDepth;
    }
    return maxDepth;
}

async function copyOutput() {
    const output = document.getElementById('jsonOutput').textContent;
    if (!output) {
        alert('No formatted JSON to copy');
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
        document.getElementById('jsonInput').value = text;
    } catch (error) {
        alert('Failed to paste from clipboard. Please paste manually.');
    }
}

function loadSample(type) {
    const sample = samples[type];
    document.getElementById('jsonInput').value = JSON.stringify(sample);
    formatJSON(2);
}

function clearAll() {
    document.getElementById('jsonInput').value = '';
    document.getElementById('jsonOutput').textContent = '';
    document.getElementById('errorMessage').classList.add('hidden');
    document.getElementById('validMessage').classList.add('hidden');
    document.getElementById('jsonInfo').classList.add('hidden');
}

// Auto-format default JSON on load
window.addEventListener('load', () => formatJSON(2));
</script>
@endpush
