@extends('layouts.app')

@section('title', 'Loan Calculator - Calculate Loan Payments | UtilityKit')
@section('meta_description', 'Free loan calculator with amortization schedule. Calculate monthly payments, total interest, and view detailed payment breakdown.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Calculator Tools', 'url' => url('/calculator-tools')],
        ['label' => 'Loan Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Loan Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate your loan payments with detailed amortization schedule. Perfect for planning home loans, car loans, and personal loans.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="loanCalculator()">
            <!-- Input Form -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Loan Amount
                    </label>
                    <input 
                        type="number"
                        x-model.number="loanAmount"
                        @input="calculate"
                        min="1000"
                        step="1000"
                        placeholder="50000"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Annual Interest Rate (%)
                    </label>
                    <input 
                        type="number"
                        x-model.number="interestRate"
                        @input="calculate"
                        min="0.1"
                        max="30"
                        step="0.1"
                        placeholder="5.5"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Loan Term (Years)
                    </label>
                    <input 
                        type="number"
                        x-model.number="loanTermYears"
                        @input="calculate"
                        min="1"
                        max="40"
                        step="1"
                        placeholder="15"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Start Date (Optional)
                    </label>
                    <input 
                        type="month"
                        x-model="startDate"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
            </div>
            
            <!-- Calculate Button -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="calculate"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    Calculate
                </button>
                <button 
                    @click="reset"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Reset
                </button>
            </div>
            
            <!-- Results -->
            <div x-show="calculated" x-cloak>
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                        <div class="text-sm text-primary-800 dark:text-primary-300 mb-1">Monthly Payment</div>
                        <div class="text-3xl font-bold text-primary-700 dark:text-primary-300">
                            <span x-text="monthlyPayment.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
                        <div class="text-sm text-amber-800 dark:text-amber-300 mb-1">Total Interest</div>
                        <div class="text-3xl font-bold text-amber-700 dark:text-amber-300">
                            <span x-text="totalInterest.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-4">
                        <div class="text-sm text-emerald-800 dark:text-emerald-300 mb-1">Total Payment</div>
                        <div class="text-3xl font-bold text-emerald-700 dark:text-emerald-300">
                            <span x-text="totalPayment.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Loan Summary -->
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Loan Summary</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-slate-400">Principal Amount:</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><span x-text="loanAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-slate-400">Total Interest Paid:</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><span x-text="totalInterest.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-slate-400">Total Amount Paid:</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><span x-text="totalPayment.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-slate-400">Number of Payments:</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><span x-text="numberOfPayments"></span> months</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-slate-400">Interest as % of Principal:</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><span x-text="interestPercentage.toFixed(2)"></span>%</span>
                        </div>
                    </div>
                </div>
                
                <!-- Amortization Schedule -->
                <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Amortization Schedule</h3>
                        <button 
                            @click="showFullSchedule = !showFullSchedule"
                            class="text-sm text-primary-600 dark:text-primary-400 hover:underline">
                            <span x-text="showFullSchedule ? 'Show Less' : 'Show All'"></span>
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-slate-800">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-900 dark:text-white">Month</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Payment</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Principal</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Interest</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Balance</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-dark-border">
                                <template x-for="(payment, index) in displayedSchedule" :key="index">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50">
                                        <td class="px-4 py-3 text-gray-900 dark:text-white" x-text="payment.month"></td>
                                        <td class="px-4 py-3 text-right text-gray-900 dark:text-white"><span x-text="payment.payment.toFixed(2)"></span></td>
                                        <td class="px-4 py-3 text-right text-gray-900 dark:text-white"><span x-text="payment.principal.toFixed(2)"></span></td>
                                        <td class="px-4 py-3 text-right text-amber-600 dark:text-amber-400"><span x-text="payment.interest.toFixed(2)"></span></td>
                                        <td class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white"><span x-text="payment.balance.toFixed(2)"></span></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Loan Calculator</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter your loan amount</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Input the annual interest rate (e.g., 5.5 for 5.5%)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Specify the loan term in years</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Calculate" to view your monthly payment and amortization schedule</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is an amortization schedule?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    An amortization schedule is a table showing each loan payment broken down into principal and interest. It shows how your loan balance decreases over time.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How is monthly payment calculated?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Monthly payment is calculated using the formula: M = P[r(1+r)^n]/[(1+r)^n-1], where P is principal, r is monthly interest rate, and n is number of payments.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why does more interest get paid early in the loan?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Interest is calculated on the remaining balance. Early in the loan, the balance is higher, so more interest accrues. As you pay down principal, interest decreases.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Should I make extra payments?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Extra payments directly reduce principal, which can significantly reduce total interest paid and shorten the loan term. Check if your lender charges prepayment penalties.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="EMI Calculator"
                description="Calculate EMI for loans"
                icon="💳"
                href="{{ url('/calculator-tools/emi-calculator') }}"
            />
            <x-tool-card 
                title="Percentage Calculator"
                description="Calculate percentages easily"
                icon="📊"
                href="{{ url('/calculator-tools/percentage-calculator') }}"
            />
            <x-tool-card 
                title="BMI Calculator"
                description="Calculate Body Mass Index"
                icon="⚖️"
                href="{{ url('/calculator-tools/bmi-calculator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function loanCalculator() {
    return {
        loanAmount: 50000,
        interestRate: 5.5,
        loanTermYears: 15,
        startDate: '',
        calculated: false,
        monthlyPayment: 0,
        totalInterest: 0,
        totalPayment: 0,
        numberOfPayments: 0,
        interestPercentage: 0,
        schedule: [],
        showFullSchedule: false,
        
        get displayedSchedule() {
            return this.showFullSchedule ? this.schedule : this.schedule.slice(0, 12);
        },
        
        calculate() {
            if (!this.loanAmount || !this.interestRate || !this.loanTermYears) {
                return;
            }
            
            const monthlyRate = (this.interestRate / 100) / 12;
            this.numberOfPayments = this.loanTermYears * 12;
            
            // Calculate monthly payment using amortization formula
            if (monthlyRate === 0) {
                this.monthlyPayment = this.loanAmount / this.numberOfPayments;
            } else {
                this.monthlyPayment = this.loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, this.numberOfPayments)) / 
                                     (Math.pow(1 + monthlyRate, this.numberOfPayments) - 1);
            }
            
            this.totalPayment = this.monthlyPayment * this.numberOfPayments;
            this.totalInterest = this.totalPayment - this.loanAmount;
            this.interestPercentage = (this.totalInterest / this.loanAmount) * 100;
            
            // Generate amortization schedule
            this.generateSchedule(monthlyRate);
            
            this.calculated = true;
        },
        
        generateSchedule(monthlyRate) {
            this.schedule = [];
            let balance = this.loanAmount;
            
            for (let month = 1; month <= this.numberOfPayments; month++) {
                const interestPayment = balance * monthlyRate;
                const principalPayment = this.monthlyPayment - interestPayment;
                balance -= principalPayment;
                
                // Prevent negative balance due to floating point errors
                if (balance < 0) balance = 0;
                
                this.schedule.push({
                    month: month,
                    payment: this.monthlyPayment,
                    principal: principalPayment,
                    interest: interestPayment,
                    balance: balance
                });
            }
        },
        
        reset() {
            this.loanAmount = 50000;
            this.interestRate = 5.5;
            this.loanTermYears = 15;
            this.startDate = '';
            this.calculated = false;
            this.monthlyPayment = 0;
            this.totalInterest = 0;
            this.totalPayment = 0;
            this.numberOfPayments = 0;
            this.interestPercentage = 0;
            this.schedule = [];
            this.showFullSchedule = false;
        }
    }
}
</script>
@endpush
