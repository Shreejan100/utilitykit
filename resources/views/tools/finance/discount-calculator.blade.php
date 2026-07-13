@extends('layouts.app')

@section('title', 'Discount Calculator - Calculate Sale Prices & Savings | UtilityKit')
@section('meta_description', 'Free discount calculator to calculate sale prices, discount percentages, and savings. Perfect for shopping and business pricing.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Finance Tools', 'url' => url('/finance-tools')],
        ['label' => 'Discount Calculator']
    ]" />

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">🏷️</div>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">Discount Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">
            Calculate discounted prices, discount percentages, and total savings. Perfect for sales, shopping, and business pricing.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Calculate Discount</h2>

        <!-- Input Fields -->
        <div class="space-y-6 mb-6">
            <!-- Original Price -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Original Price (₹)
                </label>
                <input type="number" id="original-price" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent text-lg" 
                    placeholder="1000"
                    value="1000"
                    min="0"
                    step="0.01"
                    oninput="calculateDiscount()">
            </div>

            <!-- Discount Percentage -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Discount Percentage (%)
                </label>
                <input type="number" id="discount-percent" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent text-lg" 
                    placeholder="20"
                    value="20"
                    min="0"
                    max="100"
                    step="0.01"
                    oninput="calculateDiscount()">
                <input type="range" id="discount-slider" 
                    class="w-full mt-3" 
                    min="0" 
                    max="100" 
                    step="1" 
                    value="20"
                    oninput="document.getElementById('discount-percent').value = this.value; calculateDiscount()">
                <div class="flex justify-between text-xs text-gray-500 dark:text-slate-400 mt-1">
                    <span>0%</span>
                    <span>50%</span>
                    <span>100%</span>
                </div>
            </div>

            <!-- Additional Discount (Optional) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Additional Discount (%) - Optional
                </label>
                <input type="number" id="additional-discount" 
                    class="w-full px-4 py-3 border border-gray-300 dark:border-dark-border bg-white dark:bg-dark-surface text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent text-lg" 
                    placeholder="0"
                    value="0"
                    min="0"
                    max="100"
                    step="0.01"
                    oninput="calculateDiscount()">
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">For stackable discounts (e.g., 20% off + extra 10% off)</p>
            </div>
        </div>

        <!-- Results Display -->
        <div id="result" class="p-6 bg-gradient-to-br from-orange-50 to-red-50 dark:bg-slate-800/50 border-2 border-orange-200 dark:border-orange-900 rounded-lg">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Original Price</div>
                    <div id="display-original" class="text-2xl font-bold text-gray-900 dark:text-white">₹0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">You Save</div>
                    <div id="savings" class="text-2xl font-bold text-orange-600 dark:text-orange-400">₹0</div>
                </div>
                <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 dark:text-slate-400 mb-1">Final Price</div>
                    <div id="final-price" class="text-2xl font-bold text-green-600 dark:text-green-400">₹0</div>
                </div>
            </div>

            <!-- Visual Discount Bar -->
            <div class="bg-white dark:bg-slate-700/50 rounded-lg p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Price Breakdown</h3>
                <div class="relative h-8 bg-gray-200 dark:bg-slate-600 rounded-lg overflow-hidden">
                    <div id="final-bar" class="absolute h-full bg-green-500 transition-all duration-500" style="width: 80%"></div>
                    <div id="savings-bar" class="absolute h-full bg-orange-500 transition-all duration-500" style="width: 20%; left: 80%"></div>
                </div>
                <div class="flex justify-between mt-2 text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded"></div>
                        <span class="text-gray-700 dark:text-slate-300">Pay (<span id="pay-percent">80</span>%)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-orange-500 rounded"></div>
                        <span class="text-gray-700 dark:text-slate-300">Save (<span id="save-percent">20</span>%)</span>
                    </div>
                </div>
            </div>

            <!-- Discount Details -->
            <div id="discount-details" class="space-y-2 text-sm bg-white dark:bg-slate-700/50 rounded-lg p-4">
                <!-- Details will be inserted here -->
            </div>
        </div>

        <!-- Quick Discount Presets -->
        <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Quick Discounts</h3>
            <div class="grid grid-cols-3 md:grid-cols-6 gap-2">
                <button onclick="setDiscount(10)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-orange-300 dark:border-orange-700 text-orange-700 dark:text-orange-300 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/30 transition-colors">
                    10%
                </button>
                <button onclick="setDiscount(20)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-orange-300 dark:border-orange-700 text-orange-700 dark:text-orange-300 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/30 transition-colors">
                    20%
                </button>
                <button onclick="setDiscount(25)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-orange-300 dark:border-orange-700 text-orange-700 dark:text-orange-300 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/30 transition-colors">
                    25%
                </button>
                <button onclick="setDiscount(30)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-orange-300 dark:border-orange-700 text-orange-700 dark:text-orange-300 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/30 transition-colors">
                    30%
                </button>
                <button onclick="setDiscount(50)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-orange-300 dark:border-orange-700 text-orange-700 dark:text-orange-300 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/30 transition-colors">
                    50%
                </button>
                <button onclick="setDiscount(75)" class="px-3 py-2 text-sm bg-white dark:bg-dark-surface border border-orange-300 dark:border-orange-700 text-orange-700 dark:text-orange-300 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/30 transition-colors">
                    75%
                </button>
            </div>
        </div>
    </div>

    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span><strong class="text-gray-900 dark:text-white">Original Price:</strong> Enter the original price of the item before discount.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span><strong class="text-gray-900 dark:text-white">Discount Percentage:</strong> Set the discount percentage (use slider or type directly).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span><strong class="text-gray-900 dark:text-white">Additional Discount:</strong> Add extra discount if there are stacked offers (optional).</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span><strong class="text-gray-900 dark:text-white">View Results:</strong> See your savings, final price, and detailed breakdown instantly.</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span><strong class="text-gray-900 dark:text-white">Quick Presets:</strong> Use preset buttons for common discount percentages.</span>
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
                    <span class="font-medium text-gray-900 dark:text-white">How do I calculate discount percentage?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 1" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Discount amount = Original Price × (Discount % / 100). Final Price = Original Price - Discount amount. For example, 20% off on ₹1000 = ₹1000 × 0.20 = ₹200 discount. Final price = ₹800.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 2 ? null : 2" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">How do stacked discounts work?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 2" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Stacked discounts apply sequentially, not additively. For "20% + 10% off", first apply 20% off, then apply 10% on the reduced price. So ₹1000 → ₹800 (20% off) → ₹720 (10% off on ₹800) = total 28% off, not 30%.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 3 ? null : 3" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">What's better: 50% off or Buy 1 Get 1?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 3" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Both are equivalent mathematically - both give 50% savings. Buy 1 Get 1 means you pay for one and get two (50% off per item). However, 50% off is better if you need only one item, while BOGO is better if you need two.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-gray-200 dark:border-dark-border rounded-lg overflow-hidden">
                <button @click="open = open === 4 ? null : 4" class="w-full px-4 py-3 text-left bg-gray-50 dark:bg-slate-800/50 hover:bg-gray-100 dark:hover:bg-slate-700/50 transition-colors flex justify-between items-center">
                    <span class="font-medium text-gray-900 dark:text-white">Can I use this for business pricing?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open === 4" x-collapse class="px-4 py-3 bg-white dark:bg-dark-surface text-gray-700 dark:text-slate-300">
                    Yes! This calculator is perfect for businesses planning sales, promotions, or clearance pricing. Calculate markdown prices, bulk discounts, seasonal sales, or early bird offers quickly and accurately.
                </div>
            </div>
        </div>
    </div>

    <!-- Related Tools -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="🧾 GST Calculator"
                description="Calculate GST inclusive and exclusive prices."
                icon="🧾"
                href="{{ url('/finance-tools/gst-calculator') }}"
            />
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
        </div>
    </div>
