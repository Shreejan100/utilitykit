@extends('layouts.app')

@section('title', 'Age Calculator - Calculate Your Exact Age | UtilityKit')
@section('meta_description', 'Free age calculator to find your exact age in years, months, days, hours, and minutes. Calculate age from birth date instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Calculator Tools', 'url' => url('/calculator-tools')],
        ['label' => 'Age Calculator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Age Calculator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Calculate your exact age in years, months, days, hours, and minutes from your birth date.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="ageCalculator()">
            <div class="space-y-6 mb-6">
                <div>
                    <label for="birthDate" class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Birth Date
                    </label>
                    <input 
                        type="date" 
                        id="birthDate"
                        x-model="birthDate"
                        :max="today"
                        class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="targetDate" class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                        Calculate Age On (Optional - defaults to today)
                    </label>
                    <input 
                        type="date" 
                        id="targetDate"
                        x-model="targetDate"
                        :max="today"
                        class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
            </div>
            
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="calculateAge"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    Calculate Age
                </button>
                <button 
                    @click="reset"
                    class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear
                </button>
            </div>
            
            <!-- Results -->
            <div x-show="result.years !== null" x-cloak class="space-y-6">
                <!-- Main Age Display -->
                <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-8 text-center">
                    <div class="text-5xl font-bold text-primary-700 dark:text-primary-300 mb-2">
                        <span x-text="result.years"></span> years
                    </div>
                    <div class="text-xl text-primary-600 dark:text-primary-400">
                        <span x-text="result.months"></span> months and <span x-text="result.days"></span> days
                    </div>
                </div>
                
                <!-- Detailed Breakdown -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="result.totalMonths"></div>
                        <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Total Months</div>
                    </div>
                    <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="result.totalDays.toLocaleString()"></div>
                        <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Total Days</div>
                    </div>
                    <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="result.totalHours.toLocaleString()"></div>
                        <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Total Hours</div>
                    </div>
                    <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-gray-900 dark:text-white" x-text="result.totalMinutes.toLocaleString()"></div>
                        <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Total Minutes</div>
                    </div>
                </div>
                
                <!-- Next Birthday -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Next Birthday</h3>
                    <p class="text-gray-700 dark:text-slate-300">
                        <span x-text="result.nextBirthday"></span> (<span x-text="result.daysToNextBirthday"></span> days to go)
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select your birth date using the date picker</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Optionally select a specific date to calculate your age on (defaults to today)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Calculate Age" to see your exact age in multiple formats</span>
            </li>
        </ol>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">FAQ</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How is age calculated?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Age is calculated by finding the difference between your birth date and the target date, broken down into years, months, and days. Leap years are automatically accounted for.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I calculate age for any date?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! By default, it calculates your age as of today, but you can specify any target date to see how old you were (or will be) on that specific date.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Why do I need to know my age in different units?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Knowing your age in days, hours, or minutes can be useful for various purposes like milestone celebrations, age verification forms, or simply satisfying curiosity!
                </div>
            </div>
        </div>
    </div>
    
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
                description="Calculate percentages quickly"
                icon="📊"
                href="{{ url('/calculator-tools/percentage-calculator') }}"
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
function ageCalculator() {
    return {
        birthDate: '',
        targetDate: '',
        today: new Date().toISOString().split('T')[0],
        result: {
            years: null,
            months: null,
            days: null,
            totalMonths: null,
            totalDays: null,
            totalHours: null,
            totalMinutes: null,
            nextBirthday: null,
            daysToNextBirthday: null
        },
        
        init() {
            this.targetDate = this.today;
        },
        
        calculateAge() {
            if (!this.birthDate) {
                alert('Please select your birth date');
                return;
            }
            
            const birth = new Date(this.birthDate);
            const target = new Date(this.targetDate || this.today);
            
            if (birth > target) {
                alert('Birth date cannot be in the future');
                return;
            }
            
            // Calculate years, months, days
            let years = target.getFullYear() - birth.getFullYear();
            let months = target.getMonth() - birth.getMonth();
            let days = target.getDate() - birth.getDate();
            
            if (days < 0) {
                months--;
                const lastMonth = new Date(target.getFullYear(), target.getMonth(), 0);
                days += lastMonth.getDate();
            }
            
            if (months < 0) {
                years--;
                months += 12;
            }
            
            this.result.years = years;
            this.result.months = months;
            this.result.days = days;
            
            // Calculate totals
            const diffTime = Math.abs(target - birth);
            this.result.totalDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
            this.result.totalHours = Math.floor(diffTime / (1000 * 60 * 60));
            this.result.totalMinutes = Math.floor(diffTime / (1000 * 60));
            this.result.totalMonths = years * 12 + months;
            
            // Calculate next birthday
            const nextBirthday = new Date(target.getFullYear(), birth.getMonth(), birth.getDate());
            if (nextBirthday < target) {
                nextBirthday.setFullYear(target.getFullYear() + 1);
            }
            
            this.result.nextBirthday = nextBirthday.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            const daysToNext = Math.ceil((nextBirthday - target) / (1000 * 60 * 60 * 24));
            this.result.daysToNextBirthday = daysToNext;
        },
        
        reset() {
            this.birthDate = '';
            this.targetDate = this.today;
            this.result = {
                years: null,
                months: null,
                days: null,
                totalMonths: null,
                totalDays: null,
                totalHours: null,
                totalMinutes: null,
                nextBirthday: null,
                daysToNextBirthday: null
            };
        }
    }
}
</script>
@endpush
