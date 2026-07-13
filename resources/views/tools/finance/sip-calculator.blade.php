@extends('layouts.app')

@section('title', 'SIP Calculator - Calculate Mutual Fund Returns | UtilityKit')
@section('meta_description', 'Free SIP calculator to calculate returns on systematic investment plans. Plan your mutual fund investments with accurate projections.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Finance Tools', 'url' => url('/finance-tools')],
        ['label' => 'SIP Calculator']
    ]" />

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">💰</div>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">SIP Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">
            Calculate returns on your Systematic Investment Plan (SIP). See how your monthly investments can grow with compound interest.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Calculate Your SIP Returns</h2>

        <!-- Input Fields -->
        <div class="space-y-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Monthly Investment Amount
                </label>
                <input type="number" id="monthly-amount" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg" 
                    placeholder="5000"
                    value="5000"
                    min="500"
                    step="500"
                    oninput="calculateSIP()">
                <input type="range" id="amount-slider" 
                    class="w-full mt-3" 
                    min="500" 
                    max="100000" 
                    step="500" 
                    value="5000"
                    oninput="document.getElementById('monthly-amount').value = this.value; calculateSIP()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>500</span>
                    <span>1,00,000</span>
                </div>
            </div>

            <!-- Investment Period -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Investment Period (Years)
                </label>
                <input type="number" id="period-years" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg" 
                    placeholder="10"
                    value="10"
                    min="1"
                    max="40"
                    step="1"
                    oninput="calculateSIP()">
                <input type="range" id="period-slider" 
                    class="w-full mt-3" 
                    min="1" 
                    max="40" 
                    step="1" 
                    value="10"
                    oninput="document.getElementById('period-years').value = this.value; calculateSIP()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>1 Year</span>
                    <span>40 Years</span>
                </div>
            </div>

            <!-- Expected Return Rate -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Expected Annual Return Rate (%)
                </label>
                <input type="number" id="return-rate" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg" 
                    placeholder="12"
                    value="12"
                    min="1"
                    max="30"
                    step="0.5"
                    oninput="calculateSIP()">
                <input type="range" id="rate-slider" 
                    class="w-full mt-3" 
                    min="1" 
                    max="30" 
                    step="0.5" 
                    value="12"
                    oninput="document.getElementById('return-rate').value = this.value; calculateSIP()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>1%</span>
                    <span>30%</span>
                </div>
            </div>
        </div>

        <!-- Results Display -->
        <div id="result" class="mt-8 p-6 bg-gradient-to-br from-green-50 to-emerald-50 dark:bg-slate-800/50 border-2 border-green-200 dark:border-green-900 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Total Investment</div>
                    <div id="invested-amount" class="text-2xl font-bold text-gray-900 dark:text-white">0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Est. Returns</div>
                    <div id="returns-amount" class="text-2xl font-bold text-green-600 dark:text-green-400">0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Total Value</div>
                    <div id="maturity-amount" class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">0</div>
                </div>
            </div>

            <!-- Visual Breakdown -->
            <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Investment Breakdown</h3>
                <div class="relative h-8 bg-gray-200 dark:bg-slate-600 rounded-lg overflow-hidden">
                    <div id="invested-bar" class="absolute h-full bg-blue-500 transition-all duration-500" style="width: 50%"></div>
                    <div id="returns-bar" class="absolute h-full bg-green-500 transition-all duration-500" style="width: 50%; left: 50%"></div>
                </div>
                <div class="flex justify-between mt-2 text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-blue-500 rounded"></div>
                        <span class="text-gray-700 dark:text-slate-300">Invested (<span id="invested-percent">50</span>%)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded"></div>
                        <span class="text-gray-700 dark:text-slate-300">Returns (<span id="returns-percent">50</span>%)</span>
                    </div>
                </div>
            </div>

            <!-- Wealth Gain -->
            <div class="text-center p-4 bg-gradient-to-r from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 rounded-lg">
                <div class="text-sm text-gray-700 dark:text-slate-300 mb-1">💎 Wealth Gained</div>
                <div id="wealth-gain" class="text-3xl font-bold text-green-700 dark:text-green-400">0</div>
                <div id="return-percentage" class="text-sm text-gray-600 dark:text-slate-400 mt-1">0% return on investment</div>
            </div>
        </div>

        <!-- Quick Preset Amounts -->
        <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Quick Presets</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                <button onclick="setPreset(1000, 10, 12)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    1K/10Y
                </button>
                <button onclick="setPreset(5000, 15, 12)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    5K/15Y
                </button>
                <button onclick="setPreset(10000, 20, 15)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    10K/20Y
                </button>
                <button onclick="setPreset(25000, 10, 12)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                    25K/10Y
                </button>
            </div>
        </div>
    </div>

    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span><strong class="text-gray-900 dark:text-white">Enter Monthly Amount:</strong> Input how much you plan to invest every month (minimum 500).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span><strong class="text-gray-900 dark:text-white">Set Time Period:</strong> Choose your investment duration in years (1 to 40 years).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span><strong class="text-gray-900 dark:text-white">Expected Return:</strong> Enter the expected annual return rate (typically 10-15% for equity funds).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span><strong class="text-gray-900 dark:text-white">View Results:</strong> See your total investment, estimated returns, and final maturity amount.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span><strong class="text-gray-900 dark:text-white">Try Presets:</strong> Use quick preset buttons to explore different investment scenarios.</span>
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
                    <span class="font-medium text-gray-900 dark:text-white">What is a SIP?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 1" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    SIP (Systematic Investment Plan) is a method of investing a fixed amount regularly in mutual funds. Instead of investing a lump sum, you invest small amounts monthly, which helps with rupee cost averaging and disciplined investing.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 2 ? null : 2" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">What is a realistic return rate for SIP?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 2" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Historically, equity mutual funds in India have given 12-15% annual returns over long periods (10+ years). Debt funds typically give 6-8%. However, past performance doesn't guarantee future returns. Use conservative estimates for planning.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 3 ? null : 3" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">How is SIP return calculated?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 3" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    SIP returns are calculated using the compound interest formula for each monthly installment. The calculator uses: FV = P × [(1 + r)^n - 1] / r × (1 + r), where P is monthly investment, r is monthly rate, and n is number of months.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 4 ? null : 4" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">Can I stop or modify my SIP?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 4" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Yes! SIPs are flexible. You can pause, stop, increase, or decrease your SIP amount at any time. There's no penalty for stopping a SIP, though staying invested longer generally yields better results due to compounding.
                </div>
            </div>
        </div>
    </div>

    <!-- Related Tools -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="📈 Compound Interest"
                description="Calculate compound interest on investments."
                icon="📈"
                href="{{ url('/finance-tools/compound-interest') }}"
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
    return amount.toLocaleString('en-IN', { maximumFractionDigits: 0 });
}

