@extends('layouts.app')

@section('title', 'Salary Calculator - Calculate Take-Home Salary After Tax | UtilityKit')
@section('meta_description', 'Free salary calculator for India. Calculate take-home salary, income tax, PF, and other deductions. Know your CTC vs in-hand salary.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Finance Tools', 'url' => url('/finance-tools')],
        ['label' => 'Salary Calculator']
    ]" />

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">💵</div>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">Salary Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">
            Calculate your take-home salary after income tax, PF, and other deductions. Understand CTC vs in-hand salary breakdown.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Calculate Your Take-Home Salary</h2>

        <!-- Input Fields -->
        <div class="space-y-6 mb-6">
            <!-- Monthly Salary -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Your Monthly Salary (Gross)
                </label>
                <input type="number" id="monthly-salary" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg" 
                    placeholder="50000"
                    value="50000"
                    min="0"
                    step="1000"
                    oninput="calculateSalary()">
                <input type="range" id="salary-slider" 
                    class="w-full mt-3" 
                    min="10000" 
                    max="500000" 
                    step="5000" 
                    value="50000"
                    oninput="document.getElementById('monthly-salary').value = this.value; calculateSalary()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>10,000</span>
                    <span>5,00,000</span>
                </div>
            </div>

            <!-- Deduction Options -->
            <div class="p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-gray-700 rounded-lg">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">⚙️ Customize Deductions</h3>
                
                <div class="space-y-4">
                    <!-- Income Tax Percentage -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Income Tax (%)
                        </label>
                        <input type="number" id="tax-percent" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                            placeholder="10"
                            value="10"
                            min="0"
                            max="50"
                            step="0.5"
                            oninput="calculateSalary()">
                    </div>

                    <!-- PF Percentage -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Provident Fund (%)
                        </label>
                        <input type="number" id="pf-percent" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                            placeholder="12"
                            value="12"
                            min="0"
                            max="20"
                            step="0.5"
                            oninput="calculateSalary()">
                    </div>

                    <!-- Other Deductions Amount -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Other Deductions (Monthly Amount)
                        </label>
                        <input type="number" id="other-deductions" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                            placeholder="200"
                            value="200"
                            min="0"
                            step="100"
                            oninput="calculateSalary()">
                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Professional tax, insurance, etc.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Display -->
        <div id="result" class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 dark:bg-slate-800/50 border-2 border-blue-200 dark:border-blue-900 rounded-lg">
            <!-- Monthly Take-Home (Big Display) -->
            <div class="text-center mb-6 p-6 bg-gradient-to-r from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 rounded-lg border-2 border-green-300 dark:border-green-700">
                <div class="text-sm text-gray-700 dark:text-slate-300 mb-2">💰 Your Monthly Take-Home</div>
                <div id="monthly-takehome" class="text-5xl font-bold text-green-700 dark:text-green-400 mb-2">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400">This is what you get in your bank account</div>
            </div>

            <!-- Simple Breakdown -->
            <div class="bg-white dark:bg-slate-700/50 rounded-lg p-5 space-y-3">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">💸 Where Does Your Money Go?</h3>
                
                <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">💵</span>
                        <span class="text-gray-700 dark:text-slate-300">Your Gross Salary</span>
                    </div>
                    <span id="gross-display" class="font-bold text-gray-900 dark:text-white text-lg">0</span>
                </div>

                <div class="flex justify-between items-center py-2">
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">➖</span>
                        <span class="text-gray-700 dark:text-slate-300">Income Tax</span>
                    </div>
                    <span id="tax-display" class="font-medium text-red-600 dark:text-red-400">0</span>
                </div>

                <div class="flex justify-between items-center py-2">
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">➖</span>
                        <span class="text-gray-700 dark:text-slate-300">PF (Provident Fund)</span>
                    </div>
                    <span id="pf-display" class="font-medium text-red-600 dark:text-red-400">0</span>
                </div>

                <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">➖</span>
                        <span class="text-gray-700 dark:text-slate-300">Other Deductions</span>
                    </div>
                    <span id="other-display" class="font-medium text-red-600 dark:text-red-400">200</span>
                </div>

                <div class="flex justify-between items-center py-3 bg-green-50 dark:bg-green-900/20 rounded-lg px-3 mt-3">
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">✅</span>
                        <span class="font-semibold text-gray-900 dark:text-white">You Take Home</span>
                    </div>
                    <span id="takehome-display" class="font-bold text-green-700 dark:text-green-400 text-xl">0</span>
                </div>
            </div>

            <!-- Annual Summary -->
            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="bg-blue-100 dark:bg-blue-900/30 rounded-lg p-4 text-center">
                    <div class="text-xs text-gray-700 dark:text-slate-300 mb-1">Annual Salary</div>
                    <div id="annual-salary" class="text-lg font-bold text-blue-700 dark:text-blue-400">0</div>
                </div>
                <div class="bg-green-100 dark:bg-green-900/30 rounded-lg p-4 text-center">
                    <div class="text-xs text-gray-700 dark:text-slate-300 mb-1">Annual Take-Home</div>
                    <div id="annual-takehome" class="text-lg font-bold text-green-700 dark:text-green-400">0</div>
                </div>
            </div>
        </div>

        <!-- Quick Salary Presets -->
        <div class="mt-6 p-4 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-gray-700 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Quick Select</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                <button onclick="setPreset(20000)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    20,000/mo
                </button>
                <button onclick="setPreset(40000)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    40,000/mo
                </button>
                <button onclick="setPreset(75000)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    75,000/mo
                </button>
                <button onclick="setPreset(150000)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    1,50,000/mo
                </button>
            </div>
        </div>
    </div>

    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span><strong class="text-gray-900 dark:text-white">Enter CTC:</strong> Input your annual Cost to Company (CTC) in rupees.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span><strong class="text-gray-900 dark:text-white">Choose Tax Regime:</strong> Select Old Regime (with deductions) or New Regime (lower rates, no deductions).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span><strong class="text-gray-900 dark:text-white">Add Deductions:</strong> For Old Regime, enter 80C, 80D, HRA, and other deductions.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span><strong class="text-gray-900 dark:text-white">View Results:</strong> See your monthly and annual take-home salary with complete breakdown.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span><strong class="text-gray-900 dark:text-white">Compare Regimes:</strong> Toggle between Old and New regime to see which is better for you.</span>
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
                    <span class="font-medium text-gray-900 dark:text-white">What is CTC vs in-hand salary?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 1" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    CTC (Cost to Company) is the total amount employer spends on you including benefits. In-hand salary is what you actually receive after deductions like income tax, PF, and professional tax. Typically, in-hand is 60-80% of CTC.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 2 ? null : 2" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">Old vs New tax regime - which is better?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 2" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Old regime is better if you have high deductions (80C investments, HRA, home loan). New regime offers lower tax rates but no deductions. Generally, new regime is better for salaries under 10 LPA with minimal investments.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 3 ? null : 3" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">What deductions are included in calculation?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 3" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Calculator includes: Income tax (based on regime), EPF (12% of basic, capped at 1.8L), and Professional Tax (2,400/year). Standard deduction of 50,000 is automatically applied. Enter additional deductions like 80C, 80D, HRA separately.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 4 ? null : 4" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">Is this calculator accurate for all companies?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 4" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    This gives a close estimate. Actual salary may vary based on company-specific benefits, bonus structure, variable pay, and exact salary components. Use this for planning and negotiation reference. Consult your HR for exact breakdown.
                </div>
            </div>
        </div>
    </div>

    <!-- Related Tools -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="💰 SIP Calculator"
                description="Calculate investment returns on SIP."
                icon="💰"
                href="{{ url('/finance-tools/sip-calculator') }}"
            />
            <x-tool-card 
                title="📈 Compound Interest"
                description="Calculate compound interest growth."
                icon="📈"
                href="{{ url('/finance-tools/compound-interest') }}"
            />
            <x-tool-card 
                title="🏷️ Discount Calculator"
                description="Calculate discounted prices easily."
                icon="🏷️"
                href="{{ url('/finance-tools/discount-calculator') }}"
            />
        </div>
    </div>
