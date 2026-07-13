@extends('layouts.app')

@section('title', 'Password Strength Checker - Test Password Security | UtilityKit')
@section('meta_description', 'Free password strength checker. Test your password security and get recommendations for creating stronger passwords.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Security Tools', 'url' => url('/security-tools')],
        ['label' => 'Password Strength Checker']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Password Strength Checker</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Test your password strength and get instant feedback with recommendations for creating stronger, more secure passwords.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="passwordStrengthChecker()">
            <!-- Password Input -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Enter Password to Test
                </label>
                <div class="relative">
                    <input 
                        :type="showPassword ? 'text' : 'password'"
                        x-model="password"
                        @input="checkStrength"
                        placeholder="Enter your password..."
                        class="w-full px-4 py-3 pr-12 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <button 
                        @click="showPassword = !showPassword"
                        class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-gray-600 hover:text-gray-900 dark:text-slate-400 dark:hover:text-white transition-colors"
                        type="button">
                        <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Strength Display -->
            <div x-show="password" x-cloak class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-slate-300">Password Strength</span>
                    <span class="text-sm font-bold" :class="{
                        'text-red-600 dark:text-red-400': strength.level === 'Very Weak' || strength.level === 'Weak',
                        'text-amber-600 dark:text-amber-400': strength.level === 'Fair',
                        'text-blue-600 dark:text-blue-400': strength.level === 'Good',
                        'text-emerald-600 dark:text-emerald-400': strength.level === 'Strong',
                        'text-purple-600 dark:text-purple-400': strength.level === 'Very Strong'
                    }" x-text="strength.level"></span>
                </div>
                <div class="h-3 bg-gray-200 dark:bg-slate-700 rounded-full overflow-hidden">
                    <div class="h-full transition-all duration-300 rounded-full" :class="{
                        'bg-red-500 w-1/5': strength.level === 'Very Weak',
                        'bg-red-500 w-2/5': strength.level === 'Weak',
                        'bg-amber-500 w-3/5': strength.level === 'Fair',
                        'bg-blue-500 w-4/5': strength.level === 'Good',
                        'bg-emerald-500 w-full': strength.level === 'Strong',
                        'bg-purple-500 w-full': strength.level === 'Very Strong'
                    }"></div>
                </div>
            </div>
            
            <!-- Password Criteria -->
            <div x-show="password" x-cloak class="mb-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Password Criteria</h3>
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <svg :class="criteria.length ? 'text-emerald-500' : 'text-gray-400 dark:text-slate-600'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm" :class="criteria.length ? 'text-gray-900 dark:text-white' : 'text-gray-600 dark:text-slate-400'">
                            At least 8 characters long
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg :class="criteria.uppercase ? 'text-emerald-500' : 'text-gray-400 dark:text-slate-600'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm" :class="criteria.uppercase ? 'text-gray-900 dark:text-white' : 'text-gray-600 dark:text-slate-400'">
                            Contains uppercase letters (A-Z)
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg :class="criteria.lowercase ? 'text-emerald-500' : 'text-gray-400 dark:text-slate-600'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm" :class="criteria.lowercase ? 'text-gray-900 dark:text-white' : 'text-gray-600 dark:text-slate-400'">
                            Contains lowercase letters (a-z)
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg :class="criteria.numbers ? 'text-emerald-500' : 'text-gray-400 dark:text-slate-600'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm" :class="criteria.numbers ? 'text-gray-900 dark:text-white' : 'text-gray-600 dark:text-slate-400'">
                            Contains numbers (0-9)
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg :class="criteria.special ? 'text-emerald-500' : 'text-gray-400 dark:text-slate-600'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm" :class="criteria.special ? 'text-gray-900 dark:text-white' : 'text-gray-600 dark:text-slate-400'">
                            Contains special characters (!@#$%^&*)
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Recommendations -->
            <div x-show="password && recommendations.length > 0" x-cloak class="mb-6">
                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300 mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Recommendations
                    </h3>
                    <ul class="space-y-1 text-sm text-amber-700 dark:text-amber-400">
                        <template x-for="(rec, index) in recommendations" :key="index">
                            <li class="flex items-start gap-2">
                                <span>•</span>
                                <span x-text="rec"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
            
            <!-- Password Stats -->
            <div x-show="password" x-cloak class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Password Statistics</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <div class="text-gray-600 dark:text-slate-400">Length</div>
                        <div class="font-semibold text-gray-900 dark:text-white" x-text="password.length"></div>
                    </div>
                    <div>
                        <div class="text-gray-600 dark:text-slate-400">Unique Characters</div>
                        <div class="font-semibold text-gray-900 dark:text-white" x-text="stats.uniqueChars"></div>
                    </div>
                    <div>
                        <div class="text-gray-600 dark:text-slate-400">Entropy</div>
                        <div class="font-semibold text-gray-900 dark:text-white" x-text="stats.entropy + ' bits'"></div>
                    </div>
                    <div>
                        <div class="text-gray-600 dark:text-slate-400">Crack Time</div>
                        <div class="font-semibold text-gray-900 dark:text-white" x-text="stats.crackTime"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Tips for Strong Passwords</h2>
        <ul class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>Length matters:</strong> Use at least 12 characters, preferably 16 or more</span>
            </li>
            <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>Use variety:</strong> Mix uppercase, lowercase, numbers, and special characters</span>
            </li>
            <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>Avoid common patterns:</strong> No dictionary words, personal info, or sequential characters</span>
            </li>
            <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>Unique for each account:</strong> Never reuse passwords across different sites</span>
            </li>
            <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>Use a password manager:</strong> Store passwords securely instead of remembering them all</span>
            </li>
        </ul>
    </div>
    
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-8">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-gray-700 dark:text-slate-300">
                <strong>Privacy Notice:</strong> Your password is checked locally in your browser and is never sent to any server or stored anywhere. This tool is completely private and secure.
            </div>
        </div>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Password Generator"
                description="Generate strong, secure passwords"
                icon="🔐"
                href="{{ url('/security-tools/password-generator') }}"
            />
            <x-tool-card 
                title="Hash Generator"
                description="Generate password hashes"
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
function passwordStrengthChecker() {
    return {
        password: '',
        showPassword: false,
        strength: {
            level: '',
            score: 0
        },
        criteria: {
            length: false,
            uppercase: false,
            lowercase: false,
            numbers: false,
            special: false
        },
        recommendations: [],
        stats: {
            uniqueChars: 0,
            entropy: 0,
            crackTime: ''
        },
        
        checkStrength() {
            if (!this.password) {
                this.resetAll();
                return;
            }
            
            this.checkCriteria();
            this.calculateScore();
            this.generateRecommendations();
            this.calculateStats();
        },
        
        checkCriteria() {
            this.criteria.length = this.password.length >= 8;
            this.criteria.uppercase = /[A-Z]/.test(this.password);
            this.criteria.lowercase = /[a-z]/.test(this.password);
            this.criteria.numbers = /[0-9]/.test(this.password);
            this.criteria.special = /[!@#$%^&*(),.?":{}|<>]/.test(this.password);
        },
        
        calculateScore() {
            let score = 0;
            
            // Length scoring
            if (this.password.length >= 8) score += 1;
            if (this.password.length >= 12) score += 1;
            if (this.password.length >= 16) score += 1;
            
            // Character variety scoring
            if (this.criteria.uppercase) score += 1;
            if (this.criteria.lowercase) score += 1;
            if (this.criteria.numbers) score += 1;
            if (this.criteria.special) score += 2;
            
            // Penalty for common patterns
            if (/(.)\1{2,}/.test(this.password)) score -= 1; // Repeated characters
            if (/123|abc|qwerty|password/i.test(this.password)) score -= 2; // Common patterns
            
            this.strength.score = Math.max(0, Math.min(10, score));
            
            // Determine level
            if (this.strength.score <= 2) this.strength.level = 'Very Weak';
            else if (this.strength.score <= 4) this.strength.level = 'Weak';
            else if (this.strength.score <= 6) this.strength.level = 'Fair';
            else if (this.strength.score <= 8) this.strength.level = 'Good';
            else if (this.strength.score <= 9) this.strength.level = 'Strong';
            else this.strength.level = 'Very Strong';
        },
        
        generateRecommendations() {
            this.recommendations = [];
            
            if (this.password.length < 12) {
                this.recommendations.push('Increase password length to at least 12 characters');
            }
            if (!this.criteria.uppercase) {
                this.recommendations.push('Add uppercase letters (A-Z)');
            }
            if (!this.criteria.lowercase) {
                this.recommendations.push('Add lowercase letters (a-z)');
            }
            if (!this.criteria.numbers) {
                this.recommendations.push('Add numbers (0-9)');
            }
            if (!this.criteria.special) {
                this.recommendations.push('Add special characters (!@#$%^&*)');
            }
            if (/(.)\1{2,}/.test(this.password)) {
                this.recommendations.push('Avoid repeating characters');
            }
            if (/123|abc|qwerty|password/i.test(this.password)) {
                this.recommendations.push('Avoid common patterns and dictionary words');
            }
        },
        
        calculateStats() {
            // Unique characters
            this.stats.uniqueChars = new Set(this.password).size;
            
            // Entropy calculation
            let charsetSize = 0;
            if (/[a-z]/.test(this.password)) charsetSize += 26;
            if (/[A-Z]/.test(this.password)) charsetSize += 26;
            if (/[0-9]/.test(this.password)) charsetSize += 10;
            if (/[^a-zA-Z0-9]/.test(this.password)) charsetSize += 32;
            
            this.stats.entropy = Math.floor(Math.log2(Math.pow(charsetSize, this.password.length)));
            
            // Crack time estimation (simplified)
            const combinations = Math.pow(charsetSize, this.password.length);
            const guessesPerSecond = 1e9; // 1 billion guesses per second
            const seconds = combinations / (2 * guessesPerSecond);
            
            if (seconds < 1) this.stats.crackTime = 'Instant';
            else if (seconds < 60) this.stats.crackTime = 'Seconds';
            else if (seconds < 3600) this.stats.crackTime = 'Minutes';
            else if (seconds < 86400) this.stats.crackTime = 'Hours';
            else if (seconds < 2592000) this.stats.crackTime = 'Days';
            else if (seconds < 31536000) this.stats.crackTime = 'Months';
            else if (seconds < 3153600000) this.stats.crackTime = 'Years';
            else this.stats.crackTime = 'Centuries';
        },
        
        resetAll() {
            this.strength = { level: '', score: 0 };
            this.criteria = { length: false, uppercase: false, lowercase: false, numbers: false, special: false };
            this.recommendations = [];
            this.stats = { uniqueChars: 0, entropy: 0, crackTime: '' };
        }
    }
}
</script>
@endpush
