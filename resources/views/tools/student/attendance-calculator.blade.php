@extends('layouts.app')

@section('title', 'Attendance Calculator - Can I Skip Classes? | UtilityKit')
@section('meta_description', 'Calculate your attendance percentage and find out how many classes you can skip while maintaining 75% attendance. Perfect for college students.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Student Tools', 'url' => url('/student-tools')],
        ['label' => 'Attendance Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">✅ Attendance Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate your attendance percentage and find out how many classes you can skip while maintaining 75% attendance.
        </p>
    </div>
    
    <!-- Calculator Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Enter Your Attendance Data</h2>
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Total Classes Held
                </label>
                <input type="number" id="totalClasses" min="1" value="100" 
                       onchange="calculateAttendance()"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Classes Attended
                </label>
                <input type="number" id="attendedClasses" min="0" value="80" 
                       onchange="calculateAttendance()"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Required Attendance (%)
                </label>
                <input type="number" id="requiredPercentage" min="0" max="100" value="75" 
                       onchange="calculateAttendance()"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Most colleges require 75% attendance</p>
            </div>
        </div>
        
        <button onclick="calculateAttendance()" 
                class="w-full mt-6 px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-lg transition-all shadow-md">
            Calculate Attendance
        </button>
    </div>
    
    <!-- Results Section -->
    <div id="results" class="hidden space-y-6 mb-8">
        <!-- Current Attendance -->
        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:bg-slate-800 border-2 border-indigo-300 dark:border-indigo-700 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Current Attendance</h2>
            <div class="text-center">
                <div id="currentPercentage" class="text-6xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">0%</div>
                <div id="statusBadge" class="inline-block px-4 py-2 rounded-full text-sm font-semibold"></div>
            </div>
        </div>
        
        <!-- Can I Skip? Section -->
        <div id="canSkipSection" class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">😎 Can I Skip Classes?</h2>
            <div id="skipMessage" class="text-lg text-gray-700 dark:text-slate-300 mb-4"></div>
            <div id="skipDetails" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
        </div>
        
        <!-- Need to Attend Section -->
        <div id="needAttendSection" class="hidden bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">📚 Need to Catch Up</h2>
            <div id="needAttendMessage" class="text-lg text-gray-700 dark:text-slate-300 mb-4"></div>
            <div id="needAttendDetails" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter the total number of classes held so far</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter the number of classes you have attended</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Set your required attendance percentage (usually 75%)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Calculate Attendance" to see your current status</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Check how many classes you can skip or need to attend</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why is 75% attendance important?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Most universities and colleges require a minimum of 75% attendance to be eligible for exams. Falling below this threshold may result in academic penalties or being barred from exams.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What if I'm below 75% attendance?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The calculator will show you exactly how many consecutive classes you need to attend to bring your attendance back to 75%. Focus on attending every upcoming class until you meet the requirement.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How many classes can I safely skip?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The calculator tells you the exact number of classes you can skip while still maintaining 75% attendance. However, it's always wise to keep a buffer for unexpected situations or emergencies.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this work for multiple subjects?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Calculate attendance for each subject separately by entering the respective class counts for that particular subject.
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
                title="Grade Calculator"
                description="Calculate weighted grades"
                icon="📝"
                href="{{ url('/student-tools/grade-calculator') }}"
            />
            <x-tool-card 
                title="Days Calculator"
                description="Days between dates"
                icon="📅"
                href="{{ url('/student-tools/days-calculator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calculateAttendance() {
    const total = parseInt(document.getElementById('totalClasses').value);
    const attended = parseInt(document.getElementById('attendedClasses').value);
    const required = parseFloat(document.getElementById('requiredPercentage').value);
    
    if (isNaN(total) || isNaN(attended) || isNaN(required) || total <= 0) {
        alert('Please enter valid numbers');
        return;
    }
    
    if (attended > total) {
        alert('Classes attended cannot be more than total classes');
        return;
    }
    
    // Calculate current percentage
    const currentPercentage = (attended / total) * 100;
    
    // Display current percentage
    document.getElementById('currentPercentage').textContent = currentPercentage.toFixed(2) + '%';
    
    // Status badge
    const statusBadge = document.getElementById('statusBadge');
    if (currentPercentage >= required) {
        statusBadge.className = 'inline-block px-4 py-2 rounded-full text-sm font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400';
        statusBadge.textContent = '✓ Safe';
    } else if (currentPercentage >= required - 5) {
        statusBadge.className = 'inline-block px-4 py-2 rounded-full text-sm font-semibold bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400';
        statusBadge.textContent = '⚠ Warning';
    } else {
        statusBadge.className = 'inline-block px-4 py-2 rounded-full text-sm font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400';
        statusBadge.textContent = '✗ Critical';
    }
    
    // Calculate classes that can be skipped or need to attend
    if (currentPercentage >= required) {
        // Can skip classes
        let canSkip = 0;
        let tempTotal = total;
        let tempAttended = attended;
        
        while (((tempAttended / (tempTotal + 1)) * 100) >= required) {
            canSkip++;
            tempTotal++;
        }
        
        document.getElementById('canSkipSection').classList.remove('hidden');
        document.getElementById('needAttendSection').classList.add('hidden');
        
        if (canSkip > 0) {
            document.getElementById('skipMessage').innerHTML = `😎 <strong>Good news!</strong> You can skip <strong>${canSkip}</strong> ${canSkip === 1 ? 'class' : 'classes'} and still maintain ${required}% attendance.`;
            
            document.getElementById('skipDetails').innerHTML = `
                <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Classes You Can Skip</div>
                    <div class="text-3xl font-bold text-green-600 dark:text-green-400">${canSkip}</div>
                </div>
                <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">After Skipping</div>
                    <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">${((attended / (total + canSkip)) * 100).toFixed(2)}%</div>
                </div>
            `;
        } else {
            document.getElementById('skipMessage').innerHTML = `⚠️ You're at the minimum threshold. Skipping even 1 class will drop you below ${required}% attendance.`;
            document.getElementById('skipDetails').innerHTML = '';
        }
    } else {
        // Need to attend classes
        let needToAttend = 0;
        let tempTotal = total;
        let tempAttended = attended;
        
        while (((tempAttended / tempTotal) * 100) < required) {
            needToAttend++;
            tempTotal++;
            tempAttended++;
        }
        
        document.getElementById('canSkipSection').classList.add('hidden');
        document.getElementById('needAttendSection').classList.remove('hidden');
        
        const finalPercentage = ((tempAttended / tempTotal) * 100).toFixed(2);
        
        document.getElementById('needAttendMessage').innerHTML = `📚 <strong>You need to attend ${needToAttend} consecutive ${needToAttend === 1 ? 'class' : 'classes'}</strong> to reach ${required}% attendance.`;
        
        document.getElementById('needAttendDetails').innerHTML = `
            <div class="p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800">
                <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Must Attend</div>
                <div class="text-3xl font-bold text-red-600 dark:text-red-400">${needToAttend} ${needToAttend === 1 ? 'Class' : 'Classes'}</div>
            </div>
            <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Will Reach</div>
                <div class="text-3xl font-bold text-green-600 dark:text-green-400">${finalPercentage}%</div>
            </div>
        `;
    }
    
    document.getElementById('results').classList.remove('hidden');
    document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Auto-calculate on page load
window.addEventListener('load', () => {
    calculateAttendance();
});
</script>
@endpush
