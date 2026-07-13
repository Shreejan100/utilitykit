@extends('layouts.app')

@section('title', 'Password Generator - Create Strong Secure Passwords | UtilityKit')
@section('meta_description', 'Free secure password generator. Create strong, random passwords with custom length and character options. Includes password strength meter.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Security Tools', 'url' => url('/security-tools')],
        ['label' => 'Password Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Password Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate strong, random passwords to protect your accounts. Customize length and character types for maximum security.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="passwordGenerator()">
            <!-- Generated Password Display -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Generated Password
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        :value="password"
                        readonly
                        class="w-full px-4 py-3 pr-12 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white font-mono text-lg focus:outline-none">
                    <button 
                        @click="copyPassword"
                        x-show="password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-gray-600 hover:text-primary-600 dark:text-slate-400 dark:hover:text-primary-400 transition-colors"
                        title="Copy to clipboard">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Password Strength Meter -->
            <div x-show="password" x-cloak class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-slate-300">Password Strength</span>
                    <span class="text-sm font-semibold" :class="{
                        'text-red-600 dark:text-red-400': strength === 'Weak',
                        'text-amber-600 dark:text-amber-400': strength === 'Medium',
                        'text-emerald-600 dark:text-emerald-400': strength === 'Strong',
                        'text-blue-600 dark:text-blue-400': strength === 'Very Strong'
                    }" x-text="strength"></span>
                </div>
                <div class="h-2 bg-gray-200 dark:bg-slate-700 rounded-full overflow-hidden">
                    <div class="h-full transition-all duration-300 rounded-full" :class="{
                        'bg-red-500 w-1/4': strength === 'Weak',
                        'bg-amber-500 w-1/2': strength === 'Medium',
                        'bg-emerald-500 w-3/4': strength === 'Strong',
                        'bg-blue-500 w-full': strength === 'Very Strong'
                    }"></div>
                </div>
            </div>
            
            <!-- Length Slider -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-slate-300">
                        Password Length
                    </label>
                    <span class="text-sm font-semibold text-primary-600 dark:text-primary-400" x-text="length"></span>
                </div>
                <input 
                    type="range" 
                    x-model.number="length"
                    min="8" 
                    max="64" 
                    class="w-full h-2 bg-gray-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer slider">
            </div>
            
            <!-- Options -->
            <div class="space-y-3 mb-6">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="includeUppercase"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Include Uppercase Letters (A-Z)
                    </span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="includeLowercase"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Include Lowercase Letters (a-z)
                    </span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="includeNumbers"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Include Numbers (0-9)
                    </span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="includeSymbols"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Include Symbols (!@#$%^&*)
                    </span>
                </label>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3">
                <button 
                    @click="generatePassword"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    Generate Password
                </button>
                <button 
                    @click="copyPassword"
                    x-show="password"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    Copy
                </button>
            </div>
            
            <!-- Security Tips -->
            <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Password Security Tips
                </h3>
                <ul class="space-y-1 text-sm text-gray-700 dark:text-slate-300">
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 dark:text-blue-400">•</span>
                        <span>Use at least 12 characters for better security</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 dark:text-blue-400">•</span>
                        <span>Enable all character types for maximum strength</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 dark:text-blue-400">•</span>
                        <span>Use a different password for each account</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 dark:text-blue-400">•</span>
                        <span>Consider using a password manager to store your passwords</span>
                    </li>
                </ul>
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
                    <span class="font-medium">Password copied to clipboard!</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Adjust the password length using the slider (8-64 characters)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Select which character types to include (uppercase, lowercase, numbers, symbols)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Generate Password" to create a secure password</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Copy the password to your clipboard and use it for your account</span>
            </li>
        </ol>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">FAQ</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is it safe to generate passwords online?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! This password generator runs entirely in your browser using JavaScript. Your generated passwords are never sent to any server or stored anywhere.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How long should my password be?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    We recommend at least 12 characters for general use and 16+ characters for sensitive accounts like email or banking. Longer passwords are exponentially harder to crack.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Should I use symbols in my password?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! Including symbols significantly increases password strength by expanding the character set. Enable all character types for maximum security.
                </div>
            </div>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Password Strength Checker"
                description="Test your password strength"
                icon="🛡️"
                href="{{ url('/security-tools/password-strength-checker') }}"
            />
            <x-tool-card 
                title="Hash Generator"
                description="Generate MD5 and SHA-256 hashes"
                icon="#️⃣"
                href="{{ url('/security-tools/hash-generator') }}"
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
function passwordGenerator() {
    return {
        length: 16,
        includeUppercase: true,
        includeLowercase: true,
        includeNumbers: true,
        includeSymbols: true,
        password: '',
        strength: '',
        showToast: false,
        
        init() {
            this.generatePassword();
        },
        
        generatePassword() {
            if (!this.includeUppercase && !this.includeLowercase && !this.includeNumbers && !this.includeSymbols) {
                alert('Please select at least one character type');
                return;
            }
            
            const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            const lowercase = 'abcdefghijklmnopqrstuvwxyz';
            const numbers = '0123456789';
            const symbols = '!@#$%^&*()_+-=[]{}|;:,.<>?';
            
            let charset = '';
            if (this.includeUppercase) charset += uppercase;
            if (this.includeLowercase) charset += lowercase;
            if (this.includeNumbers) charset += numbers;
            if (this.includeSymbols) charset += symbols;
            
            let password = '';
            const array = new Uint32Array(this.length);
            crypto.getRandomValues(array);
            
            for (let i = 0; i < this.length; i++) {
                password += charset[array[i] % charset.length];
            }
            
            this.password = password;
            this.calculateStrength();
        },
        
        calculateStrength() {
            let score = 0;
            
            // Length score
            if (this.length >= 12) score += 2;
            else if (this.length >= 10) score += 1;
            
            // Character variety score
            if (this.includeUppercase) score += 1;
            if (this.includeLowercase) score += 1;
            if (this.includeNumbers) score += 1;
            if (this.includeSymbols) score += 2;
            
            // Determine strength
            if (score <= 3) this.strength = 'Weak';
            else if (score <= 5) this.strength = 'Medium';
            else if (score <= 6) this.strength = 'Strong';
            else this.strength = 'Very Strong';
        },
        
        async copyPassword() {
            if (!this.password) return;
            
            try {
                await navigator.clipboard.writeText(this.password);
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy password');
            }
        }
    }
}
</script>
<style>
input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    background: #6366f1;
    cursor: pointer;
    border-radius: 50%;
}

input[type="range"]::-moz-range-thumb {
    width: 20px;
    height: 20px;
    background: #6366f1;
    cursor: pointer;
    border-radius: 50%;
    border: none;
}
</style>
@endpush
