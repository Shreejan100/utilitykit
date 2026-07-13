@extends('layouts.app')

@section('title', 'Percentage Calculator - Calculate Percentages Easily | UtilityKit')
@section('meta_description', 'Free percentage calculator. Calculate what percent X is of Y, percentage increase/decrease, and find percentages quickly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Calculator Tools', 'url' => url('/calculator-tools')],
        ['label' => 'Percentage Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Percentage Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate percentages for various scenarios: find what percent X is of Y, calculate percentage increase or decrease, and more.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="percentageCalculator()" class="space-y-8">
            <!-- Calculator Type Tabs -->
            <div class="flex flex-wrap gap-2 border-b border-gray-200 dark:border-dark-border pb-4">
                <button 
                    @click="calculatorType = 'whatPercent'"
                    :class="calculatorType === 'whatPercent' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300'"
                    class="px-4 py-2 rounded-lg font-medium transition-colors text-sm">
                    What % is X of Y?
                </button>
                <button 
                    @click="calculatorType = 'percentOf'"
                    :class="calculatorType === 'percentOf' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300'"
                    class="px-4 py-2 rounded-lg font-medium transition-colors text-sm">
                    X% of Y is?
                </button>
                <button 
                    @click="calculatorType = 'increase'"
                    :class="calculatorType === 'increase' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300'"
                    class="px-4 py-2 rounded-lg font-medium transition-colors text-sm">
                    % Increase
                </button>
                <button 
                    @click="calculatorType = 'decrease'"
                    :class="calculatorType === 'decrease' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300'"
                    class="px-4 py-2 rounded-lg font-medium transition-colors text-sm">
                    % Decrease
                </button>
            </div>
            
            <!-- What Percent Calculator -->
            <div x-show="calculatorType === 'whatPercent'" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">What percent is X of Y?</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">X (Part)</label>
                        <input 
                            type="number" 
                            x-model.number="whatPercent.x"
                            step="any"
                            placeholder="25"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Y (Total)</label>
                        <input 
                            type="number" 
                            x-model.number="whatPercent.y"
                            step="any"
                            placeholder="100"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <button 
                    @click="calculateWhatPercent"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                    Calculate
                </button>
                <div x-show="whatPercent.result !== null" x-cloak class="mt-4 bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-primary-700 dark:text-primary-300 mb-2" x-text="whatPercent.result + '%'"></div>
                    <div class="text-sm text-primary-600 dark:text-primary-400">
                        <span x-text="whatPercent.x"></span> is <span x-text="whatPercent.result + '%'"></span> of <span x-text="whatPercent.y"></span>
                    </div>
                </div>
            </div>
            
            <!-- Percent Of Calculator -->
            <div x-show="calculatorType === 'percentOf'" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">What is X% of Y?</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Percentage (%)</label>
                        <input 
                            type="number" 
                            x-model.number="percentOf.percent"
                            step="any"
                            placeholder="25"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Number</label>
                        <input 
                            type="number" 
                            x-model.number="percentOf.number"
                            step="any"
                            placeholder="200"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <button 
                    @click="calculatePercentOf"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                    Calculate
                </button>
                <div x-show="percentOf.result !== null" x-cloak class="mt-4 bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-emerald-700 dark:text-emerald-300 mb-2" x-text="percentOf.result"></div>
                    <div class="text-sm text-emerald-600 dark:text-emerald-400">
                        <span x-text="percentOf.percent + '%'"></span> of <span x-text="percentOf.number"></span> is <span x-text="percentOf.result"></span>
                    </div>
                </div>
            </div>
            
            <!-- Percentage Increase Calculator -->
            <div x-show="calculatorType === 'increase'" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Percentage Increase</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Original Value</label>
                        <input 
                            type="number" 
                            x-model.number="increase.original"
                            step="any"
                            placeholder="100"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">New Value</label>
                        <input 
                            type="number" 
                            x-model.number="increase.new"
                            step="any"
                            placeholder="150"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <button 
                    @click="calculateIncrease"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                    Calculate
                </button>
                <div x-show="increase.result !== null" x-cloak class="mt-4 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-blue-700 dark:text-blue-300 mb-2" x-text="'+' + increase.result + '%'"></div>
                    <div class="text-sm text-blue-600 dark:text-blue-400">
                        Increase from <span x-text="increase.original"></span> to <span x-text="increase.new"></span>
                    </div>
                    <div class="text-xs text-blue-600 dark:text-blue-400 mt-2">
                        (Difference: <span x-text="increase.difference"></span>)
                    </div>
                </div>
            </div>
            
            <!-- Percentage Decrease Calculator -->
            <div x-show="calculatorType === 'decrease'" x-cloak>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Percentage Decrease</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Original Value</label>
                        <input 
                            type="number" 
                            x-model.number="decrease.original"
                            step="any"
                            placeholder="200"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">New Value</label>
                        <input 
                            type="number" 
                            x-model.number="decrease.new"
                            step="any"
                            placeholder="150"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <button 
                    @click="calculateDecrease"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                    Calculate
                </button>
                <div x-show="decrease.result !== null" x-cloak class="mt-4 bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 border border-amber-200 dark:border-amber-800 rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-amber-700 dark:text-amber-300 mb-2" x-text="'-' + decrease.result + '%'"></div>
                    <div class="text-sm text-amber-600 dark:text-amber-400">
                        Decrease from <span x-text="decrease.original"></span> to <span x-text="decrease.new"></span>
                    </div>
                    <div class="text-xs text-amber-600 dark:text-amber-400 mt-2">
                        (Difference: <span x-text="decrease.difference"></span>)
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select the type of percentage calculation you need</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter the required numbers in the input fields</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Calculate" to see your result instantly</span>
            </li>
        </ol>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Common Examples</h2>
        <div class="space-y-3 text-gray-700 dark:text-slate-300 text-sm">
            <div class="flex items-start gap-2">
                <span class="text-primary-600 dark:text-primary-400">•</span>
                <span><strong>Sales & Discounts:</strong> "20% off $50 is $10, final price is $40"</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-primary-600 dark:text-primary-400">•</span>
                <span><strong>Test Scores:</strong> "15 out of 20 questions correct is 75%"</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-primary-600 dark:text-primary-400">•</span>
                <span><strong>Price Changes:</strong> "Price increased from $100 to $120 = 20% increase"</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-primary-600 dark:text-primary-400">•</span>
                <span><strong>Tips & Gratuity:</strong> "15% tip on $80 bill = $12"</span>
            </div>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="BMI Calculator"
                description="Calculate Body Mass Index"
                icon="⚖️"
                href="{{ url('/calculator-tools/bmi-calculator') }}"
            />
            <x-tool-card 
                title="Age Calculator"
                description="Calculate exact age from birth date"
                icon="🎂"
                href="{{ url('/calculator-tools/age-calculator') }}"
            />
            <x-tool-card 
                title="Unit Converter"
                description="Convert between different units"
                icon="🔄"
                href="{{ url('/calculator-tools/unit-converter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function percentageCalculator() {
    return {
        calculatorType: 'whatPercent',
        whatPercent: { x: null, y: null, result: null },
        percentOf: { percent: null, number: null, result: null },
        increase: { original: null, new: null, result: null, difference: null },
        decrease: { original: null, new: null, result: null, difference: null },
        
        calculateWhatPercent() {
            if (!this.whatPercent.x || !this.whatPercent.y) {
                alert('Please enter both values');
                return;
            }
            this.whatPercent.result = ((this.whatPercent.x / this.whatPercent.y) * 100).toFixed(2);
        },
        
        calculatePercentOf() {
            if (!this.percentOf.percent || !this.percentOf.number) {
                alert('Please enter both values');
                return;
            }
            this.percentOf.result = ((this.percentOf.percent / 100) * this.percentOf.number).toFixed(2);
        },
        
        calculateIncrease() {
            if (!this.increase.original || !this.increase.new) {
                alert('Please enter both values');
                return;
            }
            const diff = this.increase.new - this.increase.original;
            this.increase.difference = diff.toFixed(2);
            this.increase.result = ((diff / this.increase.original) * 100).toFixed(2);
        },
        
        calculateDecrease() {
            if (!this.decrease.original || !this.decrease.new) {
                alert('Please enter both values');
                return;
            }
            const diff = this.decrease.original - this.decrease.new;
            this.decrease.difference = diff.toFixed(2);
            this.decrease.result = ((diff / this.decrease.original) * 100).toFixed(2);
        }
    }
}
</script>
@endpush
