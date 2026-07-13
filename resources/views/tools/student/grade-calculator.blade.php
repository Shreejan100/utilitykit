@extends('layouts.app')

@section('title', 'Grade Calculator - Calculate Weighted Course Grades | UtilityKit')
@section('meta_description', 'Free grade calculator to calculate weighted course grades. Add assignments, quizzes, exams with weights and calculate your final grade.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Student Tools', 'url' => url('/student-tools')],
        ['label' => 'Grade Calculator']
    ]" />

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">📝</div>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">Grade Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">
            Calculate weighted course grades with assignments, quizzes, midterms, and finals. Get your final grade instantly.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Course Grade Calculator</h2>

        <!-- Components List -->
        <div id="components-container" class="space-y-4 mb-6">
            <!-- Component items will be added here -->
        </div>

        <!-- Add Component Button -->
        <button onclick="addComponent()" class="w-full bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white font-medium py-3 px-6 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg mb-6">
            + Add Component
        </button>

        <!-- Calculate Button -->
        <button onclick="calculateGrade()" class="w-full bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white font-semibold py-4 px-8 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl text-lg">
            Calculate Final Grade
        </button>

        <!-- Result Display -->
        <div id="result" class="hidden mt-6 p-6 bg-gradient-to-br from-indigo-50 to-purple-50 dark:bg-slate-800/50 border-2 border-indigo-200 dark:border-indigo-900 rounded-lg">
            <div class="text-center">
                <div class="text-sm font-medium text-gray-600 dark:text-slate-400 mb-2">Your Final Grade</div>
                <div id="final-grade" class="text-5xl font-bold text-indigo-600 dark:text-indigo-400 mb-3">--</div>
                <div id="letter-grade" class="inline-block px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded-lg text-lg font-semibold mb-4">--</div>
                <div id="grade-status" class="text-sm text-gray-600 dark:text-slate-400">--</div>
            </div>
            
            <!-- Breakdown -->
            <div id="breakdown" class="mt-6 pt-6 border-t border-indigo-200 dark:border-indigo-800">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Grade Breakdown</h3>
                <div id="breakdown-items" class="space-y-2">
                    <!-- Breakdown items will be inserted here -->
                </div>
            </div>
        </div>

        <!-- Quick Presets -->
        <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Quick Presets</h3>
            <div class="flex flex-wrap gap-2">
                <button onclick="loadStandardPreset()" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    📚 Standard Course
                </button>
                <button onclick="loadLabPreset()" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    🔬 Lab Course
                </button>
                <button onclick="loadSeminarPreset()" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    💬 Seminar Course
                </button>
            </div>
        </div>
    </div>

    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span><strong class="text-gray-900 dark:text-white">Add Components:</strong> Click "Add Component" to add assignments, quizzes, exams, etc.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span><strong class="text-gray-900 dark:text-white">Enter Details:</strong> Name each component, enter your score and the weight percentage.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span><strong class="text-gray-900 dark:text-white">Set Max Score:</strong> Enter the maximum possible score for each component (default 100).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span><strong class="text-gray-900 dark:text-white">Verify Weights:</strong> Make sure all weights add up to 100% for accurate results.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span><strong class="text-gray-900 dark:text-white">Calculate:</strong> Click "Calculate Final Grade" to see your weighted grade and letter grade.</span>
            </li>
        </ol>
    </div>

    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8" x-data="{ open: null }">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-3">
            <!-- FAQ 1 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 1 ? null : 1" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">What is a weighted grade?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 1" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    A weighted grade means different components of your course (like assignments, quizzes, exams) contribute different percentages to your final grade. For example, a final exam might be worth 40% while homework is worth 20%.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 2 ? null : 2" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">Do weights need to add up to 100%?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 2" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Yes! For accurate results, all component weights must total exactly 100%. The calculator will show a warning if weights don't add up correctly. If you're missing some assignments, you can calculate with partial weights to see your current grade.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 3 ? null : 3" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">How are letter grades assigned?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 3" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Letter grades are based on standard scale: A (90-100), B (80-89), C (70-79), D (60-69), F (below 60). Some schools use + and - grades (like A-, B+) with slightly different cutoffs. Check your course syllabus for specific grading criteria.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 4 ? null : 4" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">Can I calculate my needed grade for a specific target?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 4" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Yes! Enter your current grades, leave the final exam (or remaining component) score blank, and see what you need to achieve your target grade. The calculator will help you determine the required score on remaining assessments.
                </div>
            </div>
        </div>
    </div>

    <!-- Related Tools -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="📊 CGPA Calculator"
                description="Calculate cumulative GPA across multiple semesters."
                icon="📊"
                href="{{ url('/student-tools/cgpa-calculator') }}"
            />
            <x-tool-card 
                title="🔄 GPA Converter"
                description="Convert between different GPA scales."
                icon="🔄"
                href="{{ url('/student-tools/gpa-converter') }}"
            />
            <x-tool-card 
                title="✅ Attendance Calculator"
                description="Track attendance and calculate skip allowance."
                icon="✅"
                href="{{ url('/student-tools/attendance-calculator') }}"
            />
        </div>
    </div>
