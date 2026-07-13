@extends('layouts.app')

@section('title', 'Compound Interest Calculator - Calculate Investment Growth | UtilityKit')
@section('meta_description', 'Free compound interest calculator to calculate investment growth. See how your money grows with compound interest over time.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Finance Tools', 'url' => url('/finance-tools')],
        ['label' => 'Compound Interest Calculator']
    ]" />

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">📈</div>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">Compound Interest Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">
            Calculate how your investments grow with compound interest. The power of compounding makes your money work harder for you.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Calculate Compound Interest</h2>

        <!-- Input Fields -->
        <div class="space-y-6 mb-6">
            <!-- Principal Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Principal Amount - Initial Investment (₹)
                </label>
                <input type="number" id="principal" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-lg" 
                    placeholder="100000"
                    value="100000"
                    min="1000"
                    step="1000"
                    oninput="calculateCompound()">
                <input type="range" id="principal-slider" 
                    class="w-full mt-3" 
                    min="1000" 
                    max="10000000" 
                    step="1000" 
                    value="100000"
                    oninput="document.getElementById('principal').value = this.value; calculateCompound()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>₹1K</span>
                    <span>₹1 Cr</span>
                </div>
            </div>

            <!-- Annual Interest Rate -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Annual Interest Rate (%)
                </label>
                <input type="number" id="rate" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-lg" 
                    placeholder="10"
                    value="10"
                    min="0.1"
                    max="50"
                    step="0.1"
                    oninput="calculateCompound()">
                <input type="range" id="rate-slider" 
                    class="w-full mt-3" 
                    min="0.1" 
                    max="50" 
                    step="0.1" 
                    value="10"
                    oninput="document.getElementById('rate').value = this.value; calculateCompound()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>0.1%</span>
                    <span>50%</span>
                </div>
            </div>

            <!-- Time Period -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Time Period (Years)
                </label>
                <input type="number" id="time" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-lg" 
                    placeholder="5"
                    value="5"
                    min="1"
                    max="50"
                    step="1"
                    oninput="calculateCompound()">
                <input type="range" id="time-slider" 
                    class="w-full mt-3" 
                    min="1" 
                    max="50" 
                    step="1" 
                    value="5"
                    oninput="document.getElementById('time').value = this.value; calculateCompound()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>1 Year</span>
                    <span>50 Years</span>
                </div>
            </div>

            <!-- Compound Frequency -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Compound Frequency
                </label>
                <select id="frequency" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-lg"
                    onchange="calculateCompound()">
                    <option value="1">Annually (Once a year)</option>
                    <option value="2">Semi-Annually (Twice a year)</option>
                    <option value="4">Quarterly (4 times a year)</option>
                    <option value="12" selected>Monthly (12 times a year)</option>
                    <option value="365">Daily (365 times a year)</option>
                </select>
            </div>
        </div>

        <!-- Results Display -->
        <div id="result" class="mt-8 p-6 bg-gradient-to-br from-emerald-50 to-green-50 dark:bg-slate-800/50 border-2 border-emerald-200 dark:border-emerald-900 rounded-lg">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Principal Amount</div>
                    <div id="principal-display" class="text-2xl font-bold text-gray-900 dark:text-white">₹0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Interest Earned</div>
                    <div id="interest-earned" class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">₹0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Total Amount</div>
                    <div id="total-amount" class="text-2xl font-bold text-green-600 dark:text-green-400">₹0</div>
                </div>
            </div>

            <!-- Visual Breakdown -->
            <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Amount Breakdown</h3>
                <div class="relative h-8 bg-gray-200 dark:bg-slate-600 rounded-lg overflow-hidden">
                    <div id="principal-bar" class="absolute h-full bg-blue-500 transition-all duration-500" style="width: 50%"></div>
                    <div id="interest-bar" class="absolute h-full bg-emerald-500 transition-all duration-500" style="width: 50%; left: 50%"></div>
                </div>
                <div class="flex justify-between mt-2 text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-blue-500 rounded"></div>
                        <span class="text-gray-700 dark:text-slate-300">Principal (<span id="principal-percent">50</span>%)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-emerald-500 rounded"></div>
                        <span class="text-gray-700 dark:text-slate-300">Interest (<span id="interest-percent">50</span>%)</span>
                    </div>
                </div>
            </div>

            <!-- Growth Stats -->
            <div class="grid grid-cols-2 gap-3">
                <div class="text-center p-3 bg-gradient-to-r from-emerald-100 to-green-100 dark:from-emerald-900/30 dark:to-green-900/30 rounded-lg">
                    <div class="text-xs text-gray-700 dark:text-slate-300 mb-1">Growth Rate</div>
                    <div id="growth-rate" class="text-lg font-bold text-emerald-700 dark:text-emerald-400">0%</div>
                </div>
                <div class="text-center p-3 bg-gradient-to-r from-green-100 to-teal-100 dark:from-green-900/30 dark:to-teal-900/30 rounded-lg">
                    <div class="text-xs text-gray-700 dark:text-slate-300 mb-1">Effective Rate</div>
                    <div id="effective-rate" class="text-lg font-bold text-green-700 dark:text-green-400">0%</div>
                </div>
            </div>
        </div>

        <!-- Quick Preset Scenarios -->
        <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Quick Scenarios</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                <button onclick="setPreset(50000, 8, 5, 12)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    Fixed Deposit
                </button>
                <button onclick="setPreset(100000, 12, 10, 12)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    Equity Fund
                </button>
                <button onclick="setPreset(500000, 6, 3, 4)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    Debt Fund
                </button>
                <button onclick="setPreset(1000000, 15, 20, 1)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    Long Term
                </button>
            </div>
        </div>
    </div>

    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span><strong class="text-gray-900 dark:text-white">Principal Amount:</strong> Enter your initial investment amount (minimum ₹1,000).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span><strong class="text-gray-900 dark:text-white">Interest Rate:</strong> Set the expected annual interest rate (e.g., 8% for FD, 12% for equity).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span><strong class="text-gray-900 dark:text-white">Time Period:</strong> Choose your investment duration (1 to 50 years).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span><strong class="text-gray-900 dark:text-white">Compound Frequency:</strong> Select how often interest compounds (monthly, quarterly, annually).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span><strong class="text-gray-900 dark:text-white">View Results:</strong> See your total returns, interest earned, and growth rate instantly.</span>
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
                    <span class="font-medium text-gray-900 dark:text-white">What is compound interest?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 1" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Compound interest is interest calculated on both the initial principal and the accumulated interest from previous periods. It's "interest on interest" and makes your money grow faster than simple interest.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 2 ? null : 2" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">How does compound frequency affect returns?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 2" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    More frequent compounding gives slightly higher returns. Daily compounding yields more than monthly, which yields more than annual. However, the difference is usually small unless dealing with large amounts or long periods.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 3 ? null : 3" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">What's the formula for compound interest?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 3" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    The formula is: A = P(1 + r/n)^(nt), where A = final amount, P = principal, r = annual interest rate, n = compound frequency per year, t = time in years. This calculator uses this formula to compute your returns.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 4 ? null : 4" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">Which investments offer compound interest?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 4" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Fixed deposits, recurring deposits, mutual funds (with dividend reinvestment), PPF, EPF, and many other investment products offer compound interest. The compounding frequency varies by product type.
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
                description="Calculate returns on systematic investment plans."
                icon="💰"
                href="{{ url('/finance-tools/sip-calculator') }}"
            />
            <x-tool-card 
                title="💵 Salary Calculator"
                description="Calculate take-home salary after deductions."
                icon="💵"
                href="{{ url('/finance-tools/salary-calculator') }}"
            />
            <x-tool-card 
                title="🏷️ Discount Calculator"
                description="Calculate discounted prices and savings."
                icon="🏷️"
                href="{{ url('/finance-tools/discount-calculator') }}"
            />
        </div>
    </div>
