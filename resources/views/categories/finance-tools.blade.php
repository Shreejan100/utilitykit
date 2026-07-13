@extends('layouts.app')

@section('title', 'Finance Tools - SIP, GST & Salary Calculators | UtilityKit')
@section('meta_description', 'Free finance calculators including SIP calculator, compound interest, GST calculator, discount calculator, and salary calculator. Plan your finances better.')

@section('content')
<div class="bg-gradient-to-br from-emerald-50 to-green-50 dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Category Header -->
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">💰</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Finance Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Smart financial calculators for investments, taxes, and salary planning. Make informed money decisions.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Finance Tools']
    ]" />
    
    <!-- Tools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="💰 SIP Calculator"
            description="Calculate returns on systematic investment plans for mutual funds."
            icon="💰"
            href="{{ url('/finance-tools/sip-calculator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="📈 Compound Interest"
            description="Calculate compound interest and investment growth over time."
            icon="📈"
            href="{{ url('/finance-tools/compound-interest') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="🧾 GST Calculator"
            description="Calculate GST inclusive and exclusive prices for Indian businesses."
            icon="🧾"
            href="{{ url('/finance-tools/gst-calculator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="🏷️ Discount Calculator"
            description="Calculate sale prices, discounts, and savings instantly."
            icon="🏷️"
            href="{{ url('/finance-tools/discount-calculator') }}"
            badge="New"
        />
        
        <x-tool-card 
            title="💵 Salary Calculator"
            description="Calculate take-home salary with tax deductions (India)."
            icon="💵"
            href="{{ url('/finance-tools/salary-calculator') }}"
            badge="New"
        />
    </div>
    
    <!-- Why Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Why Use Our Finance Tools?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 dark:text-slate-300">
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Accurate Calculations</h3>
                    <p class="text-sm">Precise financial calculations using standard formulas and current Indian tax rules.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Instant Results</h3>
                    <p class="text-sm">Get immediate calculations without complex spreadsheets or manual math.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">100% Private</h3>
                    <p class="text-sm">All calculations happen in your browser. Your financial data never leaves your device.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Financial Planning</h3>
                    <p class="text-sm">Make informed decisions about investments, savings, and purchases.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Financial Tips -->
    <div class="bg-gradient-to-br from-emerald-50 to-green-50 dark:bg-slate-800/50 border border-emerald-200 dark:border-dark-border rounded-lg p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Smart Money Tips</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <div class="text-3xl mb-3">📊</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Start Early</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Begin investing early to maximize compound interest. Even small amounts grow significantly over time.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">💡</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Stay Consistent</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Regular investments (like SIP) help build wealth through market ups and downs via rupee cost averaging.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">🎯</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Set Clear Goals</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Define your financial goals and timelines. Use our calculators to plan how to reach them.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Related Categories -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Explore Other Categories</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ url('/calculator-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-green-300 dark:hover:border-green-700 transition-all duration-200">
                <div class="text-4xl mb-3">🧮</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 mb-1">Calculator Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Age, BMI, percentage calculators</p>
            </a>
            <a href="{{ url('/student-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-green-300 dark:hover:border-green-700 transition-all duration-200">
                <div class="text-4xl mb-3">🎓</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 mb-1">Student Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">CGPA, attendance, grade calculators</p>
            </a>
            <a href="{{ url('/text-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-green-300 dark:hover:border-green-700 transition-all duration-200">
                <div class="text-4xl mb-3">📝</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 mb-1">Text Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Word counter, case converter</p>
            </a>
            <a href="{{ url('/security-tools') }}" class="group bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-green-300 dark:hover:border-green-700 transition-all duration-200">
                <div class="text-4xl mb-3">🔒</div>
                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 mb-1">Security Tools</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">Password, hash, encryption tools</p>
            </a>
        </div>
    </div>
</div>
@endsection
