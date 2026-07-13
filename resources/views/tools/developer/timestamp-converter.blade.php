@extends('layouts.app')

@section('title', 'Unix Timestamp Converter - Convert Timestamps Online | UtilityKit')
@section('meta_description', 'Convert Unix timestamps to human-readable dates and vice versa. Multiple timezone support, current timestamp, and relative time calculations.')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Developer Tools', 'url' => url('/developer-tools')],
        ['label' => 'Timestamp Converter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">⏰ Unix Timestamp Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert Unix timestamps to human-readable dates and dates to timestamps with timezone support.
        </p>
    </div>
    
    <!-- Current Timestamp -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg shadow-lg p-6 mb-8">
        <div class="text-center">
            <div class="text-sm font-medium mb-2">Current Unix Timestamp</div>
            <div id="currentTimestamp" class="text-4xl font-bold font-mono mb-2">0</div>
            <div id="currentDateTime" class="text-sm opacity-90 mb-4">Loading...</div>
            <button onclick="copyTimestamp()" class="px-4 py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                📋 Copy Current Timestamp
            </button>
        </div>
    </div>
    
    <!-- Conversion Panels -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Timestamp to Date -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Timestamp → Date</h2>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Unix Timestamp</label>
                <input 
                    type="text" 
                    id="timestampInput"
                    placeholder="Enter timestamp (e.g., 1719388800)"
                    class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-mono"
                >
            </div>
            
            <button onclick="convertTimestamp()" class="w-full px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg transition-all mb-4">
                Convert to Date
            </button>
            
            <div id="timestampResult" class="hidden">
                <div class="space-y-3">
                    <div class="p-3 bg-gray-50 dark:bg-slate-800 rounded-lg">
                        <div class="text-xs text-gray-600 dark:text-slate-400 mb-1">Full Date & Time</div>
                        <div id="fullDateTime" class="font-mono text-sm text-gray-900 dark:text-white"></div>
                    </div>
                    <div class="p-3 bg-gray-50 dark:bg-slate-800 rounded-lg">
                        <div class="text-xs text-gray-600 dark:text-slate-400 mb-1">ISO 8601 Format</div>
                        <div id="isoDateTime" class="font-mono text-sm text-gray-900 dark:text-white"></div>
                    </div>
                    <div class="p-3 bg-gray-50 dark:bg-slate-800 rounded-lg">
                        <div class="text-xs text-gray-600 dark:text-slate-400 mb-1">Relative Time</div>
                        <div id="relativeTime" class="font-mono text-sm text-gray-900 dark:text-white"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Date to Timestamp -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Date → Timestamp</h2>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Select Date & Time</label>
                <input 
                    type="datetime-local" 
                    id="dateInput"
                    class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                >
            </div>
            
            <button onclick="convertDate()" class="w-full px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-semibold rounded-lg transition-all mb-4">
                Convert to Timestamp
            </button>
            
            <div id="dateResult" class="hidden">
                <div class="space-y-3">
                    <div class="p-3 bg-gray-50 dark:bg-slate-800 rounded-lg">
                        <div class="text-xs text-gray-600 dark:text-slate-400 mb-1">Unix Timestamp (seconds)</div>
                        <div id="unixSeconds" class="font-mono text-lg font-bold text-gray-900 dark:text-white"></div>
                    </div>
                    <div class="p-3 bg-gray-50 dark:bg-slate-800 rounded-lg">
                        <div class="text-xs text-gray-600 dark:text-slate-400 mb-1">Unix Timestamp (milliseconds)</div>
                        <div id="unixMillis" class="font-mono text-sm text-gray-900 dark:text-white"></div>
                    </div>
                    <button onclick="copyResult()" class="w-full px-4 py-2 bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors">
                        Copy Timestamp
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Timestamps -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Quick Timestamps</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <button onclick="setQuickTimestamp(0)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">Now</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">Current time</div>
            </button>
            
            <button onclick="setQuickTimestamp(-3600)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">1 Hour Ago</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">-3600 seconds</div>
            </button>
            
            <button onclick="setQuickTimestamp(-86400)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">Yesterday</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">-86400 seconds</div>
            </button>
            
            <button onclick="setQuickTimestamp(-604800)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">Last Week</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">-604800 seconds</div>
            </button>
            
            <button onclick="setQuickTimestamp(-2592000)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">30 Days Ago</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">~1 month</div>
            </button>
            
            <button onclick="setQuickTimestamp(3600)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">1 Hour Later</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">+3600 seconds</div>
            </button>
            
            <button onclick="setQuickTimestamp(86400)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">Tomorrow</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">+86400 seconds</div>
            </button>
            
            <button onclick="setQuickTimestamp(604800)" class="p-3 text-left bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg border border-gray-200 dark:border-dark-border transition-colors">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">Next Week</div>
                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">+604800 seconds</div>
            </button>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Use the current timestamp display to get the current Unix timestamp</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter a Unix timestamp to convert it to a human-readable date</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Select a date and time to convert it to a Unix timestamp</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Use quick timestamps for common time offsets like "yesterday" or "next week"</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Copy timestamps and dates to clipboard with one click</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is a Unix timestamp?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    A Unix timestamp is the number of seconds that have elapsed since January 1, 1970 00:00:00 UTC (the Unix epoch). It's commonly used in programming to represent dates and times.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between seconds and milliseconds?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Unix timestamps in seconds are 10 digits (e.g., 1719388800). Timestamps in milliseconds are 13 digits (e.g., 1719388800000). JavaScript uses milliseconds, while many other languages use seconds.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I handle timezones?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Unix timestamps are always in UTC (Coordinated Universal Time). The dates shown are converted to your local browser timezone. This ensures consistency across different time zones.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is the maximum timestamp value?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The maximum 32-bit signed integer timestamp is 2147483647, which represents January 19, 2038 (the "Year 2038 problem"). Modern systems use 64-bit timestamps for much larger dates.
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
// Update current timestamp every second
function updateCurrentTimestamp() {
    const now = Math.floor(Date.now() / 1000);
    document.getElementById('currentTimestamp').textContent = now;
    document.getElementById('currentDateTime').textContent = new Date().toLocaleString();
}

updateCurrentTimestamp();
setInterval(updateCurrentTimestamp, 1000);

function convertTimestamp() {
    const timestamp = parseInt(document.getElementById('timestampInput').value);
    
    if (isNaN(timestamp)) {
        alert('Please enter a valid timestamp');
        return;
    }
    
    // Handle both seconds and milliseconds
    const date = timestamp > 10000000000 ? new Date(timestamp) : new Date(timestamp * 1000);
    
    document.getElementById('fullDateTime').textContent = date.toLocaleString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZoneName: 'short'
    });
    
    document.getElementById('isoDateTime').textContent = date.toISOString();
    document.getElementById('relativeTime').textContent = getRelativeTime(date);
    
    document.getElementById('timestampResult').classList.remove('hidden');
}

