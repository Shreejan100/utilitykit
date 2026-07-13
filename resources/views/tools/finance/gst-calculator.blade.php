@extends('layouts.app')

@section('title', 'GST Calculator - Calculate GST Inclusive & Exclusive Prices | UtilityKit')
@section('meta_description', 'Free GST calculator for Indian businesses. Calculate GST inclusive and exclusive prices with 5%, 12%, 18%, and 28% tax rates.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Finance Tools', 'url' => url('/finance-tools')],
        ['label' => 'GST Calculator']
    ]" />

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">🧾</div>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">GST Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">
            Calculate GST inclusive and exclusive prices for Indian businesses. Supports all GST slabs: 5%, 12%, 18%, and 28%.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Calculate GST</h2>

        <!-- Mode Selection -->
        <div class="flex gap-2 mb-6">
            <button onclick="setMode('add')" id="add-btn" class="flex-1 py-3 px-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-lg transition-all duration-200">
                Add GST
            </button>
            <button onclick="setMode('remove')" id="remove-btn" class="flex-1 py-3 px-4 bg-gray-200 dark:bg-slate-700 text-gray-700 dark:text-slate-300 font-semibold rounded-lg hover:bg-gray-300 dark:hover:bg-slate-600 transition-all duration-200">
                Remove GST
            </button>
        </div>

        <!-- Input Fields -->
        <div class="space-y-6 mb-6">
            <!-- Amount Input -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    <span id="amount-label">Amount (Excluding GST) (₹)</span>
                </label>
                <input type="number" id="amount" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg" 
                    placeholder="1000"
                    value="1000"
                    min="0"
                    step="0.01"
                    oninput="calculateGST()">
            </div>

            <!-- GST Rate Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-3">
                    GST Rate
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <button onclick="setGSTRate(5)" class="gst-rate-btn px-4 py-3 bg-gray-100 dark:bg-slate-800 border-2 border-gray-300 dark:border-slate-600 text-gray-900 dark:text-white rounded-lg hover:border-green-500 dark:hover:border-green-500 transition-colors">
                        5%
                    </button>
                    <button onclick="setGSTRate(12)" class="gst-rate-btn px-4 py-3 bg-gray-100 dark:bg-slate-800 border-2 border-gray-300 dark:border-slate-600 text-gray-900 dark:text-white rounded-lg hover:border-green-500 dark:hover:border-green-500 transition-colors">
                        12%
                    </button>
                    <button onclick="setGSTRate(18)" class="gst-rate-btn px-4 py-3 bg-green-500 border-2 border-green-600 text-white rounded-lg font-semibold">
                        18%
                    </button>
                    <button onclick="setGSTRate(28)" class="gst-rate-btn px-4 py-3 bg-gray-100 dark:bg-slate-800 border-2 border-gray-300 dark:border-slate-600 text-gray-900 dark:text-white rounded-lg hover:border-green-500 dark:hover:border-green-500 transition-colors">
                        28%
                    </button>
                </div>
                <div class="mt-3">
                    <input type="number" id="custom-rate" 
                        class="w-full px-4 py-2 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" 
                        placeholder="Custom rate (%)"
                        min="0"
                        max="100"
                        step="0.01"
                        oninput="setGSTRate(parseFloat(this.value) || 18)">
                </div>
            </div>
        </div>

        <!-- Results Display -->
        <div id="result" class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 dark:bg-slate-800/50 border-2 border-green-200 dark:border-green-900 rounded-lg">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Original Amount</div>
                    <div id="original-amount" class="text-2xl font-bold text-gray-900 dark:text-white">₹0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">GST Amount</div>
                    <div id="gst-amount" class="text-2xl font-bold text-green-600 dark:text-green-400">₹0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Final Amount</div>
                    <div id="final-amount" class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">₹0</div>
                </div>
            </div>

            <!-- CGST & SGST Breakdown -->
            <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">GST Breakdown (Intra-State)</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-700 dark:text-slate-300">CGST (<span id="cgst-rate">9</span>%)</span>
                        <span id="cgst-amount" class="font-medium text-gray-900 dark:text-white">₹0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700 dark:text-slate-300">SGST (<span id="sgst-rate">9</span>%)</span>
                        <span id="sgst-amount" class="font-medium text-gray-900 dark:text-white">₹0</span>
                    </div>
                    <div class="pt-2 mt-2 border-t border-green-200 dark:border-green-800 flex justify-between font-semibold">
                        <span class="text-gray-900 dark:text-white">Total GST</span>
                        <span id="total-gst" class="text-gray-900 dark:text-white">₹0</span>
                    </div>
                </div>
            </div>

            <!-- Info Note -->
            <div class="text-xs text-gray-600 dark:text-slate-400 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded p-3">
                <strong>Note:</strong> For intra-state transactions, GST is split equally into CGST and SGST. For inter-state transactions, IGST applies at the full rate.
            </div>
        </div>
    </div>

    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span><strong class="text-gray-900 dark:text-white">Choose Mode:</strong> Select "Add GST" to add tax to a base price, or "Remove GST" to extract tax from a final price.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span><strong class="text-gray-900 dark:text-white">Enter Amount:</strong> Input your amount in rupees (base price or final price depending on mode).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span><strong class="text-gray-900 dark:text-white">Select GST Rate:</strong> Click on 5%, 12%, 18%, or 28%, or enter a custom rate.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span><strong class="text-gray-900 dark:text-white">View Results:</strong> See the GST amount, CGST/SGST breakdown, and final amount instantly.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span><strong class="text-gray-900 dark:text-white">Use for Invoicing:</strong> Perfect for creating invoices, quotations, and price calculations.</span>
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
                    <span class="font-medium text-gray-900 dark:text-white">What are the GST rates in India?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 1" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    India has four main GST slabs: 5% (essential items), 12% (processed foods), 18% (most goods and services), and 28% (luxury items, automobiles). Some items like fresh food are exempt (0% GST).
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 2 ? null : 2" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">What is CGST, SGST, and IGST?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 2" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    CGST (Central GST) and SGST (State GST) apply to intra-state transactions and are split equally. IGST (Integrated GST) applies to inter-state transactions at the full GST rate. For example, 18% GST = 9% CGST + 9% SGST (intra-state) or 18% IGST (inter-state).
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 3 ? null : 3" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">How do I calculate GST on a price?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 3" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    To add GST: GST Amount = Base Price × (GST Rate / 100). Final Price = Base Price + GST Amount. To remove GST: Base Price = Final Price / (1 + GST Rate / 100). GST Amount = Final Price - Base Price.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 4 ? null : 4" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">When should I use "Add GST" vs "Remove GST"?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 4" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Use "Add GST" when you have a base price and want to calculate the price including tax (for creating invoices). Use "Remove GST" when you have a final price and need to extract the base price and tax amount (for accounting or reverse calculation).
                </div>
            </div>
        </div>
    </div>

    <!-- Related Tools -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="🏷️ Discount Calculator"
                description="Calculate discounted prices and savings."
                icon="🏷️"
                href="{{ url('/finance-tools/discount-calculator') }}"
            />
            <x-tool-card 
                title="💵 Salary Calculator"
                description="Calculate take-home salary after tax."
                icon="💵"
                href="{{ url('/finance-tools/salary-calculator') }}"
            />
            <x-tool-card 
                title="💰 SIP Calculator"
                description="Calculate mutual fund investment returns."
                icon="💰"
                href="{{ url('/finance-tools/sip-calculator') }}"
            />
        </div>
    </div>
