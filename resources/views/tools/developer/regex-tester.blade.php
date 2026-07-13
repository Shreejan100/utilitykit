@extends('layouts.app')

@section('title', 'Regex Tester - Test Regular Expressions Online | UtilityKit')
@section('meta_description', 'Test and debug regular expressions online. Match highlighting, common regex patterns, real-time testing, and detailed match information.')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Developer Tools', 'url' => url('/developer-tools')],
        ['label' => 'Regex Tester']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">🔍 Regex Tester</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Test and debug regular expressions with real-time match highlighting and detailed results.
        </p>
    </div>
    
    <!-- Main Regex Testing Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <!-- Regex Pattern Input -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Regular Expression Pattern</label>
            <div class="relative">
                <span class="absolute left-3 top-3 text-gray-500 dark:text-slate-400 font-mono">/</span>
                <input 
                    type="text" 
                    id="regexPattern"
                    placeholder="Enter your regex pattern..."
                    class="w-full px-4 py-3 pl-8 pr-24 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-mono"
                    value="[a-z]+"
                >
                <span class="absolute right-3 top-3 text-gray-500 dark:text-slate-400 font-mono">/gi</span>
            </div>
        </div>
        
        <!-- Flags -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-3">Flags</label>
            <div class="flex flex-wrap gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="flagG" checked class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                    <span class="text-sm text-gray-700 dark:text-slate-300">
                        <span class="font-mono font-semibold">g</span> - Global (find all matches)
                    </span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="flagI" checked class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                    <span class="text-sm text-gray-700 dark:text-slate-300">
                        <span class="font-mono font-semibold">i</span> - Case insensitive
                    </span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="flagM" class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                    <span class="text-sm text-gray-700 dark:text-slate-300">
                        <span class="font-mono font-semibold">m</span> - Multiline
                    </span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="flagS" class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                    <span class="text-sm text-gray-700 dark:text-slate-300">
                        <span class="font-mono font-semibold">s</span> - Dot all (. matches newline)
                    </span>
                </label>
            </div>
        </div>
        
        <!-- Test String Input -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Test String</label>
            <textarea 
                id="testString"
                rows="6"
                placeholder="Enter or paste text to test against your regex..."
                class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-mono text-sm"
            >The quick brown fox jumps over the lazy dog. Email: test@example.com, Phone: 123-456-7890</textarea>
        </div>
        
        <button onclick="testRegex()" class="w-full px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg transition-all text-lg shadow-md">
            Test Regular Expression
        </button>
    </div>
    
    <!-- Results Section -->
    <div id="resultsSection" class="hidden">
        <!-- Match Results -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Match Results</h2>
            <div id="matchCount" class="mb-4"></div>
            <div id="highlightedText" class="p-4 bg-gray-50 dark:bg-slate-800 rounded-lg border border-gray-200 dark:border-dark-border font-mono text-sm whitespace-pre-wrap break-words"></div>
        </div>
        
        <!-- Match Details -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Match Details</h2>
            <div id="matchDetails"></div>
        </div>
    </div>
    
    <!-- Common Patterns -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Common Regex Patterns</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <button onclick="loadPattern('^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$', 'Email validation')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">Email Address</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$</div>
            </button>
            
            <button onclick="loadPattern('^(https?:\\/\\/)?([\\da-z\\.-]+)\\.([a-z\\.]{2,6})([\\/\\w \\.-]*)*\\/?$', 'URL validation')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">URL</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^(https?://)?([\\da-z\\.-]+)\\.([a-z\\.]{2,6})([/\\w \\.-]*)*/?$</div>
            </button>
            
            <button onclick="loadPattern('^\\+?[1-9]\\d{1,14}$', 'Phone number')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">Phone Number</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^\\+?[1-9]\\d{1,14}$</div>
            </button>
            
            <button onclick="loadPattern('^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[@$!%*?&])[A-Za-z\\d@$!%*?&]{8,}$', 'Strong password')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">Strong Password</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[@$!%*?&])[A-Za-z\\d@$!%*?&]{8,}$</div>
            </button>
            
            <button onclick="loadPattern('^#?([a-f0-9]{6}|[a-f0-9]{3})$', 'Hex color')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">Hex Color Code</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^#?([a-f0-9]{6}|[a-f0-9]{3})$</div>
            </button>
            
            <button onclick="loadPattern('^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$', 'IPv4 address')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">IPv4 Address</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$</div>
            </button>
            
            <button onclick="loadPattern('^\\d{4}[-\\/]\\d{2}[-\\/]\\d{2}$', 'Date YYYY-MM-DD')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">Date (YYYY-MM-DD)</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^\\d{4}[-\\/]\\d{2}[-\\/]\\d{2}$</div>
            </button>
            
            <button onclick="loadPattern('^[a-zA-Z0-9_-]{3,16}$', 'Username')" 
                    class="text-left p-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white mb-1">Username</div>
                <div class="text-xs font-mono text-gray-600 dark:text-slate-400 break-all">^[a-zA-Z0-9_-]{3,16}$</div>
            </button>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter your regular expression pattern in the pattern field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Select the appropriate flags (g, i, m, s) based on your needs</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Enter or paste your test string in the test string area</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Test Regular Expression" to see matches with highlighting</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Or click any common pattern to load it as an example</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What do the regex flags mean?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    <strong>g</strong> (global) finds all matches instead of stopping after the first. <strong>i</strong> (case insensitive) matches regardless of case. <strong>m</strong> (multiline) treats ^ and $ as matching start/end of lines. <strong>s</strong> (dot all) makes . match newline characters.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I match special characters?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Special regex characters like . * + ? [ ] { } ( ) ^ $ | \ need to be escaped with a backslash. For example, to match a literal period, use \. instead of just .
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my data saved or sent to a server?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! All regex testing happens in your browser using JavaScript. Your patterns and test strings never leave your device.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What regex flavor does this use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    This tester uses JavaScript's built-in RegExp engine. It supports ECMAScript regex syntax, which is similar to Perl with some differences.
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
                title="Timestamp Converter"
                description="Convert Unix timestamps"
                icon="⏰"
                href="{{ url('/developer-tools/timestamp-converter') }}"
            />
            <x-tool-card 
                title="Base64 Encoder"
                description="Encode and decode Base64"
                icon="🔤"
                href="{{ url('/security-tools/base64-encoder-decoder') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function getFlags() {
    let flags = '';
    if (document.getElementById('flagG').checked) flags += 'g';
    if (document.getElementById('flagI').checked) flags += 'i';
    if (document.getElementById('flagM').checked) flags += 'm';
    if (document.getElementById('flagS').checked) flags += 's';
    return flags;
}

