@extends('layouts.app')

@section('title', 'Student Tools - CGPA, Attendance & Grade Calculators | UtilityKit')
@section('meta_description', 'Free student tools including CGPA calculator, attendance tracker, grade calculator, and more. Essential utilities for students and educators.')

@section('content')
<div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Category Header -->
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">🎓</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Student Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Essential calculators and utilities for students - track CGPA, attendance, grades, and plan your academic journey.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Student Tools']
    ]" />
    
    <!-- Tools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="📊 CGPA Calculator"
            description="Calculate your CGPA with semester-wise grades and credit hours."
            icon="📊"
            href="{{ url('/student-tools/cgpa-calculator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="✅ Attendance Calculator"
            description="Track attendance and find out if you can skip classes while maintaining 75%."
            icon="✅"
            href="{{ url('/student-tools/attendance-calculator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="📝 Grade Calculator"
            description="Calculate weighted grades and final scores for your courses."
            icon="📝"
            href="{{ url('/student-tools/grade-calculator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="🔄 GPA Converter"
            description="Convert between GPA scales - 4.0, 10.0, and percentage."
            icon="🔄"
            href="{{ url('/student-tools/gpa-converter') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="📅 Days Between Dates"
            description="Calculate days between two dates for semester planning."
            icon="📅"
            href="{{ url('/student-tools/days-calculator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="⏱️ Study Timer"
            description="Pomodoro timer to improve focus and productivity."
            icon="⏱️"
            href="{{ url('/student-tools/study-timer') }}"
            badge="New"
        />
    </div>
    
    <!-- Why Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Why Use Our Student Tools?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 dark:text-slate-300">
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Accurate Calculations</h3>
                    <p class="text-sm">Reliable calculators that follow standard academic formulas and grading systems.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Save Time</h3>
                    <p class="text-sm">Quick calculations instead of manual math - get results instantly.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">100% Private</h3>
                    <p class="text-sm">All calculations happen in your browser. Your data never leaves your device.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Mobile Friendly</h3>
                    <p class="text-sm">Calculate on-the-go from your phone, tablet, or computer.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Student Success Tips -->
    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-slate-800 dark:to-slate-800/80 border border-indigo-200 dark:border-slate-700 rounded-lg p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Student Success Tips</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white/50 dark:bg-slate-700/30 rounded-lg p-4 border border-indigo-100 dark:border-slate-600">
                <div class="text-3xl mb-3">📊</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Track Your Progress</h3>
                <p class="text-sm text-gray-600 dark:text-slate-300">
                    Use CGPA calculator after every semester to monitor your academic performance.
                </p>
            </div>
            <div class="bg-white/50 dark:bg-slate-700/30 rounded-lg p-4 border border-indigo-100 dark:border-slate-600">
                <div class="text-3xl mb-3">✅</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Maintain Attendance</h3>
                <p class="text-sm text-gray-600 dark:text-slate-300">
                    Stay above 75% attendance to avoid penalties and maximize learning opportunities.
                </p>
            </div>
            <div class="bg-white/50 dark:bg-slate-700/30 rounded-lg p-4 border border-indigo-100 dark:border-slate-600">
                <div class="text-3xl mb-3">🎯</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Plan Ahead</h3>
                <p class="text-sm text-gray-600 dark:text-slate-300">
                    Calculate target grades needed in upcoming exams to achieve your desired CGPA.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Related Categories -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Explore Other Categories</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ url('/calculator-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-700 transition-all duration-200">
                <div class="text-4xl mb-3">🧮</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 mb-1">Calculator Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Age, BMI, percentage calculators</p>
            </a>
            <a href="{{ url('/text-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-700 transition-all duration-200">
                <div class="text-4xl mb-3">📝</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 mb-1">Text Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Word counter, case converter</p>
            </a>
            <a href="{{ url('/developer-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-700 transition-all duration-200">
                <div class="text-4xl mb-3">💻</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 mb-1">Developer Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Regex, JSON, code formatters</p>
            </a>
            <a href="{{ url('/gaming-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-700 transition-all duration-200">
                <div class="text-4xl mb-3">🎮</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 mb-1">Gaming Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">PUBG, Free Fire name generators</p>
            </a>
        </div>
    </div>
</div>
@endsection