</div>

<script>
let currentMode = 'add'; // 'add' or 'remove'
let currentGSTRate = 18;

// Format currency
function formatCurrency(amount) {
    return '₹' + amount.toLocaleString('en-IN', { maximumFractionDigits: 2, minimumFractionDigits: 2 });
}

// Set calculation mode
function setMode(mode) {
    currentMode = mode;
    
    // Update button styles
    const addBtn = document.getElementById('add-btn');
    const removeBtn = document.getElementById('remove-btn');
    
    if (mode === 'add') {
        addBtn.className = 'flex-1 py-3 px-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-lg transition-all duration-200';
        removeBtn.className = 'flex-1 py-3 px-4 bg-gray-200 dark:bg-slate-700 text-gray-700 dark:text-slate-300 font-semibold rounded-lg hover:bg-gray-300 dark:hover:bg-slate-600 transition-all duration-200';
        document.getElementById('amount-label').textContent = 'Amount (Excluding GST) (₹)';
    } else {
        removeBtn.className = 'flex-1 py-3 px-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-lg transition-all duration-200';
        addBtn.className = 'flex-1 py-3 px-4 bg-gray-200 dark:bg-slate-700 text-gray-700 dark:text-slate-300 font-semibold rounded-lg hover:bg-gray-300 dark:hover:bg-slate-600 transition-all duration-200';
        document.getElementById('amount-label').textContent = 'Amount (Including GST) (₹)';
    }
    
    calculateGST();
}

// Set GST rate
function setGSTRate(rate) {
    currentGSTRate = rate;
    
    // Update button styles
    const buttons = document.querySelectorAll('.gst-rate-btn');
    buttons.forEach(btn => {
        if (parseFloat(btn.textContent) === rate) {
            btn.className = 'gst-rate-btn px-4 py-3 bg-green-500 border-2 border-green-600 text-white rounded-lg font-semibold';
        } else {
            btn.className = 'gst-rate-btn px-4 py-3 bg-gray-100 dark:bg-slate-800 border-2 border-gray-300 dark:border-slate-600 text-gray-900 dark:text-white rounded-lg hover:border-green-500 dark:hover:border-green-500 transition-colors';
        }
    });
    
    // Clear custom input if standard rate selected
    if ([5, 12, 18, 28].includes(rate)) {
        document.getElementById('custom-rate').value = '';
    }
    
    calculateGST();
}

// Calculate GST
function calculateGST() {
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    
    if (amount <= 0) {
        return;
    }
    
    let baseAmount, gstAmount, finalAmount;
    
    if (currentMode === 'add') {
        // Add GST to base amount
        baseAmount = amount;
        gstAmount = amount * (currentGSTRate / 100);
        finalAmount = amount + gstAmount;
    } else {
        // Remove GST from final amount
        finalAmount = amount;
        baseAmount = amount / (1 + currentGSTRate / 100);
        gstAmount = amount - baseAmount;
    }
    
    // CGST and SGST (split equally for intra-state)
    const cgst = gstAmount / 2;
    const sgst = gstAmount / 2;
    const halfRate = (currentGSTRate / 2).toFixed(2);
    
    // Update display
    document.getElementById('original-amount').textContent = formatCurrency(baseAmount);
    document.getElementById('gst-amount').textContent = formatCurrency(gstAmount);
    document.getElementById('final-amount').textContent = formatCurrency(finalAmount);
    
    document.getElementById('cgst-rate').textContent = halfRate;
    document.getElementById('sgst-rate').textContent = halfRate;
    document.getElementById('cgst-amount').textContent = formatCurrency(cgst);
    document.getElementById('sgst-amount').textContent = formatCurrency(sgst);
    document.getElementById('total-gst').textContent = formatCurrency(gstAmount);
}

// Calculate on page load
window.addEventListener('DOMContentLoaded', () => {
    calculateGST();
});
</script>
@endsection
