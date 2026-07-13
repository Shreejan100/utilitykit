@extends('layouts.app')

@section('title', 'EMI Calculator - Calculate Loan EMI | UtilityKit')
@section('meta_description', 'Free EMI calculator. Calculate your Equated Monthly Installment (EMI) for loans with detailed breakup of principal and interest.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Calculator Tools', 'url' => url('/calculator-tools')],
        ['label' => 'EMI Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">EMI Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate your Equated Monthly Installment (EMI) for home loans, car loans, personal loans and more with detailed breakup.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="emiCalculator()">
            <!-- Input Fields -->
            <div class="space-y-6 mb-6">
                <!-- Loan Amount -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                            Loan Amount
                        </label>
                        <input 
                            type="number"
                            x-model.number="loanAmount"
                            @input="calculateEMI"
                            min="10000"
                            max="100000000"
                            step="10000"
                            class="w-32 px-3 py-1.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-right text-sm font-semibold text-primary-600 dark:text-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="Amount">
                    </div>
                    <input 
                        type="range"
                        x-model.number="loanAmount"
                        @input="calculateEMI"
                        min="100000"
                        max="10000000"
                        step="50000"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>1L</span>
                        <span>1Cr</span>
                    </div>
                </div>
                
                <!-- Interest Rate -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                            Interest Rate (per annum)
                        </label>
                        <span class="text-lg font-semibold text-primary-600 dark:text-primary-400">
                            <span x-text="interestRate.toFixed(1)"></span>%
                        </span>
                    </div>
                    <input 
                        type="range"
                        x-model.number="interestRate"
                        @input="calculateEMI"
                        min="1"
                        max="25"
                        step="0.1"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>1%</span>
                        <span>25%</span>
                    </div>
                </div>
                
                <!-- Loan Tenure -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                            Loan Tenure
                        </label>
                        <span class="text-lg font-semibold text-primary-600 dark:text-primary-400">
                            <span x-text="tenureYears"></span> <span x-text="tenureYears === 1 ? 'Year' : 'Years'"></span>
                        </span>
                    </div>
                    <input 
                        type="range"
                        x-model.number="tenureYears"
                        @input="calculateEMI"
                        min="1"
                        max="30"
                        step="1"
                        class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary-600">
                    <div class="flex justify-between text-xs text-gray-600 dark:text-slate-400 mt-1">
                        <span>1 Year</span>
                        <span>30 Years</span>
                    </div>
                </div>
            </div>
            
            <!-- EMI Result -->
            <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-6 mb-6">
                <div class="text-center">
                    <div class="text-sm font-medium text-primary-800 dark:text-primary-300 mb-2">Monthly EMI</div>
                    <div class="text-4xl font-bold text-primary-700 dark:text-primary-300 mb-1">
                        <span x-text="emi.toLocaleString('en-IN')"></span>
                    </div>
                    <div class="text-xs text-primary-600 dark:text-primary-400">
                        for <span x-text="tenureYears * 12"></span> months
                    </div>
                </div>
            </div>
            
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Principal Amount</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">
                        <span x-text="loanAmount.toLocaleString('en-IN')"></span>
                    </div>
                </div>
                <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Total Interest</div>
                    <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        <span x-text="totalInterest.toLocaleString('en-IN')"></span>
                    </div>
                </div>
                <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Total Amount</div>
                    <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        <span x-text="totalAmount.toLocaleString('en-IN')"></span>
                    </div>
                </div>
            </div>
            
            <!-- Breakup Chart -->
            <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Payment Breakup</h3>
                
                <!-- Visual Bar -->
                <div class="h-8 flex rounded-lg overflow-hidden mb-4">
                    <div 
                        class="bg-primary-500 flex items-center justify-center text-white text-xs font-medium"
                        :style="`width: ${principalPercentage}%`"
                        x-show="principalPercentage > 10">
                        <span x-text="principalPercentage.toFixed(0) + '%'"></span>
                    </div>
                    <div 
                        class="bg-amber-500 flex items-center justify-center text-white text-xs font-medium"
                        :style="`width: ${interestPercentage}%`"
                        x-show="interestPercentage > 10">
                        <span x-text="interestPercentage.toFixed(0) + '%'"></span>
                    </div>
                </div>
                
                <!-- Legend -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-primary-500 rounded"></div>
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">Principal</div>
                            <div class="text-xs text-gray-600 dark:text-slate-400">
                                <span x-text="loanAmount.toLocaleString('en-IN')"></span> (<span x-text="principalPercentage.toFixed(1)"></span>%)
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-amber-500 rounded"></div>
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">Interest</div>
                            <div class="text-xs text-gray-600 dark:text-slate-400">
                                <span x-text="totalInterest.toLocaleString('en-IN')"></span> (<span x-text="interestPercentage.toFixed(1)"></span>%)
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the EMI Calculator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Adjust the loan amount slider to match your desired loan amount (1 Lakh to 1 Crore)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Set the annual interest rate offered by your lender (1% to 25%)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Choose your loan tenure in years (1 to 30 years)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>View your monthly EMI, total interest, and payment breakup instantly</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is EMI?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    EMI stands for Equated Monthly Installment. It's a fixed amount you pay every month to repay your loan, which includes both principal and interest components.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How is EMI calculated?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    EMI = [P × R × (1+R)^N] / [(1+R)^N-1], where P is the principal loan amount, R is the monthly interest rate, and N is the loan tenure in months.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Should I choose a longer or shorter tenure?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Shorter tenure means higher EMI but less total interest paid. Longer tenure means lower EMI but more total interest. Choose based on your monthly budget and financial goals.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I prepay my loan to reduce EMI?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, most lenders allow prepayment. You can either reduce your EMI amount or reduce the loan tenure. Check with your lender about prepayment charges.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Loan Calculator"
                description="Calculate loan details with amortization"
                icon="💰"
                href="{{ url('/calculator-tools/loan-calculator') }}"
            />
            <x-tool-card 
                title="Percentage Calculator"
                description="Calculate percentages easily"
                icon="📊"
                href="{{ url('/calculator-tools/percentage-calculator') }}"
            />
            <x-tool-card 
                title="Age Calculator"
                description="Calculate exact age from birthdate"
                icon="🎂"
                href="{{ url('/calculator-tools/age-calculator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function emiCalculator() {
    return {
        loanAmount: 1000000,
        interestRate: 8.5,
        tenureYears: 10,
        emi: 0,
        totalInterest: 0,
        totalAmount: 0,
        principalPercentage: 0,
        interestPercentage: 0,
        
        init() {
            this.calculateEMI();
        },
        
        calculateEMI() {
            // Convert annual interest rate to monthly and percentage to decimal
            const monthlyRate = (this.interestRate / 12) / 100;
            const tenureMonths = this.tenureYears * 12;
            
            // EMI Formula: [P × R × (1+R)^N] / [(1+R)^N-1]
            if (monthlyRate === 0) {
                this.emi = Math.round(this.loanAmount / tenureMonths);
            } else {
                const numerator = this.loanAmount * monthlyRate * Math.pow(1 + monthlyRate, tenureMonths);
                const denominator = Math.pow(1 + monthlyRate, tenureMonths) - 1;
                this.emi = Math.round(numerator / denominator);
            }
            
            // Calculate totals
            this.totalAmount = Math.round(this.emi * tenureMonths);
            this.totalInterest = Math.round(this.totalAmount - this.loanAmount);
            
            // Calculate percentages
            this.principalPercentage = (this.loanAmount / this.totalAmount) * 100;
            this.interestPercentage = (this.totalInterest / this.totalAmount) * 100;
        }
    }
}
</script>
@endpush
