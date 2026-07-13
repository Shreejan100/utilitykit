@extends('layouts.app')

@section('title', 'Days Between Dates Calculator - Date Difference Tool | UtilityKit')
@section('meta_description', 'Calculate the exact number of days, weeks, and months between two dates. Perfect for semester planning, countdown, and project deadlines.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Student Tools', 'url' => url('/student-tools')],
        ['label' => 'Days Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">📅 Days Between Dates</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate the exact number of days, weeks, and months between two dates for planning and countdowns.
        </p>
    </div>
    
    <!-- Calculator Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Select Dates</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Start Date
                </label>
                <input type="date" id="startDate" 
                       onchange="calculateDifference()"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    End Date
                </label>
                <input type="date" id="endDate" 
                       onchange="calculateDifference()"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>
        
        <button onclick="calculateDifference()" 
                class="w-full px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-lg transition-all shadow-md">
            Calculate Difference
        </button>
    </div>
    
    <!-- Quick Date Buttons -->
    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:bg-slate-800 border border-indigo-200 dark:border-indigo-800 rounded-lg p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <button onclick="setToday()" class="px-4 py-2 bg-white dark:bg-slate-900 hover:bg-gray-50 dark:hover:bg-slate-800 border border-indigo-200 dark:border-indigo-700 rounded-lg text-sm text-gray-700 dark:text-slate-300 transition-colors">
                📅 Today
            </button>
            <button onclick="setTomorrow()" class="px-4 py-2 bg-white dark:bg-slate-900 hover:bg-gray-50 dark:hover:bg-slate-800 border border-indigo-200 dark:border-indigo-700 rounded-lg text-sm text-gray-700 dark:text-slate-300 transition-colors">
                ➡️ Tomorrow
            </button>
            <button onclick="setNextWeek()" class="px-4 py-2 bg-white dark:bg-slate-900 hover:bg-gray-50 dark:hover:bg-slate-800 border border-indigo-200 dark:border-indigo-700 rounded-lg text-sm text-gray-700 dark:text-slate-300 transition-colors">
                📆 Next Week
            </button>
            <button onclick="setNextMonth()" class="px-4 py-2 bg-white dark:bg-slate-900 hover:bg-gray-50 dark:hover:bg-slate-800 border border-indigo-200 dark:border-indigo-700 rounded-lg text-sm text-gray-700 dark:text-slate-300 transition-colors">
                🗓️ Next Month
            </button>
        </div>
    </div>
    
    <!-- Results Section -->
    <div id="results" class="hidden space-y-6 mb-8">
        <!-- Main Result -->
        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:bg-slate-800 border-2 border-indigo-300 dark:border-indigo-700 rounded-lg p-8 text-center">
            <div id="totalDays" class="text-6xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">0</div>
            <div class="text-lg text-gray-700 dark:text-slate-300">Total Days</div>
        </div>
        
        <!-- Breakdown -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 text-center">
                <div id="weeks" class="text-3xl font-bold text-gray-900 dark:text-white mb-1">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400">Weeks</div>
            </div>
            <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 text-center">
                <div id="months" class="text-3xl font-bold text-gray-900 dark:text-white mb-1">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400">Months (approx)</div>
            </div>
            <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 text-center">
                <div id="years" class="text-3xl font-bold text-gray-900 dark:text-white mb-1">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400">Years (approx)</div>
            </div>
        </div>
        
        <!-- Additional Info -->
        <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Date Information</h3>
            <div class="space-y-2 text-sm text-gray-700 dark:text-slate-300">
                <div class="flex justify-between">
                    <span>Start Date:</span>
                    <span id="startDateFormatted" class="font-semibold"></span>
                </div>
                <div class="flex justify-between">
                    <span>End Date:</span>
                    <span id="endDateFormatted" class="font-semibold"></span>
                </div>
                <div class="flex justify-between">
                    <span>Business Days:</span>
                    <span id="businessDays" class="font-semibold"></span>
                </div>
                <div class="flex justify-between">
                    <span>Weekend Days:</span>
                    <span id="weekendDays" class="font-semibold"></span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select the start date using the date picker</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Select the end date (must be after start date)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Or use quick action buttons for common date ranges</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Calculate Difference" to see the results</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>View total days, weeks, months, and business days breakdown</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How are business days calculated?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Business days exclude weekends (Saturday and Sunday). The calculator counts only Monday through Friday between the two dates.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I calculate days until an exam or event?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Use the "Today" quick button to set the start date to today, then select your exam or event date as the end date.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why are months shown as approximate?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Months have different numbers of days (28-31), so we use an average of 30.44 days per month for approximate month calculations.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this account for public holidays?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No, the calculator only excludes weekends from business days. Public holidays vary by country and region, so they're not included in the calculation.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="CGPA Calculator"
                description="Calculate your CGPA"
                icon="📊"
                href="{{ url('/student-tools/cgpa-calculator') }}"
            />
            <x-tool-card 
                title="Attendance Calculator"
                description="Track your attendance"
                icon="✅"
                href="{{ url('/student-tools/attendance-calculator') }}"
            />
            <x-tool-card 
                title="Study Timer"
                description="Pomodoro technique timer"
                icon="⏱️"
                href="{{ url('/student-tools/study-timer') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calculateDifference() {
    const startDate = new Date(document.getElementById('startDate').value);
    const endDate = new Date(document.getElementById('endDate').value);
    
    if (!document.getElementById('startDate').value || !document.getElementById('endDate').value) {
        alert('Please select both dates');
        return;
    }
    
    if (endDate < startDate) {
        alert('End date must be after start date');
        return;
    }
    
    // Calculate total days
    const diffTime = Math.abs(endDate - startDate);
    const totalDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    // Calculate weeks, months, years
    const weeks = Math.floor(totalDays / 7);
    const months = Math.floor(totalDays / 30.44); // Average days per month
    const years = Math.floor(totalDays / 365.25); // Account for leap years
    
    // Calculate business days and weekend days
    let businessDays = 0;
    let weekendDays = 0;
    
    for (let d = new Date(startDate); d <= endDate; d.setDate(d.getDate() + 1)) {
        const dayOfWeek = d.getDay();
        if (dayOfWeek !== 0 && dayOfWeek !== 6) {
            businessDays++;
        } else {
            weekendDays++;
        }
    }
    
    // Display results
    document.getElementById('totalDays').textContent = totalDays.toLocaleString();
    document.getElementById('weeks').textContent = weeks.toLocaleString();
    document.getElementById('months').textContent = months.toLocaleString();
    document.getElementById('years').textContent = years.toLocaleString();
    document.getElementById('businessDays').textContent = businessDays.toLocaleString();
    document.getElementById('weekendDays').textContent = weekendDays.toLocaleString();
    
    // Format dates
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('startDateFormatted').textContent = startDate.toLocaleDateString('en-US', options);
    document.getElementById('endDateFormatted').textContent = endDate.toLocaleDateString('en-US', options);
    
    document.getElementById('results').classList.remove('hidden');
    document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function setToday() {
    const today = new Date();
    document.getElementById('startDate').value = formatDate(today);
    calculateDifference();
}

function setTomorrow() {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    document.getElementById('endDate').value = formatDate(tomorrow);
    if (document.getElementById('startDate').value) {
        calculateDifference();
    }
}

function setNextWeek() {
    const today = new Date();
    const nextWeek = new Date(today);
    nextWeek.setDate(nextWeek.getDate() + 7);
    document.getElementById('endDate').value = formatDate(nextWeek);
    if (document.getElementById('startDate').value) {
        calculateDifference();
    }
}

function setNextMonth() {
    const today = new Date();
    const nextMonth = new Date(today);
    nextMonth.setMonth(nextMonth.getMonth() + 1);
    document.getElementById('endDate').value = formatDate(nextMonth);
    if (document.getElementById('startDate').value) {
        calculateDifference();
    }
}

// Set default dates on load
window.addEventListener('load', () => {
    const today = new Date();
    const future = new Date(today);
    future.setDate(future.getDate() + 30); // 30 days in future
    
    document.getElementById('startDate').value = formatDate(today);
    document.getElementById('endDate').value = formatDate(future);
    calculateDifference();
});
</script>
@endpush