</div>

<script>
// Format currency in Indian style
function formatCurrency(amount) {
    return '₹' + amount.toLocaleString('en-IN', { maximumFractionDigits: 0 });
}

// Calculate compound interest
function calculateCompound() {
    const principal = parseFloat(document.getElementById('principal').value) || 0;
    const rate = parseFloat(document.getElementById('rate').value) || 0;
    const time = parseFloat(document.getElementById('time').value) || 0;
    const frequency = parseInt(document.getElementById('frequency').value) || 12;
    
    if (principal <= 0 || rate <= 0 || time <= 0) {
        return;
    }
    
    // Compound interest formula: A = P(1 + r/n)^(nt)
    const r = rate / 100;
    const n = frequency;
    const t = time;
    
    const amount = principal * Math.pow(1 + r / n, n * t);
    const interest = amount - principal;
    const growthRate = ((amount - principal) / principal * 100).toFixed(1);
    
    // Effective annual rate
    const effectiveRate = (Math.pow(1 + r / n, n) - 1) * 100;
    
    // Update display
    document.getElementById('principal-display').textContent = formatCurrency(principal);
    document.getElementById('interest-earned').textContent = formatCurrency(interest);
    document.getElementById('total-amount').textContent = formatCurrency(amount);
    document.getElementById('growth-rate').textContent = growthRate + '%';
    document.getElementById('effective-rate').textContent = effectiveRate.toFixed(2) + '%';
    
    // Update percentages for visual
    const principalPercent = (principal / amount * 100).toFixed(1);
    const interestPercent = (interest / amount * 100).toFixed(1);
    
    document.getElementById('principal-percent').textContent = principalPercent;
    document.getElementById('interest-percent').textContent = interestPercent;
    
    // Update progress bars
    document.getElementById('principal-bar').style.width = principalPercent + '%';
    document.getElementById('interest-bar').style.width = interestPercent + '%';
    document.getElementById('interest-bar').style.left = principalPercent + '%';
    
    // Sync sliders
    document.getElementById('principal-slider').value = principal;
    document.getElementById('rate-slider').value = rate;
    document.getElementById('time-slider').value = time;
}

// Set preset values
function setPreset(principal, rate, time, frequency) {
    document.getElementById('principal').value = principal;
    document.getElementById('rate').value = rate;
    document.getElementById('time').value = time;
    document.getElementById('frequency').value = frequency;
    calculateCompound();
}

// Calculate on page load
window.addEventListener('DOMContentLoaded', () => {
    calculateCompound();
});
</script>
@endsection