function convertDate() {
    const dateInput = document.getElementById('dateInput').value;
    
    if (!dateInput) {
        alert('Please select a date and time');
        return;
    }
    
    const date = new Date(dateInput);
    const timestampSeconds = Math.floor(date.getTime() / 1000);
    const timestampMillis = date.getTime();
    
    document.getElementById('unixSeconds').textContent = timestampSeconds;
    document.getElementById('unixMillis').textContent = timestampMillis;
    
    document.getElementById('dateResult').classList.remove('hidden');
}

function getRelativeTime(date) {
    const now = new Date();
    const diff = now - date;
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    const weeks = Math.floor(days / 7);
    const months = Math.floor(days / 30);
    const years = Math.floor(days / 365);
    
    if (diff < 0) {
        const absDiff = Math.abs(diff);
        const futureSeconds = Math.floor(absDiff / 1000);
        const futureMinutes = Math.floor(futureSeconds / 60);
        const futureHours = Math.floor(futureMinutes / 60);
        const futureDays = Math.floor(futureHours / 24);
        
        if (futureDays > 0) return `in ${futureDays} day${futureDays > 1 ? 's' : ''}`;
        if (futureHours > 0) return `in ${futureHours} hour${futureHours > 1 ? 's' : ''}`;
        if (futureMinutes > 0) return `in ${futureMinutes} minute${futureMinutes > 1 ? 's' : ''}`;
        return `in ${futureSeconds} second${futureSeconds > 1 ? 's' : ''}`;
    }
    
    if (years > 0) return `${years} year${years > 1 ? 's' : ''} ago`;
    if (months > 0) return `${months} month${months > 1 ? 's' : ''} ago`;
    if (weeks > 0) return `${weeks} week${weeks > 1 ? 's' : ''} ago`;
    if (days > 0) return `${days} day${days > 1 ? 's' : ''} ago`;
    if (hours > 0) return `${hours} hour${hours > 1 ? 's' : ''} ago`;
    if (minutes > 0) return `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
    if (seconds > 0) return `${seconds} second${seconds > 1 ? 's' : ''} ago`;
    return 'just now';
}

function setQuickTimestamp(offset) {
    const timestamp = Math.floor(Date.now() / 1000) + offset;
    document.getElementById('timestampInput').value = timestamp;
    convertTimestamp();
}

async function copyTimestamp() {
    const timestamp = document.getElementById('currentTimestamp').textContent;
    try {
        await navigator.clipboard.writeText(timestamp);
        alert('Current timestamp copied to clipboard!');
    } catch (error) {
        alert('Failed to copy timestamp');
    }
}

async function copyResult() {
    const timestamp = document.getElementById('unixSeconds').textContent;
    try {
        await navigator.clipboard.writeText(timestamp);
        alert('Timestamp copied to clipboard!');
    } catch (error) {
        alert('Failed to copy timestamp');
    }
}

// Set current date/time in date input
document.getElementById('dateInput').value = new Date().toISOString().slice(0, 16);

// Allow Enter key
document.getElementById('timestampInput').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') convertTimestamp();
});
</script>
@endpush