</div>

<script>
let componentCount = 0;

// Add a new component
function addComponent() {
    componentCount++;
    const container = document.getElementById('components-container');
    const componentDiv = document.createElement('div');
    componentDiv.className = 'component-item p-4 bg-gray-50 dark:bg-slate-800/30 border border-gray-200 dark:border-dark-border rounded-lg';
    componentDiv.id = `component-${componentCount}`;
    
    componentDiv.innerHTML = `
        <div class="flex flex-wrap gap-3 items-start">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Component Name</label>
                <input type="text" 
                    class="component-name w-full px-3 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" 
                    placeholder="e.g., Midterm Exam"
                    value="Component ${componentCount}">
            </div>
            <div class="w-28">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Score</label>
                <input type="number" 
                    class="component-score w-full px-3 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" 
                    placeholder="85"
                    min="0"
                    step="0.01">
            </div>
            <div class="w-28">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Out Of</label>
                <input type="number" 
                    class="component-max w-full px-3 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" 
                    placeholder="100"
                    value="100"
                    min="0"
                    step="0.01">
            </div>
            <div class="w-28">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Weight (%)</label>
                <input type="number" 
                    class="component-weight w-full px-3 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" 
                    placeholder="30"
                    min="0"
                    max="100"
                    step="0.01">
            </div>
            <div class="flex items-end">
                <button onclick="removeComponent(${componentCount})" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(componentDiv);
}

// Remove a component
function removeComponent(id) {
    const component = document.getElementById(`component-${id}`);
    if (component) {
        component.remove();
    }
}

// Calculate weighted grade
function calculateGrade() {
    const components = document.querySelectorAll('.component-item');
    
    if (components.length === 0) {
        alert('Please add at least one component!');
        return;
    }
    
    let totalWeightedScore = 0;
    let totalWeight = 0;
    let breakdownHTML = '';
    let hasInvalidInput = false;
    
    components.forEach((component, index) => {
        const name = component.querySelector('.component-name').value || `Component ${index + 1}`;
        const score = parseFloat(component.querySelector('.component-score').value);
        const maxScore = parseFloat(component.querySelector('.component-max').value);
        const weight = parseFloat(component.querySelector('.component-weight').value);
        
        if (isNaN(score) || isNaN(maxScore) || isNaN(weight) || maxScore === 0) {
            hasInvalidInput = true;
            return;
        }
        
        const percentage = (score / maxScore) * 100;
        const weightedScore = percentage * (weight / 100);
        
        totalWeightedScore += weightedScore;
        totalWeight += weight;
        
        breakdownHTML += `
            <div class="flex justify-between text-sm">
                <span class="text-gray-700 dark:text-slate-300">
                    ${name} (${weight}%)
                </span>
                <span class="font-medium text-gray-900 dark:text-white">
                    ${score}/${maxScore} = ${percentage.toFixed(1)}% → ${weightedScore.toFixed(2)} points
                </span>
            </div>
        `;
    });
    
    if (hasInvalidInput) {
        alert('Please fill in all fields with valid numbers!');
        return;
    }
    
    if (Math.abs(totalWeight - 100) > 0.01 && components.length > 0) {
        alert(`Warning: Total weight is ${totalWeight.toFixed(1)}%, not 100%. Result may not be accurate.`);
    }
    
    // Calculate final grade
    const finalGrade = totalWeightedScore;
    const letterGrade = getLetterGrade(finalGrade);
    const status = getGradeStatus(finalGrade);
    
    // Display results
    document.getElementById('final-grade').textContent = finalGrade.toFixed(2) + '%';
    document.getElementById('letter-grade').textContent = letterGrade;
    document.getElementById('grade-status').textContent = status;
    document.getElementById('breakdown-items').innerHTML = breakdownHTML;
    
    // Add total weight info
    document.getElementById('breakdown-items').innerHTML += `
        <div class="pt-3 mt-3 border-t border-indigo-200 dark:border-indigo-800 flex justify-between text-sm font-semibold">
            <span class="text-gray-900 dark:text-white">Total Weight</span>
            <span class="text-gray-900 dark:text-white">${totalWeight.toFixed(1)}%</span>
        </div>
    `;
    
    // Show result
    document.getElementById('result').classList.remove('hidden');
    
    // Smooth scroll to result
    setTimeout(() => {
        document.getElementById('result').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }, 100);
}

// Get letter grade
function getLetterGrade(percentage) {
    if (percentage >= 97) return 'A+';
    if (percentage >= 93) return 'A';
    if (percentage >= 90) return 'A-';
    if (percentage >= 87) return 'B+';
    if (percentage >= 83) return 'B';
    if (percentage >= 80) return 'B-';
    if (percentage >= 77) return 'C+';
    if (percentage >= 73) return 'C';
    if (percentage >= 70) return 'C-';
    if (percentage >= 67) return 'D+';
    if (percentage >= 63) return 'D';
    if (percentage >= 60) return 'D-';
    return 'F';
}

// Get grade status message
function getGradeStatus(percentage) {
    if (percentage >= 90) return '🎉 Excellent work! Outstanding grade!';
    if (percentage >= 80) return '👏 Great job! Above average performance!';
    if (percentage >= 70) return '👍 Good work! Solid grade!';
    if (percentage >= 60) return '📚 Passing grade. Consider improvement areas.';
    return '⚠️ Below passing. Focus on improvement strategies.';
}

// Load standard preset
function loadStandardPreset() {
    // Clear existing
    document.getElementById('components-container').innerHTML = '';
    componentCount = 0;
    
    // Add preset components
    const presets = [
        { name: 'Assignments', score: 85, max: 100, weight: 20 },
        { name: 'Quizzes', score: 78, max: 100, weight: 15 },
        { name: 'Midterm Exam', score: 82, max: 100, weight: 25 },
        { name: 'Final Exam', score: 88, max: 100, weight: 30 },
        { name: 'Participation', score: 95, max: 100, weight: 10 }
    ];
    
    presets.forEach(preset => {
        addComponent();
        const lastComponent = document.querySelector(`#component-${componentCount}`);
        lastComponent.querySelector('.component-name').value = preset.name;
        lastComponent.querySelector('.component-score').value = preset.score;
        lastComponent.querySelector('.component-max').value = preset.max;
        lastComponent.querySelector('.component-weight').value = preset.weight;
    });
    
    calculateGrade();
}

