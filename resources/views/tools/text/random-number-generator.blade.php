@extends('layouts.app')

@section('title', 'Random Number Generator - Generate Random Numbers | UtilityKit')
@section('meta_description', 'Free random number generator. Generate random numbers within a custom range. Perfect for games, raffles, and statistical sampling.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Random Number Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Random Number Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate random numbers within a custom range. Perfect for games, raffles, statistical sampling, and decision making.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="randomNumberGenerator()">
            <!-- Configuration -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Minimum Value
                    </label>
                    <input 
                        type="number" 
                        x-model.number="min"
                        class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Maximum Value
                    </label>
                    <input 
                        type="number" 
                        x-model.number="max"
                        class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Quantity
                    </label>
                    <input 
                        type="number" 
                        x-model.number="quantity"
                        min="1"
                        max="100"
                        class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>
            
            <!-- Options -->
            <div class="space-y-3 mb-6">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="allowDuplicates"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Allow duplicate numbers
                    </span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="sortResults"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Sort results in ascending order
                    </span>
                </label>
            </div>
            
            <!-- Quick Presets -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Quick Presets
                </label>
                <div class="flex flex-wrap gap-2">
                    <button @click="setPreset(1, 6, 1)" class="px-3 py-1.5 text-sm bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 rounded-lg transition-colors">
                        🎲 Dice (1-6)
                    </button>
                    <button @click="setPreset(1, 100, 1)" class="px-3 py-1.5 text-sm bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 rounded-lg transition-colors">
                        📊 Percentage (1-100)
                    </button>
                    <button @click="setPreset(1, 10, 1)" class="px-3 py-1.5 text-sm bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 rounded-lg transition-colors">
                        🔟 Digits (1-10)
                    </button>
                    <button @click="setPreset(1, 52, 5)" class="px-3 py-1.5 text-sm bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 rounded-lg transition-colors">
                        🃏 Cards (5 from 52)
                    </button>
                    <button @click="setPreset(1, 49, 6)" class="px-3 py-1.5 text-sm bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 rounded-lg transition-colors">
                        🎰 Lottery (6 from 49)
                    </button>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="generate"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    Generate Numbers
                </button>
                <button 
                    @click="copyResults"
                    x-show="results.length > 0"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    Copy
                </button>
            </div>
            
            <!-- Results Display -->
            <div x-show="results.length > 0" x-cloak>
                <!-- Single Number Display -->
                <div x-show="results.length === 1" class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-8 text-center">
                    <div class="text-6xl font-bold text-primary-700 dark:text-primary-300 mb-2" x-text="results[0]"></div>
                    <div class="text-sm text-primary-600 dark:text-primary-400">Your random number</div>
                </div>
                
                <!-- Multiple Numbers Display -->
                <div x-show="results.length > 1" class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        Generated <span x-text="results.length"></span> Numbers
                    </h3>
                    <div class="flex flex-wrap gap-3">
                        <template x-for="(number, index) in results" :key="index">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-100 dark:bg-primary-900/30 border-2 border-primary-300 dark:border-primary-700 rounded-lg">
                                <span class="text-2xl font-bold text-primary-700 dark:text-primary-300" x-text="number"></span>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 p-3 bg-white dark:bg-slate-900 border border-gray-200 dark:border-dark-border rounded-lg">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600 dark:text-slate-400">Sum:</span>
                            <span class="font-semibold text-gray-900 dark:text-white" x-text="sum"></span>
                        </div>
                        <div class="flex items-center justify-between text-sm mt-1">
                            <span class="text-gray-600 dark:text-slate-400">Average:</span>
                            <span class="font-semibold text-gray-900 dark:text-white" x-text="average"></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Toast Notification -->
            <div x-show="showToast" 
                 x-transition
                 @click="showToast = false"
                 class="fixed bottom-4 right-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 px-6 py-3 rounded-lg shadow-lg cursor-pointer z-50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400 dark:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-medium">Copied to clipboard!</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Common Use Cases</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-start gap-3">
                <span class="text-2xl">🎲</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Games & Dice</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Simulate dice rolls for board games and RPGs</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">🎰</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Raffles & Lotteries</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Pick winning numbers for contests and giveaways</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">📊</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Statistical Sampling</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Generate random samples for research and testing</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">🎯</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Decision Making</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Let randomness help you make unbiased choices</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Set your minimum and maximum values</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Choose how many numbers you want to generate</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Optionally use quick presets for common scenarios</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Generate Numbers" and copy the results</span>
            </li>
        </ol>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Random Name Picker"
                description="Pick random names from a list"
                icon="🎲"
                href="{{ url('/miscellaneous/random-name-picker') }}"
            />
            <x-tool-card 
                title="Lorem Ipsum Generator"
                description="Generate placeholder text"
                icon="📝"
                href="{{ url('/miscellaneous/lorem-ipsum-generator') }}"
            />
            <x-tool-card 
                title="UUID Generator"
                description="Generate unique identifiers"
                icon="🆔"
                href="{{ url('/security-tools/uuid-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function randomNumberGenerator() {
    return {
        min: 1,
        max: 100,
        quantity: 1,
        allowDuplicates: true,
        sortResults: false,
        results: [],
        sum: 0,
        average: 0,
        showToast: false,
        
        generate() {
            if (this.min >= this.max) {
                alert('Minimum value must be less than maximum value');
                return;
            }
            
            if (!this.allowDuplicates && this.quantity > (this.max - this.min + 1)) {
                alert('Cannot generate ' + this.quantity + ' unique numbers in the range ' + this.min + ' to ' + this.max);
                return;
            }
            
            this.results = [];
            const pool = [];
            
            if (this.allowDuplicates) {
                for (let i = 0; i < this.quantity; i++) {
                    this.results.push(this.randomInRange(this.min, this.max));
                }
            } else {
                // Create pool of available numbers
                for (let i = this.min; i <= this.max; i++) {
                    pool.push(i);
                }
                
                // Fisher-Yates shuffle and take first n
                for (let i = pool.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [pool[i], pool[j]] = [pool[j], pool[i]];
                }
                
                this.results = pool.slice(0, this.quantity);
            }
            
            if (this.sortResults) {
                this.results.sort((a, b) => a - b);
            }
            
            this.calculateStats();
        },
        
        randomInRange(min, max) {
            return Math.floor(Math.random() * (max - min + 1)) + min;
        },
        
        calculateStats() {
            this.sum = this.results.reduce((a, b) => a + b, 0);
            this.average = (this.sum / this.results.length).toFixed(2);
        },
        
        setPreset(min, max, quantity) {
            this.min = min;
            this.max = max;
            this.quantity = quantity;
            this.allowDuplicates = false;
            this.sortResults = true;
            this.generate();
        },
        
        async copyResults() {
            if (this.results.length === 0) return;
            
            try {
                const text = this.results.join(', ');
                await navigator.clipboard.writeText(text);
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy numbers');
            }
        }
    }
}
</script>
@endpush