// Calculate SIP returns
function calculateSIP() {
    const monthlyAmount = parseFloat(document.getElementById('monthly-amount').value) || 0;
    const years = parseFloat(document.getElementById('period-years').value) || 0;
    const annualRate = parseFloat(document.getElementById('return-rate').value) || 0;
    
    if (monthlyAmount <= 0 || years <= 0 || annualRate <= 0) {
        return;
    }
    
    // Calculate values
    const months = years * 12;
    const monthlyRate = annualRate / 12 / 100;
    
    // Total invested
    const totalInvested = monthlyAmount * months;
    
    // Future value using SIP formula
    // FV = P × [(1 + r)^n - 1] / r × (1 + r)
    const futureValue = monthlyAmount * (Math.pow(1 + monthlyRate, months) - 1) / monthlyRate * (1 + monthlyRate);
    
    // Returns
    const totalReturns = futureValue - totalInvested;
    const wealthGain = totalReturns;
    const returnPercentage = (totalReturns / totalInvested * 100).toFixed(1);
    
    // Update display
    document.getElementById('invested-amount').textContent = formatCurrency(totalInvested);
    document.getElementById('returns-amount').textContent = formatCurrency(totalReturns);
    document.getElementById('maturity-amount').textContent = formatCurrency(futureValue);
    document.getElementById('wealth-gain').textContent = formatCurrency(wealthGain);
    document.getElementById('return-percentage').textContent = `${returnPercentage}% return on investment`;
    
    // Update percentages for visual
    const investedPercent = (totalInvested / futureValue * 100).toFixed(1);
    const returnsPercent = (totalReturns / futureValue * 100).toFixed(1);
    
    document.getElementById('invested-percent').textContent = investedPercent;
    document.getElementById('returns-percent').textContent = returnsPercent;
    
    // Update progress bars
    document.getElementById('invested-bar').style.width = investedPercent + '%';
    document.getElementById('returns-bar').style.width = returnsPercent + '%';
    document.getElementById('returns-bar').style.left = investedPercent + '%';
    
    // Sync sliders
    document.getElementById('amount-slider').value = monthlyAmount;
    document.getElementById('period-slider').value = years;
    document.getElementById('rate-slider').value = annualRate;
}

// Set preset values
function setPreset(amount, years, rate) {
    document.getElementById('monthly-amount').value = amount;
    document.getElementById('period-years').value = years;
    document.getElementById('return-rate').value = rate;
    calculateSIP();
}

// Calculate on page load
window.addEventListener('DOMContentLoaded', () => {
    calculateSIP();
});
</script>
@endsection