// Load lab preset
function loadLabPreset() {
    document.getElementById('components-container').innerHTML = '';
    componentCount = 0;
    
    const presets = [
        { name: 'Lab Reports', score: 90, max: 100, weight: 30 },
        { name: 'Lab Practicals', score: 85, max: 100, weight: 25 },
        { name: 'Lab Exam', score: 82, max: 100, weight: 30 },
        { name: 'Lab Notebook', score: 95, max: 100, weight: 15 }
    ];
    
    presets.forEach(preset => {
        addComponent();
        const lastComponent = document.querySelector(`#component-${componentCount}`);
        lastComponent.querySelector('.component-name').value = preset.name;
        lastComponent.querySelector('.component-score').value = preset.score;
        lastComponent.querySelector('.component-max').value = preset.max;
        lastComponent.querySelector('.component-weight').value = preset.weight;
    });
    
    calculateGrade();
}

// Load seminar preset
function loadSeminarPreset() {
    document.getElementById('components-container').innerHTML = '';
    componentCount = 0;
    
    const presets = [
        { name: 'Presentations', score: 88, max: 100, weight: 40 },
        { name: 'Research Paper', score: 85, max: 100, weight: 35 },
        { name: 'Class Participation', score: 92, max: 100, weight: 15 },
        { name: 'Peer Reviews', score: 90, max: 100, weight: 10 }
    ];
    
    presets.forEach(preset => {
        addComponent();
        const lastComponent = document.querySelector(`#component-${componentCount}`);
        lastComponent.querySelector('.component-name').value = preset.name;
        lastComponent.querySelector('.component-score').value = preset.score;
        lastComponent.querySelector('.component-max').value = preset.max;
        lastComponent.querySelector('.component-weight').value = preset.weight;
    });
    
    calculateGrade();
}

// Initialize with one component on page load
window.addEventListener('DOMContentLoaded', () => {
    addComponent();
});
</script>
@endsection
