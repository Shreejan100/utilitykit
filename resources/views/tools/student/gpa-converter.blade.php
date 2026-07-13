@extends('layouts.app')

@section('title', 'GPA Converter - Convert Between GPA Scales | UtilityKit')
@section('meta_description', 'Convert between 4.0 GPA, 10.0 GPA, and percentage scales. Free GPA conversion tool for students applying internationally.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Student Tools', 'url' => url('/student-tools')],
        ['label' => 'GPA Converter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">🔄 GPA Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert between 4.0 GPA, 10.0 GPA, and percentage scales for university applications.
        </p>
    </div>
    
    <!-- Converter Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- 4.0 Scale -->
        <div class="bg-white dark:bg-dark-surface border-2 border-blue-300 dark:border-blue-700 rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">4.0 Scale (US/UK)</h2>
            <label class="block text-sm text-gray-600 dark:text-slate-400 mb-2">GPA (0.0 - 4.0)</label>
            <input type="number" id="gpa4" min="0" max="4" step="0.01" 
                   oninput="convertFrom('4')"
                   class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white text-lg font-semibold focus:ring-2 focus:ring-blue-500">
            <div class="mt-3 text-xs text-gray-500 dark:text-slate-400">
                Common in US, UK universities
            </div>
        </div>
        
        <!-- 10.0 Scale -->
        <div class="bg-white dark:bg-dark-surface border-2 border-indigo-300 dark:border-indigo-700 rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">10.0 Scale (India)</h2>
            <label class="block text-sm text-gray-600 dark:text-slate-400 mb-2">GPA (0.0 - 10.0)</label>
            <input type="number" id="gpa10" min="0" max="10" step="0.01" 
                   oninput="convertFrom('10')"
                   class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white text-lg font-semibold focus:ring-2 focus:ring-indigo-500">
            <div class="mt-3 text-xs text-gray-500 dark:text-slate-400">
                Common in India, Asia
            </div>
        </div>
        
        <!-- Percentage -->
        <div class="bg-white dark:bg-dark-surface border-2 border-purple-300 dark:border-purple-700 rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Percentage</h2>
            <label class="block text-sm text-gray-600 dark:text-slate-400 mb-2">Percentage (0 - 100%)</label>
            <input type="number" id="percentage" min="0" max="100" step="0.1" 
                   oninput="convertFrom('percentage')"
                   class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white text-lg font-semibold focus:ring-2 focus:ring-purple-500">
            <div class="mt-3 text-xs text-gray-500 dark:text-slate-400">
                Universal percentage scale
            </div>
        </div>
    </div>
    
    <!-- Quick Reference Guide -->
    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:bg-slate-800 border border-indigo-200 dark:border-indigo-800 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">📚 Quick Reference Guide</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-indigo-200 dark:border-indigo-700">
                        <th class="text-left py-2 text-gray-900 dark:text-white">Grade</th>
                        <th class="text-center py-2 text-gray-900 dark:text-white">4.0 Scale</th>
                        <th class="text-center py-2 text-gray-900 dark:text-white">10.0 Scale</th>
                        <th class="text-center py-2 text-gray-900 dark:text-white">Percentage</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 dark:text-slate-300">
                    <tr class="border-b border-indigo-100 dark:border-indigo-900">
                        <td class="py-2">Outstanding</td>
                        <td class="text-center">3.7 - 4.0</td>
                        <td class="text-center">9.0 - 10.0</td>
                        <td class="text-center">90% - 100%</td>
                    </tr>
                    <tr class="border-b border-indigo-100 dark:border-indigo-900">
                        <td class="py-2">Excellent</td>
                        <td class="text-center">3.3 - 3.7</td>
                        <td class="text-center">8.0 - 9.0</td>
                        <td class="text-center">80% - 90%</td>
                    </tr>
                    <tr class="border-b border-indigo-100 dark:border-indigo-900">
                        <td class="py-2">Very Good</td>
                        <td class="text-center">3.0 - 3.3</td>
                        <td class="text-center">7.0 - 8.0</td>
                        <td class="text-center">70% - 80%</td>
                    </tr>
                    <tr class="border-b border-indigo-100 dark:border-indigo-900">
                        <td class="py-2">Good</td>
                        <td class="text-center">2.7 - 3.0</td>
                        <td class="text-center">6.0 - 7.0</td>
                        <td class="text-center">60% - 70%</td>
                    </tr>
                    <tr>
                        <td class="py-2">Satisfactory</td>
                        <td class="text-center">2.0 - 2.7</td>
                        <td class="text-center">5.0 - 6.0</td>
                        <td class="text-center">50% - 60%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter your GPA or percentage in any of the three boxes</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>The converter automatically calculates equivalents in other scales</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Use the quick reference guide to understand grade classifications</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Results update in real-time as you type</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Perfect for university applications and transcript evaluations</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are these conversions accurate?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    These are standard conversions used by most universities. However, different institutions may use slightly different formulas. Always check with your target university for their specific conversion requirements.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Which scale should I use for international applications?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    For US/UK universities, use the 4.0 scale. For Indian universities, use the 10.0 scale. Many application forms allow you to specify which grading system you're using, so mention your original scale and converted value.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I convert CGPA to GPA?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! CGPA (Cumulative Grade Point Average) is essentially the same as GPA in most cases. If your CGPA is on a 10-point scale, enter it in the 10.0 scale box. If it's on a 4-point scale, use the 4.0 scale box.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Do universities accept converted GPAs?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Most universities accept converted GPAs, but they may verify using their own conversion tables. For official applications, consider getting your transcripts evaluated by recognized credential evaluation services like WES or ECE.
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
                title="Grade Calculator"
                description="Calculate weighted grades"
                icon="📝"
                href="{{ url('/student-tools/grade-calculator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function convertFrom(source) {
    if (source === '4') {
        const gpa4 = parseFloat(document.getElementById('gpa4').value);
        if (isNaN(gpa4) || gpa4 < 0 || gpa4 > 4) return;
        
        // Convert 4.0 to 10.0 (multiply by 2.5)
        const gpa10 = gpa4 * 2.5;
        document.getElementById('gpa10').value = gpa10.toFixed(2);
        
        // Convert 4.0 to percentage (multiply by 25)
        const percentage = gpa4 * 25;
        document.getElementById('percentage').value = percentage.toFixed(1);
        
    } else if (source === '10') {
        const gpa10 = parseFloat(document.getElementById('gpa10').value);
        if (isNaN(gpa10) || gpa10 < 0 || gpa10 > 10) return;
        
        // Convert 10.0 to 4.0 (divide by 2.5)
        const gpa4 = gpa10 / 2.5;
        document.getElementById('gpa4').value = gpa4.toFixed(2);
        
        // Convert 10.0 to percentage (multiply by 9.5)
        const percentage = gpa10 * 9.5;
        document.getElementById('percentage').value = percentage.toFixed(1);
        
    } else if (source === 'percentage') {
        const percentage = parseFloat(document.getElementById('percentage').value);
        if (isNaN(percentage) || percentage < 0 || percentage > 100) return;
        
        // Convert percentage to 4.0 (divide by 25)
        const gpa4 = percentage / 25;
        document.getElementById('gpa4').value = gpa4.toFixed(2);
        
        // Convert percentage to 10.0 (divide by 9.5)
        const gpa10 = percentage / 9.5;
        document.getElementById('gpa10').value = gpa10.toFixed(2);
    }
}

// Set default value on load
window.addEventListener('load', () => {
    document.getElementById('gpa10').value = '8.50';
    convertFrom('10');
});
</script>
@endpush
