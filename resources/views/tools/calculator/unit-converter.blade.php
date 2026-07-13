@extends('layouts.app')

@section('title', 'Unit Converter - Length, Weight, Temperature | UtilityKit')
@section('meta_description', 'Free unit converter tool. Convert between metric and imperial units for length, weight, and temperature instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Calculator Tools', 'url' => url('/calculator-tools')],
        ['label' => 'Unit Converter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Unit Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert between different units of measurement for length, weight, and temperature. Fast, accurate, and easy to use.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="unitConverter()">
            <!-- Category Tabs -->
            <div class="flex border-b border-gray-200 dark:border-dark-border mb-6">
                <button 
                    @click="switchCategory('length')"
                    class="px-6 py-3 font-medium text-sm transition-colors"
                    :class="category === 'length' ? 'border-b-2 border-primary-500 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
                    Length
                </button>
                <button 
                    @click="switchCategory('weight')"
                    class="px-6 py-3 font-medium text-sm transition-colors"
                    :class="category === 'weight' ? 'border-b-2 border-primary-500 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
                    Weight
                </button>
                <button 
                    @click="switchCategory('temperature')"
                    class="px-6 py-3 font-medium text-sm transition-colors"
                    :class="category === 'temperature' ? 'border-b-2 border-primary-500 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
                    Temperature
                </button>
            </div>
            
            <!-- Input Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- From -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        From
                    </label>
                    <div class="flex gap-3">
                        <input 
                            type="number"
                            x-model="inputValue"
                            @input="convert"
                            step="any"
                            placeholder="0"
                            class="flex-1 px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <select 
                            x-model="fromUnit"
                            @change="convert"
                            class="px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <template x-for="unit in units[category]" :key="unit.value">
                                <option :value="unit.value" x-text="unit.label" :selected="unit.value === fromUnit"></option>
                            </template>
                        </select>
                    </div>
                </div>
                
                <!-- Swap Button -->
                <div class="hidden md:flex items-end justify-center pb-3">
                    <button 
                        @click="swapUnits"
                        class="p-3 text-gray-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </button>
                </div>
                
                <!-- To -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        To
                    </label>
                    <div class="flex gap-3">
                        <input 
                            type="text"
                            :value="result"
                            readonly
                            class="flex-1 px-4 py-3 bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-semibold">
                        <select 
                            x-model="toUnit"
                            @change="convert"
                            class="px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <template x-for="unit in units[category]" :key="unit.value">
                                <option :value="unit.value" x-text="unit.label" :selected="unit.value === toUnit"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="copyResult"
                    :disabled="!result || result === '0'"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    Copy Result
                </button>
                <button 
                    @click="clearAll"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
            </div>
            
            <!-- Conversion Formula -->
            <div x-show="result && result !== '0'" x-cloak class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Conversion</h3>
                <p class="text-sm text-gray-700 dark:text-slate-300">
                    <span x-text="inputValue"></span>
                    <span x-text="getUnitLabel(category, fromUnit)"></span>
                    = 
                    <span class="font-semibold" x-text="result"></span>
                    <span x-text="getUnitLabel(category, toUnit)"></span>
                </p>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the Unit Converter</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select the category you want to convert (Length, Weight, or Temperature)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter the value you want to convert in the "From" field</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Select the units you're converting from and to using the dropdown menus</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>The result will appear instantly as you type</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Copy Result" to copy the converted value to your clipboard</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What units can I convert?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Currently supports Length (meters, kilometers, miles, feet, inches, centimeters, yards), Weight (kilograms, grams, pounds, ounces, tons, milligrams), and Temperature (Celsius, Fahrenheit, Kelvin).
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How accurate are the conversions?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    All conversions use standard conversion factors and formulas. Results are rounded to 6 decimal places for precision while remaining readable.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I convert between metric and imperial units?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! You can convert between any units within a category, including metric to imperial and vice versa.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="BMI Calculator"
                description="Calculate your Body Mass Index"
                icon="⚖️"
                href="{{ url('/calculator-tools/bmi-calculator') }}"
            />
            <x-tool-card 
                title="Percentage Calculator"
                description="Calculate percentages easily"
                icon="📊"
                href="{{ url('/calculator-tools/percentage-calculator') }}"
            />
            <x-tool-card 
                title="Age Calculator"
                description="Calculate age from birthdate"
                icon="🎂"
                href="{{ url('/calculator-tools/age-calculator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function unitConverter() {
    return {
        category: 'length',
        inputValue: '',
        fromUnit: 'meters',
        toUnit: 'kilometers',
        result: '0',
        
        units: {
            length: [
                { value: 'meters', label: 'Meters (m)' },
                { value: 'kilometers', label: 'Kilometers (km)' },
                { value: 'centimeters', label: 'Centimeters (cm)' },
                { value: 'millimeters', label: 'Millimeters (mm)' },
                { value: 'miles', label: 'Miles (mi)' },
                { value: 'yards', label: 'Yards (yd)' },
                { value: 'feet', label: 'Feet (ft)' },
                { value: 'inches', label: 'Inches (in)' }
            ],
            weight: [
                { value: 'kilograms', label: 'Kilograms (kg)' },
                { value: 'grams', label: 'Grams (g)' },
                { value: 'milligrams', label: 'Milligrams (mg)' },
                { value: 'pounds', label: 'Pounds (lb)' },
                { value: 'ounces', label: 'Ounces (oz)' },
                { value: 'tons', label: 'Metric Tons (t)' }
            ],
            temperature: [
                { value: 'celsius', label: 'Celsius (°C)' },
                { value: 'fahrenheit', label: 'Fahrenheit (°F)' },
                { value: 'kelvin', label: 'Kelvin (K)' }
            ]
        },
        
        // Conversion factors to base unit
        factors: {
            length: {
                meters: 1,
                kilometers: 1000,
                centimeters: 0.01,
                millimeters: 0.001,
                miles: 1609.34,
                yards: 0.9144,
                feet: 0.3048,
                inches: 0.0254
            },
            weight: {
                kilograms: 1,
                grams: 0.001,
                milligrams: 0.000001,
                pounds: 0.453592,
                ounces: 0.0283495,
                tons: 1000
            }
        },
        
        init() {
            // Initialize with default units for the current category
            this.setDefaultUnits();
        },
        
        setDefaultUnits() {
            // Set default from and to units based on category
            this.fromUnit = this.units[this.category][0].value;
            this.toUnit = this.units[this.category][1].value;
        },
        
        switchCategory(newCategory) {
            this.category = newCategory;
            this.setDefaultUnits();
            this.convert();
        },
        
        convert() {
            if (!this.inputValue || isNaN(this.inputValue)) {
                this.result = '0';
                return;
            }
            
            const value = parseFloat(this.inputValue);
            
            if (this.category === 'temperature') {
                this.result = this.convertTemperature(value, this.fromUnit, this.toUnit);
            } else {
                // Convert to base unit first, then to target unit
                const inBaseUnit = value * this.factors[this.category][this.fromUnit];
                const converted = inBaseUnit / this.factors[this.category][this.toUnit];
                this.result = this.formatResult(converted);
            }
        },
        
        convertTemperature(value, from, to) {
            let celsius;
            
            // Convert to Celsius first
            if (from === 'celsius') {
                celsius = value;
            } else if (from === 'fahrenheit') {
                celsius = (value - 32) * 5/9;
            } else if (from === 'kelvin') {
                celsius = value - 273.15;
            }
            
            // Convert from Celsius to target
            let result;
            if (to === 'celsius') {
                result = celsius;
            } else if (to === 'fahrenheit') {
                result = celsius * 9/5 + 32;
            } else if (to === 'kelvin') {
                result = celsius + 273.15;
            }
            
            return this.formatResult(result);
        },
        
        formatResult(value) {
            // Round to 6 decimal places and remove trailing zeros
            return parseFloat(value.toFixed(6)).toString();
        },
        
        swapUnits() {
            [this.fromUnit, this.toUnit] = [this.toUnit, this.fromUnit];
            if (this.result && this.result !== '0') {
                this.inputValue = this.result;
            }
            this.convert();
        },
        
        clearAll() {
            this.inputValue = '';
            this.result = '0';
        },
        
        getUnitLabel(category, value) {
            const unit = this.units[category].find(u => u.value === value);
            return unit ? unit.label : '';
        },
        
        async copyResult() {
            try {
                await navigator.clipboard.writeText(this.result);
                this.showToast('Result copied to clipboard!');
            } catch (err) {
                alert('Failed to copy to clipboard');
            }
        },
        
        showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-emerald-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50';
            toast.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>${message}</span>
            `;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
    }
}
</script>
@endpush