function testRegex() {
    const pattern = document.getElementById('regexPattern').value;
    const testString = document.getElementById('testString').value;
    const flags = getFlags();
    
    if (!pattern) {
        alert('Please enter a regex pattern');
        return;
    }
    
    if (!testString) {
        alert('Please enter a test string');
        return;
    }
    
    try {
        const regex = new RegExp(pattern, flags);
        const matches = [...testString.matchAll(regex)];
        
        // Show results section
        document.getElementById('resultsSection').classList.remove('hidden');
        
        // Display match count
        const matchCount = matches.length;
        document.getElementById('matchCount').innerHTML = `
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-${matchCount > 0 ? 'green' : 'gray'}-100 dark:bg-${matchCount > 0 ? 'green' : 'gray'}-900/30 text-${matchCount > 0 ? 'green' : 'gray'}-700 dark:text-${matchCount > 0 ? 'green' : 'gray'}-300 rounded-lg font-semibold">
                ${matchCount > 0 ? '✓' : '✗'} ${matchCount} match${matchCount !== 1 ? 'es' : ''} found
            </div>
        `;
        
        // Highlight matches
        if (matchCount > 0) {
            let highlighted = testString;
            let offset = 0;
            
            matches.forEach(match => {
                const start = match.index + offset;
                const end = start + match[0].length;
                const before = highlighted.substring(0, start);
                const matchText = highlighted.substring(start, end);
                const after = highlighted.substring(end);
                
                highlighted = before + '<span class="bg-yellow-200 dark:bg-yellow-600 text-gray-900 dark:text-white font-semibold px-1 rounded">' + matchText + '</span>' + after;
                offset += 108; // Length of span tags
            });
            
            document.getElementById('highlightedText').innerHTML = highlighted;
            
            // Display match details
            let detailsHTML = '<div class="space-y-3">';
            matches.forEach((match, index) => {
                detailsHTML += `
                    <div class="p-4 bg-gray-50 dark:bg-slate-800 rounded-lg border border-gray-200 dark:border-dark-border">
                        <div class="flex items-start justify-between mb-2">
                            <span class="font-semibold text-gray-900 dark:text-white">Match ${index + 1}</span>
                            <span class="text-sm text-gray-600 dark:text-slate-400">Position ${match.index}</span>
                        </div>
                        <div class="font-mono text-sm bg-white dark:bg-slate-900 p-2 rounded border border-gray-200 dark:border-dark-border break-all">
                            "${match[0]}"
                        </div>
                        ${match.length > 1 ? `
                            <div class="mt-2">
                                <div class="text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1">Capture Groups:</div>
                                ${match.slice(1).map((group, i) => `
                                    <div class="text-sm text-gray-600 dark:text-slate-400">
                                        Group ${i + 1}: <span class="font-mono">"${group || '(empty)'}"</span>
                                    </div>
                                `).join('')}
                            </div>
                        ` : ''}
                    </div>
                `;
            });
            detailsHTML += '</div>';
            document.getElementById('matchDetails').innerHTML = detailsHTML;
        } else {
            document.getElementById('highlightedText').textContent = testString;
            document.getElementById('matchDetails').innerHTML = '<p class="text-gray-600 dark:text-slate-400">No matches found. Try adjusting your regex pattern or test string.</p>';
        }
        
        // Scroll to results
        document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        
    } catch (error) {
        alert('Invalid regex pattern: ' + error.message);
    }
}

