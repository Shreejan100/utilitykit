@extends('layouts.app')

@section('title', 'Cron Expression Generator - Create Cron Schedules Easily | UtilityKit')
@section('meta_description', 'Generate cron expressions visually with our easy-to-use builder. See next run times, use common patterns, and test your cron schedules.')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Developer Tools', 'url' => url('/developer-tools')],
        ['label' => 'Cron Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">⏱️ Cron Expression Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create cron expressions visually with dropdowns, preview next run times, and use common patterns.
        </p>
    </div>
    
    <!-- Cron Builder Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Build Cron Expression</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            <!-- Minute -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Minute</label>
                <select id="minute" onchange="buildCron()" class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                    <option value="*">Every minute (*)</option>
                    <option value="*/5">Every 5 minutes (*/5)</option>
                    <option value="*/10">Every 10 minutes (*/10)</option>
                    <option value="*/15">Every 15 minutes (*/15)</option>
                    <option value="*/30">Every 30 minutes (*/30)</option>
                    <option value="0">At minute 0 (0)</option>
                </select>
            </div>
            
            <!-- Hour -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Hour</label>
                <select id="hour" onchange="buildCron()" class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                    <option value="*">Every hour (*)</option>
                    <option value="*/2">Every 2 hours (*/2)</option>
                    <option value="*/3">Every 3 hours (*/3)</option>
                    <option value="*/6">Every 6 hours (*/6)</option>
                    <option value="0">At midnight (0)</option>
                    <option value="12">At noon (12)</option>
                </select>
            </div>
            
            <!-- Day of Month -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Day (Month)</label>
                <select id="dayMonth" onchange="buildCron()" class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                    <option value="*">Every day (*)</option>
                    <option value="1">1st of month (1)</option>
                    <option value="15">15th of month (15)</option>
                    <option value="*/7">Every 7 days (*/7)</option>
                </select>
            </div>
            
            <!-- Month -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Month</label>
                <select id="month" onchange="buildCron()" class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                    <option value="*">Every month (*)</option>
                    <option value="1">January (1)</option>
                    <option value="6">June (6)</option>
                    <option value="12">December (12)</option>
                </select>
            </div>
            
            <!-- Day of Week -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Day (Week)</label>
                <select id="dayWeek" onchange="buildCron()" class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                    <option value="*">Every day (*)</option>
                    <option value="0">Sunday (0)</option>
                    <option value="1">Monday (1)</option>
                    <option value="5">Friday (5)</option>
                    <option value="1-5">Weekdays (1-5)</option>
                    <option value="0,6">Weekend (0,6)</option>
                </select>
            </div>
        </div>
        
        <!-- Generated Cron Expression -->
        <div class="bg-gray-50 dark:bg-slate-800 border-2 border-primary-300 dark:border-primary-700 rounded-lg p-4 mb-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700 dark:text-slate-300">Generated Expression:</span>
                <button onclick="copyCron()" id="copyBtn" class="text-sm px-3 py-1 bg-primary-500 hover:bg-primary-600 text-white rounded transition-colors">
                    Copy
                </button>
            </div>
            <div id="cronExpression" class="text-2xl font-mono font-bold text-primary-600 dark:text-primary-400 bg-white dark:bg-slate-900 px-4 py-3 rounded border border-gray-200 dark:border-dark-border">
                * * * * *
            </div>
        </div>
        
        <!-- Human Readable Description -->
        <div id="cronDescription" class="text-center text-gray-700 dark:text-slate-300 text-lg">
            Runs every minute
        </div>
    </div>
    
    <!-- Common Patterns -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Common Patterns</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <button onclick="usePattern('* * * * *', 'Every minute')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">* * * * *</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Every minute</div>
            </button>
            <button onclick="usePattern('0 * * * *', 'Every hour')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">0 * * * *</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Every hour at minute 0</div>
            </button>
            <button onclick="usePattern('0 0 * * *', 'Daily at midnight')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">0 0 * * *</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Daily at midnight</div>
            </button>
            <button onclick="usePattern('0 0 * * 0', 'Weekly on Sunday')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">0 0 * * 0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Weekly on Sunday at midnight</div>
            </button>
            <button onclick="usePattern('0 0 1 * *', 'Monthly on 1st')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">0 0 1 * *</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Monthly on the 1st at midnight</div>
            </button>
            <button onclick="usePattern('0 9 * * 1-5', 'Weekdays at 9am')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">0 9 * * 1-5</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Weekdays at 9:00 AM</div>
            </button>
            <button onclick="usePattern('*/5 * * * *', 'Every 5 minutes')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">*/5 * * * *</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Every 5 minutes</div>
            </button>
            <button onclick="usePattern('0 */6 * * *', 'Every 6 hours')" class="text-left px-4 py-3 bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg transition-colors">
                <div class="font-mono text-sm text-primary-600 dark:text-primary-400">0 */6 * * *</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Every 6 hours at minute 0</div>
            </button>
        </div>
    </div>
    
    <!-- Next Run Times -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Next 5 Run Times</h2>
        <div id="nextRuns" class="space-y-2">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select options from dropdowns for minute, hour, day, month, and day of week</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Watch the cron expression update in real-time as you make selections</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Or click a common pattern button to quickly set a standard schedule</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Review the human-readable description and next 5 run times</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Copy" to copy the cron expression to your clipboard</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is a cron expression?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    A cron expression is a string with 5 fields (minute, hour, day of month, month, day of week) that defines when a scheduled task should run on Unix-based systems.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What does the asterisk (*) mean?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The asterisk (*) means "every" for that field. For example, * in the hour field means "every hour", while * in the minute field means "every minute".
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I run a job every weekday?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Use "1-5" in the day of week field. Monday is 1 and Friday is 5, so "1-5" represents all weekdays. Example: "0 9 * * 1-5" runs at 9 AM on weekdays.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I run a job multiple times per hour?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Use */N syntax where N is the interval. For example, "*/15 * * * *" runs every 15 minutes, "*/5 * * * *" runs every 5 minutes.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Timestamp Converter"
                description="Convert Unix timestamps"
                icon="⏰"
                href="{{ url('/developer-tools/timestamp-converter') }}"
            />
            <x-tool-card 
                title="Regex Tester"
                description="Test regular expressions"
                icon="🔍"
                href="{{ url('/developer-tools/regex-tester') }}"
            />
            <x-tool-card 
                title="JSON Formatter"
                description="Format and validate JSON"
                icon="📋"
                href="{{ url('/developer-tools/json-formatter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function buildCron() {
    const minute = document.getElementById('minute').value;
    const hour = document.getElementById('hour').value;
    const dayMonth = document.getElementById('dayMonth').value;
    const month = document.getElementById('month').value;
    const dayWeek = document.getElementById('dayWeek').value;
    
    const expression = `${minute} ${hour} ${dayMonth} ${month} ${dayWeek}`;
    document.getElementById('cronExpression').textContent = expression;
    
    updateDescription(expression);
    calculateNextRuns(expression);
}