</div>

<script>
// Format currency
function formatCurrency(amount) {
    return amount.toLocaleString('en-IN', { maximumFractionDigits: 0 });
}

// Calculate salary
function calculateSalary() {
    const monthlySalary = parseFloat(document.getElementById('monthly-salary').value) || 0;
    const taxPercent = parseFloat(document.getElementById('tax-percent').value) || 0;
    const pfPercent = parseFloat(document.getElementById('pf-percent').value) || 0;
    const otherDeductions = parseFloat(document.getElementById('other-deductions').value) || 0;
    
    if (monthlySalary <= 0) {
        return;
    }
    
    // Annual salary
    const annualSalary = monthlySalary * 12;
    
    // Calculate deductions based on user input
    const monthlyTax = monthlySalary * (taxPercent / 100);
    const monthlyPF = monthlySalary * (pfPercent / 100);
    const monthlyOther = otherDeductions;
    
    // Annual deductions
    const annualTax = monthlyTax * 12;
    const annualPF = monthlyPF * 12;
    const annualOther = monthlyOther * 12;
    
    // Monthly take-home
    const monthlyTakeHome = monthlySalary - monthlyTax - monthlyPF - monthlyOther;
    const annualTakeHome = monthlyTakeHome * 12;
    
    // Update display
    document.getElementById('monthly-takehome').textContent = formatCurrency(monthlyTakeHome);
    document.getElementById('gross-display').textContent = formatCurrency(monthlySalary);
    document.getElementById('tax-display').textContent = formatCurrency(monthlyTax);
    document.getElementById('pf-display').textContent = formatCurrency(monthlyPF);
    document.getElementById('other-display').textContent = formatCurrency(monthlyOther);
    document.getElementById('takehome-display').textContent = formatCurrency(monthlyTakeHome);
    
    document.getElementById('annual-salary').textContent = formatCurrency(annualSalary);
    document.getElementById('annual-takehome').textContent = formatCurrency(annualTakeHome);
    
    // Sync slider
    document.getElementById('salary-slider').value = monthlySalary;
}

// Set preset salary
function setPreset(amount) {
    document.getElementById('monthly-salary').value = amount;
    calculateSalary();
}

// Calculate on page load
window.addEventListener('DOMContentLoaded', () => {
    calculateSalary();
});
</script>
@endsection