</div>

<script>
// Format currency
function formatCurrency(amount) {
    return '₹' + amount.toLocaleString('en-IN', { maximumFractionDigits: 2, minimumFractionDigits: 2 });
}

// Calculate discount
function calculateDiscount() {
    const originalPrice = parseFloat(document.getElementById('original-price').value) || 0;
    const discountPercent = parseFloat(document.getElementById('discount-percent').value) || 0;
    const additionalDiscount = parseFloat(document.getElementById('additional-discount').value) || 0;
    
    if (originalPrice <= 0) {
        return;
    }
    
    // Calculate first discount
    let priceAfterFirst = originalPrice - (originalPrice * discountPercent / 100);
    let firstSavings = originalPrice - priceAfterFirst;
    
    // Calculate additional discount if any
    let finalPrice = priceAfterFirst;
    let additionalSavings = 0;
    
    if (additionalDiscount > 0) {
        additionalSavings = priceAfterFirst * additionalDiscount / 100;
        finalPrice = priceAfterFirst - additionalSavings;
    }
    
    const totalSavings = originalPrice - finalPrice;
    const effectiveDiscount = (totalSavings / originalPrice * 100).toFixed(2);
    
    // Update display
    document.getElementById('display-original').textContent = formatCurrency(originalPrice);
    document.getElementById('savings').textContent = formatCurrency(totalSavings);
    document.getElementById('final-price').textContent = formatCurrency(finalPrice);
    
    // Update percentages
    const payPercent = (finalPrice / originalPrice * 100).toFixed(1);
    const savePercent = (totalSavings / originalPrice * 100).toFixed(1);
    
    document.getElementById('pay-percent').textContent = payPercent;
    document.getElementById('save-percent').textContent = savePercent;
    
    // Update progress bars
    document.getElementById('final-bar').style.width = payPercent + '%';
    document.getElementById('savings-bar').style.width = savePercent + '%';
    document.getElementById('savings-bar').style.left = payPercent + '%';
    
    // Update discount details
    let detailsHTML = '';
    if (additionalDiscount > 0) {
        detailsHTML = `
            <div class="flex justify-between">
                <span class="text-gray-700 dark:text-slate-300">Original Price:</span>
                <span class="font-medium text-gray-900 dark:text-white">${formatCurrency(originalPrice)}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700 dark:text-slate-300">First Discount (${discountPercent}%):</span>
                <span class="font-medium text-orange-600 dark:text-orange-400">-${formatCurrency(firstSavings)}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700 dark:text-slate-300">Price After First Discount:</span>
                <span class="font-medium text-gray-900 dark:text-white">${formatCurrency(priceAfterFirst)}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700 dark:text-slate-300">Additional Discount (${additionalDiscount}%):</span>
                <span class="font-medium text-orange-600 dark:text-orange-400">-${formatCurrency(additionalSavings)}</span>
            </div>
            <div class="pt-2 mt-2 border-t border-orange-200 dark:border-orange-800 flex justify-between font-semibold">
                <span class="text-gray-900 dark:text-white">Effective Discount:</span>
                <span class="text-orange-600 dark:text-orange-400">${effectiveDiscount}%</span>
            </div>
        `;
    } else {
        detailsHTML = `
            <div class="flex justify-between">
                <span class="text-gray-700 dark:text-slate-300">Discount Amount:</span>
                <span class="font-medium text-orange-600 dark:text-orange-400">${formatCurrency(totalSavings)}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700 dark:text-slate-300">You Pay:</span>
                <span class="font-medium text-green-600 dark:text-green-400">${formatCurrency(finalPrice)}</span>
            </div>
        `;
    }
    
    document.getElementById('discount-details').innerHTML = detailsHTML;
    
    // Sync slider
    document.getElementById('discount-slider').value = discountPercent;
}

// Set discount percentage
function setDiscount(percent) {
    document.getElementById('discount-percent').value = percent;
    calculateDiscount();
}

// Calculate on page load
window.addEventListener('DOMContentLoaded', () => {
    calculateDiscount();
});
</script>
@endsection