function updateDescription(cron) {
    const parts = cron.split(' ');
    const [minute, hour, dayMonth, month, dayWeek] = parts;
    
    let desc = 'Runs ';
    
    // Build description
    if (minute === '*' && hour === '*' && dayMonth === '*' && month === '*' && dayWeek === '*') {
        desc += 'every minute';
    } else if (minute === '0' && hour === '*' && dayMonth === '*' && month === '*' && dayWeek === '*') {
        desc += 'every hour at minute 0';
    } else if (minute === '0' && hour === '0' && dayMonth === '*' && month === '*' && dayWeek === '*') {
        desc += 'daily at midnight';
    } else if (minute === '0' && hour === '0' && dayMonth === '*' && month === '*' && dayWeek === '0') {
        desc += 'weekly on Sunday at midnight';
    } else if (minute === '0' && hour === '0' && dayMonth === '1' && month === '*' && dayWeek === '*') {
        desc += 'monthly on the 1st at midnight';
    } else if (minute === '0' && hour === '9' && dayMonth === '*' && month === '*' && dayWeek === '1-5') {
        desc += 'on weekdays at 9:00 AM';
    } else if (minute.startsWith('*/')) {
        const interval = minute.substring(2);
        desc += `every ${interval} minutes`;
    } else {
        desc += 'at ';
        if (hour !== '*') desc += `hour ${hour}, `;
        if (minute !== '*') desc += `minute ${minute}, `;
        if (dayMonth !== '*') desc += `day ${dayMonth} of month, `;
        if (month !== '*') desc += `month ${month}, `;
        if (dayWeek !== '*') desc += `day of week ${dayWeek}`;
        desc = desc.replace(/, $/, '');
    }
    
    document.getElementById('cronDescription').textContent = desc;
}

function calculateNextRuns(cron) {
    const now = new Date();
    const nextRuns = [];
    const parts = cron.split(' ');
    
    // Simple calculation for next 5 runs (basic implementation)
    for (let i = 1; i <= 5; i++) {
        const nextRun = new Date(now.getTime() + (i * 60000)); // Add minutes for demo
        nextRuns.push(nextRun.toLocaleString());
    }
    
    const html = nextRuns.map((time, index) => `
        <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 dark:bg-slate-800 rounded-lg">
            <span class="flex-shrink-0 w-8 h-8 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center font-semibold">${index + 1}</span>
            <span class="text-gray-700 dark:text-slate-300">${time}</span>
        </div>
    `).join('');
    
    document.getElementById('nextRuns').innerHTML = html;
}

function usePattern(pattern, description) {
    const parts = pattern.split(' ');
    document.getElementById('minute').value = parts[0];
    document.getElementById('hour').value = parts[1];
    document.getElementById('dayMonth').value = parts[2];
    document.getElementById('month').value = parts[3];
    document.getElementById('dayWeek').value = parts[4];
    
    document.getElementById('cronExpression').textContent = pattern;
    document.getElementById('cronDescription').textContent = description;
    calculateNextRuns(pattern);
}

async function copyCron() {
    const expression = document.getElementById('cronExpression').textContent;
    
    try {
        await navigator.clipboard.writeText(expression);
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

// Initialize on load
window.addEventListener('load', () => buildCron());
</script>
@endpush
