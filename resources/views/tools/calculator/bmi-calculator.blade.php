@extends('layouts.app')

@section('title', 'BMI Calculator - Calculate Body Mass Index | UtilityKit')
@section('meta_description', 'Free BMI calculator to calculate your Body Mass Index. Find your BMI category and get health insights based on your height and weight.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Calculator Tools', 'url' => url('/calculator-tools')],
        ['label' => 'BMI Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">BMI Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate your Body Mass Index (BMI) and discover your weight category. Get insights into your health based on your height and weight.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="bmiCalculator()">
            <!-- Unit System Toggle -->
            <div class="mb-6 flex items-center justify-center gap-2 bg-gray-100 dark:bg-slate-800 p-1 rounded-lg w-fit mx-auto">
                <button 
                    @click="unit = 'metric'" 
                    :class="unit === 'metric' ? 'bg-white dark:bg-slate-700 shadow-sm' : ''"
                    class="px-4 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-slate-300 transition-all">
                    Metric (kg, cm)
                </button>
                <button 
                    @click="unit = 'imperial'" 
                    :class="unit === 'imperial' ? 'bg-white dark:bg-slate-700 shadow-sm' : ''"
                    class="px-4 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-slate-300 transition-all">
                    Imperial (lbs, ft/in)
                </button>
            </div>
            
            <!-- Metric Inputs -->
            <div x-show="unit === 'metric'" class="space-y-4 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Weight (kg)
                        </label>
                        <input 
                            type="number" 
                            x-model.number="weight"
                            step="0.1"
                            min="1"
                            placeholder="70"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Height (cm)
                        </label>
                        <input 
                            type="number" 
                            x-model.number="height"
                            step="0.1"
                            min="1"
                            placeholder="170"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
            </div>
            
            <!-- Imperial Inputs -->
            <div x-show="unit === 'imperial'" x-cloak class="space-y-4 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Weight (lbs)
                        </label>
                        <input 
                            type="number" 
                            x-model.number="weightLbs"
                            step="0.1"
                            min="1"
                            placeholder="154"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            Height
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <input 
                                type="number" 
                                x-model.number="heightFeet"
                                min="1"
                                placeholder="Feet"
                                class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <input 
                                type="number" 
                                x-model.number="heightInches"
                                min="0"
                                max="11"
                                placeholder="Inches"
                                class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="calculateBMI"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    Calculate BMI
                </button>
                <button 
                    @click="reset"
                    class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
            </div>
            
            <!-- Results -->
            <div x-show="bmi !== null" x-cloak class="space-y-6">
                <!-- BMI Value -->
                <div class="text-center p-8 rounded-lg" :class="{
                    'bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800': category === 'Underweight',
                    'bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800': category === 'Normal weight',
                    'bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 border border-amber-200 dark:border-amber-800': category === 'Overweight',
                    'bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 border border-red-200 dark:border-red-800': category === 'Obese'
                }">
                    <div class="text-5xl font-bold mb-2" :class="{
                        'text-blue-700 dark:text-blue-300': category === 'Underweight',
                        'text-emerald-700 dark:text-emerald-300': category === 'Normal weight',
                        'text-amber-700 dark:text-amber-300': category === 'Overweight',
                        'text-red-700 dark:text-red-300': category === 'Obese'
                    }" x-text="bmi"></div>
                    <div class="text-xl font-semibold mb-1" :class="{
                        'text-blue-600 dark:text-blue-400': category === 'Underweight',
                        'text-emerald-600 dark:text-emerald-400': category === 'Normal weight',
                        'text-amber-600 dark:text-amber-400': category === 'Overweight',
                        'text-red-600 dark:text-red-400': category === 'Obese'
                    }" x-text="category"></div>
                    <div class="text-sm" :class="{
                        'text-blue-600 dark:text-blue-400': category === 'Underweight',
                        'text-emerald-600 dark:text-emerald-400': category === 'Normal weight',
                        'text-amber-600 dark:text-amber-400': category === 'Overweight',
                        'text-red-600 dark:text-red-400': category === 'Obese'
                    }">Your Body Mass Index</div>
                </div>
                
                <!-- BMI Categories Chart -->
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-3">BMI Categories</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between py-2 px-3 rounded" :class="category === 'Underweight' ? 'bg-blue-100 dark:bg-blue-900/30' : ''">
                            <span class="text-gray-700 dark:text-slate-300">Underweight</span>
                            <span class="font-medium text-gray-900 dark:text-white">BMI < 18.5</span>
                        </div>
                        <div class="flex justify-between py-2 px-3 rounded" :class="category === 'Normal weight' ? 'bg-emerald-100 dark:bg-emerald-900/30' : ''">
                            <span class="text-gray-700 dark:text-slate-300">Normal weight</span>
                            <span class="font-medium text-gray-900 dark:text-white">BMI 18.5 - 24.9</span>
                        </div>
                        <div class="flex justify-between py-2 px-3 rounded" :class="category === 'Overweight' ? 'bg-amber-100 dark:bg-amber-900/30' : ''">
                            <span class="text-gray-700 dark:text-slate-300">Overweight</span>
                            <span class="font-medium text-gray-900 dark:text-white">BMI 25 - 29.9</span>
                        </div>
                        <div class="flex justify-between py-2 px-3 rounded" :class="category === 'Obese' ? 'bg-red-100 dark:bg-red-900/30' : ''">
                            <span class="text-gray-700 dark:text-slate-300">Obese</span>
                            <span class="font-medium text-gray-900 dark:text-white">BMI ≥ 30</span>
                        </div>
                    </div>
                </div>
                
                <!-- Health Information -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm text-gray-700 dark:text-slate-300">
                            <strong>Note:</strong> BMI is a general indicator and doesn't account for muscle mass, bone density, age, or sex. Consult a healthcare professional for personalized health advice.
                        </div>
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
                <span>Choose your preferred unit system (Metric or Imperial)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Enter your weight and height</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Calculate BMI" to see your results and category</span>
            </li>
        </ol>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Understanding BMI</h2>
        <div class="space-y-4 text-gray-700 dark:text-slate-300">
            <p>Body Mass Index (BMI) is a measure of body fat based on height and weight. It's calculated using the formula:</p>
            <div class="bg-gray-100 dark:bg-slate-800 rounded-lg p-4 font-mono text-center">
                BMI = weight (kg) / height (m)²
            </div>
            <p>While BMI is a useful screening tool, it has limitations. It doesn't distinguish between muscle and fat, so athletes or very muscular individuals may have a high BMI despite low body fat.</p>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Age Calculator"
                description="Calculate your exact age"
                icon="🎂"
                href="{{ url('/calculator-tools/age-calculator') }}"
            />
            <x-tool-card 
                title="Percentage Calculator"
                description="Calculate percentages easily"
                icon="📊"
                href="{{ url('/calculator-tools/percentage-calculator') }}"
            />
            <x-tool-card 
                title="Unit Converter"
                description="Convert between units"
                icon="🔄"
                href="{{ url('/calculator-tools/unit-converter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function bmiCalculator() {
    return {
        unit: 'metric',
        weight: null,
        height: null,
        weightLbs: null,
        heightFeet: null,
        heightInches: null,
        bmi: null,
        category: '',
        
        calculateBMI() {
            let weightKg, heightCm;
            
            if (this.unit === 'metric') {
                if (!this.weight || !this.height) {
                    alert('Please enter both weight and height');
                    return;
                }
                weightKg = this.weight;
                heightCm = this.height;
            } else {
                if (!this.weightLbs || (!this.heightFeet && !this.heightInches)) {
                    alert('Please enter both weight and height');
                    return;
                }
                // Convert imperial to metric
                weightKg = this.weightLbs * 0.453592;
                const totalInches = (this.heightFeet * 12) + (this.heightInches || 0);
                heightCm = totalInches * 2.54;
            }
            
            // Calculate BMI
            const heightM = heightCm / 100;
            const calculatedBMI = weightKg / (heightM * heightM);
            this.bmi = calculatedBMI.toFixed(1);
            
            // Determine category
            if (calculatedBMI < 18.5) {
                this.category = 'Underweight';
            } else if (calculatedBMI < 25) {
                this.category = 'Normal weight';
            } else if (calculatedBMI < 30) {
                this.category = 'Overweight';
            } else {
                this.category = 'Obese';
            }
        },
        
        reset() {
            this.weight = null;
            this.height = null;
            this.weightLbs = null;
            this.heightFeet = null;
            this.heightInches = null;
            this.bmi = null;
            this.category = '';
        }
    }
}
</script>
@endpush
