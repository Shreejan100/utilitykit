@extends('layouts.app')

@section('title', 'CGPA Calculator - Calculate Your Cumulative GPA | UtilityKit')
@section('meta_description', 'Calculate your CGPA with semester-wise grades and credit hours. Supports 10-point and 4-point grading systems. Free and easy to use.')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Student Tools', 'url' => url('/student-tools')],
        ['label' => 'CGPA Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">📊 CGPA Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate your Cumulative Grade Point Average (CGPA) with semester-wise grades and credit hours.
        </p>
    </div>
    
    <!-- Grading System Selector -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Select Grading System</h2>
        <div class="flex gap-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="gradingSystem" value="10" checked onchange="updateGradingSystem()" class="w-4 h-4 text-indigo-600">
                <span class="text-gray-700 dark:text-slate-300">10-Point Scale (India)</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="gradingSystem" value="4" onchange="updateGradingSystem()" class="w-4 h-4 text-indigo-600">
                <span class="text-gray-700 dark:text-slate-300">4-Point Scale (US/UK)</span>
            </label>
        </div>
    </div>
    
    <!-- Semester Input Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Semester Data</h2>
            <button onclick="addSemester()" class="px-4 py-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg transition-colors">
                + Add Semester
            </button>
        </div>
        
        <div id="semestersContainer" class="space-y-6">
            <!-- Semesters will be added here -->
        </div>
    </div>
    
    <!-- Calculate Button -->
    <button onclick="calculateCGPA()" class="w-full px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold text-lg rounded-lg transition-all shadow-md mb-6">
        Calculate CGPA
    </button>
    
    <!-- Results Section -->
    <div id="results" class="hidden bg-gradient-to-br from-indigo-50 to-purple-50 dark:bg-slate-800 border-2 border-indigo-300 dark:border-indigo-700 rounded-lg p-8 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6 text-center">Your CGPA Results</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-6 bg-white dark:bg-slate-900 rounded-lg shadow">
                <div id="cgpaValue" class="text-5xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">0.00</div>
                <div class="text-sm text-gray-600 dark:text-slate-400">CGPA</div>
            </div>
            <div class="text-center p-6 bg-white dark:bg-slate-900 rounded-lg shadow">
                <div id="percentageValue" class="text-5xl font-bold text-purple-600 dark:text-purple-400 mb-2">0%</div>
                <div class="text-sm text-gray-600 dark:text-slate-400">Percentage</div>
            </div>
            <div class="text-center p-6 bg-white dark:bg-slate-900 rounded-lg shadow">
                <div id="totalCredits" class="text-5xl font-bold text-gray-900 dark:text-white mb-2">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400">Total Credits</div>
            </div>
        </div>
        
        <div id="gradeInfo" class="mt-6 text-center">
            <div class="text-lg font-semibold text-gray-900 dark:text-white mb-1" id="gradeLabel">Excellent</div>
            <div class="text-sm text-gray-600 dark:text-slate-400" id="gradeMessage">Keep up the great work!</div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select your grading system (10-point or 4-point scale)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click "Add Semester" to add a new semester</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>For each semester, add subjects with their grades and credit hours</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Calculate CGPA" to see your cumulative grade point average</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>View your CGPA, percentage equivalent, and total credits earned</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is CGPA?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    CGPA stands for Cumulative Grade Point Average. It's the average of grade points obtained in all subjects across all semesters, weighted by credit hours.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How is CGPA calculated?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    CGPA = (Sum of (Grade Point × Credits) for all subjects) ÷ (Total Credits). Each subject's grade point is multiplied by its credit hours, then summed and divided by total credits.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between 10-point and 4-point scales?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    10-point scale (0-10) is common in India and some Asian countries. 4-point scale (0-4.0) is used in US, UK, and many Western universities. Both measure academic performance but use different ranges.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How do I convert CGPA to percentage?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Common formula: Percentage = CGPA × 9.5 (for 10-point) or CGPA × 25 (for 4-point). However, different universities may use different conversion formulas. Check with your institution.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
            <x-tool-card 
                title="GPA Converter"
                description="Convert between scales"
                icon="🔄"
                href="{{ url('/student-tools/gpa-converter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let semesterCount = 0;
let currentGradingSystem = 10;

function updateGradingSystem() {
    currentGradingSystem = parseInt(document.querySelector('input[name="gradingSystem"]:checked').value);
    // Clear existing semesters when changing grading system
    document.getElementById('semestersContainer').innerHTML = '';
    semesterCount = 0;
    document.getElementById('results').classList.add('hidden');
}

function addSemester() {
    semesterCount++;
    const container = document.getElementById('semestersContainer');
    
    const semesterDiv = document.createElement('div');
    semesterDiv.className = 'border border-gray-200 dark:border-dark-border rounded-lg p-6 bg-gray-50 dark:bg-slate-800';
    semesterDiv.id = `semester-${semesterCount}`;
    
    semesterDiv.innerHTML = `
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Semester ${semesterCount}</h3>
            <button onclick="removeSemester(${semesterCount})" class="text-red-500 hover:text-red-700 text-sm">
                Remove
            </button>
        </div>
        <div id="subjects-${semesterCount}" class="space-y-3">
            <!-- Subjects will be added here -->
        </div>
        <button onclick="addSubject(${semesterCount})" class="mt-3 px-4 py-2 bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition-colors text-sm">
            + Add Subject
        </button>
    `;
    
    container.appendChild(semesterDiv);
    addSubject(semesterCount); // Add first subject automatically
}

function removeSemester(semId) {
    const sem = document.getElementById(`semester-${semId}`);
    if (sem) sem.remove();
}

function addSubject(semesterId) {
    const subjectsContainer = document.getElementById(`subjects-${semesterId}`);
    const subjectId = Date.now();
    
    const subjectDiv = document.createElement('div');
    subjectDiv.className = 'grid grid-cols-1 md:grid-cols-3 gap-3 p-3 bg-white dark:bg-slate-900 rounded border border-gray-200 dark:border-dark-border';
    subjectDiv.id = `subject-${subjectId}`;
    
    const maxGrade = currentGradingSystem === 10 ? 10 : 4;
    const step = currentGradingSystem === 10 ? 0.1 : 0.01;
    
    subjectDiv.innerHTML = `
        <input type="text" placeholder="Subject Name" 
               class="px-3 py-2 border border-gray-300 dark:border-dark-border rounded bg-white dark:bg-slate-800 text-gray-900 dark:text-white text-sm">
        <input type="number" placeholder="Grade (0-${maxGrade})" min="0" max="${maxGrade}" step="${step}"
               class="subject-grade px-3 py-2 border border-gray-300 dark:border-dark-border rounded bg-white dark:bg-slate-800 text-gray-900 dark:text-white text-sm"
               data-semester="${semesterId}">
        <div class="flex gap-2">
            <input type="number" placeholder="Credits" min="0" step="1"
                   class="subject-credits flex-1 px-3 py-2 border border-gray-300 dark:border-dark-border rounded bg-white dark:bg-slate-800 text-gray-900 dark:text-white text-sm"
                   data-semester="${semesterId}">
            <button onclick="removeSubject(${subjectId})" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm">
                ×
            </button>
        </div>
    `;
    
    subjectsContainer.appendChild(subjectDiv);
}

function removeSubject(subjectId) {
    const subject = document.getElementById(`subject-${subjectId}`);
    if (subject) subject.remove();
}

function calculateCGPA() {
    const grades = document.querySelectorAll('.subject-grade');
    const credits = document.querySelectorAll('.subject-credits');
    
    if (grades.length === 0) {
        alert('Please add at least one semester with subjects');
        return;
    }
    
    let totalPoints = 0;
    let totalCredits = 0;
    let validSubjects = 0;
    
    for (let i = 0; i < grades.length; i++) {
        const grade = parseFloat(grades[i].value);
        const credit = parseFloat(credits[i].value);
        
        if (!isNaN(grade) && !isNaN(credit) && credit > 0) {
            totalPoints += grade * credit;
            totalCredits += credit;
            validSubjects++;
        }
    }
    
    if (validSubjects === 0 || totalCredits === 0) {
        alert('Please enter valid grades and credits for at least one subject');
        return;
    }
    
    const cgpa = totalPoints / totalCredits;
    const percentage = currentGradingSystem === 10 ? cgpa * 9.5 : cgpa * 25;
    
    // Display results
    document.getElementById('cgpaValue').textContent = cgpa.toFixed(2);
    document.getElementById('percentageValue').textContent = percentage.toFixed(1) + '%';
    document.getElementById('totalCredits').textContent = totalCredits.toFixed(0);
    
    // Grade classification
    let gradeLabel, gradeMessage;
    if (currentGradingSystem === 10) {
        if (cgpa >= 9) {
            gradeLabel = 'Outstanding';
            gradeMessage = 'Excellent performance! Keep it up!';
        } else if (cgpa >= 8) {
            gradeLabel = 'Excellent';
            gradeMessage = 'Great work! You\'re doing very well!';
        } else if (cgpa >= 7) {
            gradeLabel = 'Good';
            gradeMessage = 'Good performance! Keep improving!';
        } else if (cgpa >= 6) {
            gradeLabel = 'Average';
            gradeMessage = 'Fair performance. There\'s room for improvement.';
        } else {
            gradeLabel = 'Below Average';
            gradeMessage = 'Focus on improvement for better results.';
        }
    } else {
        if (cgpa >= 3.7) {
            gradeLabel = 'Outstanding';
            gradeMessage = 'Exceptional performance! Keep it up!';
        } else if (cgpa >= 3.3) {
            gradeLabel = 'Excellent';
            gradeMessage = 'Excellent work! You\'re doing great!';
        } else if (cgpa >= 3.0) {
            gradeLabel = 'Very Good';
            gradeMessage = 'Good performance! Keep improving!';
        } else if (cgpa >= 2.5) {
            gradeLabel = 'Good';
            gradeMessage = 'Fair performance. Keep working hard!';
        } else if (cgpa >= 2.0) {
            gradeLabel = 'Satisfactory';
            gradeMessage = 'Meeting requirements. Room for improvement.';
        } else {
            gradeLabel = 'Below Standard';
            gradeMessage = 'Focus on improvement for better results.';
        }
    }
    
    document.getElementById('gradeLabel').textContent = gradeLabel;
    document.getElementById('gradeMessage').textContent = gradeMessage;
    
    document.getElementById('results').classList.remove('hidden');
    document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Add first semester on load
window.addEventListener('load', () => {
    addSemester();
});
</script>
@endpush
