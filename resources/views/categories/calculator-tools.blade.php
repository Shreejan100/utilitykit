@extends('layouts.app')

@section('title', 'Calculator Tools - Age, BMI, Percentage & More | UtilityKit')
@section('meta_description', 'Free online calculators for age, BMI, percentage, loans, EMI, and unit conversions. Fast and accurate calculations.')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white dark:from-dark-bg dark:to-dark-surface border-b border-gray-200 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-3xl mx-auto">
            <div class="text-6xl mb-4">🧮</div>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white mb-4">Calculator Tools</h1>
            <p class="text-xl text-gray-600 dark:text-slate-400 leading-relaxed">
                Quick and accurate calculators for everyday math. From age and BMI to loans and unit conversions.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Calculator Tools']
    ]" />
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <x-tool-card 
            title="Age Calculator"
            description="Calculate your exact age in years, months, and days from your birth date."
            icon="🎂"
            href="{{ url('/calculator-tools/age-calculator') }}"
        />
        
        <x-tool-card 
            title="Percentage Calculator"
            description="Calculate percentages, find what percent X is of Y, and percentage increases or decreases."
            icon="📊"
            href="{{ url('/calculator-tools/percentage-calculator') }}"
        />
        
        <x-tool-card 
            title="BMI Calculator"
            description="Calculate your Body Mass Index and get your weight category instantly."
            icon="⚖️"
            href="{{ url('/calculator-tools/bmi-calculator') }}"
            badge="Popular"
        />
        
        <x-tool-card 
            title="Unit Converter"
            description="Convert between different units of length, weight, temperature, and more."
            icon="🔄"
            href="{{ url('/calculator-tools/unit-converter') }}"
        />
        
        <x-tool-card 
            title="EMI Calculator"
            description="Calculate Equated Monthly Installments for your loans with detailed breakdown."
            icon="💳"
            href="{{ url('/calculator-tools/emi-calculator') }}"
        />
        
        <x-tool-card 
            title="Loan Calculator"
            description="Calculate loan payments, total interest, and create amortization schedules."
            icon="🏦"
            href="{{ url('/calculator-tools/loan-calculator') }}"
        />
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-8 mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Common Use Cases</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <div class="text-3xl mb-3">💪</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Health & Fitness</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Track your BMI, calculate ideal weight ranges, and monitor health metrics.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">💰</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Financial Planning</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Plan loans, calculate EMIs, and understand your monthly payment obligations.
                </p>
            </div>
            <div>
                <div class="text-3xl mb-3">📐</div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Unit Conversions</h3>
                <p class="text-sm text-gray-600 dark:text-slate-400">
                    Convert measurements for cooking, travel, construction, and everyday needs.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