function loadPattern(pattern, description) {
    document.getElementById('regexPattern').value = pattern;
    
    // Set appropriate test string based on pattern type
    const testStrings = {
        'Email validation': 'Contact us at: support@example.com, sales@company.org, invalid@email',
        'URL validation': 'Visit: https://www.example.com, http://test.io/path, www.site.com',
        'Phone number': 'Call: +1234567890, +91987654321, 1234567890',
        'Strong password': 'Test: Password123!, weakpass, Str0ng!Pass',
        'Hex color': 'Colors: #ff0000, #00FF00, #blue, rgb(255,0,0)',
        'IPv4 address': 'IPs: 192.168.1.1, 255.255.255.0, 256.1.1.1, 10.0.0.1',
        'Date YYYY-MM-DD': 'Dates: 2026-06-26, 2024-12-31, 26/06/2026, 12-31-2024',
        'Username': 'Users: john_doe, user123, ab, this_is_a_very_long_username'
    };
    
    document.getElementById('testString').value = testStrings[description] || 'Enter your test string here';
    
    // Auto-test after loading pattern
    setTimeout(() => testRegex(), 100);
}

// Auto-test on flag change
['flagG', 'flagI', 'flagM', 'flagS'].forEach(id => {
    document.getElementById(id).addEventListener('change', () => {
        if (document.getElementById('regexPattern').value && document.getElementById('testString').value) {
            testRegex();
        }
    });
});

// Auto-test on Enter key
document.getElementById('regexPattern').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') testRegex();
});
document.getElementById('testString').addEventListener('keypress', (e) => {
    if (e.key === 'Enter' && e.ctrlKey) testRegex();
});

// Initial test with default pattern
window.addEventListener('load', () => testRegex());
</script>
@endpush
