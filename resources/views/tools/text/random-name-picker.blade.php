@extends('layouts.app')

@section('title', 'Random Name Picker - Pick Random Names from List | UtilityKit')
@section('meta_description', 'Free random name picker tool. Paste a list of names and randomly pick winners for contests, raffles, and giveaways. Fair and unbiased selection.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Random Name Picker']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Random Name Picker</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Pick random names from your list. Perfect for contests, raffles, giveaways, and fair random selection.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="randomNamePicker()">
            <!-- Input Section -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Enter Names (one per line)
                </label>
                <textarea 
                    x-model="namesInput"
                    @input="updateNamesList"
                    rows="8"
                    placeholder="John Doe&#10;Jane Smith&#10;Bob Johnson&#10;Alice Williams&#10;...&#10;&#10;You can also paste comma-separated names"
                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
                <div class="mt-2 text-sm text-gray-600 dark:text-slate-400">
                    <span x-text="names.length"></span> name<span x-show="names.length !== 1">s</span> in the list
                </div>
            </div>
            
            <!-- Options -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Number of Winners to Pick
                </label>
                <input 
                    type="number" 
                    x-model.number="numberOfWinners"
                    min="1"
                    :max="names.length"
                    class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            
            <div class="space-y-3 mb-6">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="removeWinners"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Remove winners from list after picking
                    </span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        x-model="showAnimation"
                        class="w-5 h-5 text-primary-600 border-gray-300 dark:border-dark-border rounded focus:ring-2 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-slate-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                        Show selection animation
                    </span>
                </label>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="pickWinners"
                    :disabled="names.length === 0"
                    :class="names.length === 0 ? 'opacity-50 cursor-not-allowed' : ''"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    🎲 Pick Random Winner<span x-show="numberOfWinners > 1">s</span>
                </button>
                <button 
                    @click="clearAll"
                    class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                    Clear All
                </button>
            </div>
            
            <!-- Winners Display -->
            <div x-show="winners.length > 0" x-cloak class="mt-6">
                <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-emerald-700 dark:text-emerald-300 flex items-center gap-2">
                            🎉 Winner<span x-show="winners.length > 1">s</span>
                        </h3>
                        <button 
                            @click="copyWinners"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-300 dark:border-emerald-700 rounded-md hover:bg-emerald-200 dark:hover:bg-emerald-900/50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                            Copy
                        </button>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(winner, index) in winners" :key="index">
                            <div class="bg-white dark:bg-slate-900 border border-emerald-200 dark:border-emerald-800 rounded-lg p-4 flex items-center gap-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-emerald-200 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 rounded-full flex items-center justify-center font-bold" x-text="index + 1"></div>
                                <div class="flex-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="winner"></div>
                                <div class="text-2xl">🏆</div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            
            <!-- Animation Display -->
            <div x-show="isAnimating" x-cloak class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-8 max-w-md w-full mx-4 text-center">
                    <div class="text-6xl mb-4 animate-bounce">🎲</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Picking...</div>
                    <div class="text-lg text-primary-600 dark:text-primary-400 font-mono" x-text="currentAnimationName"></div>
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
                <span class="text-2xl">🎁</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Giveaways & Contests</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Fairly select winners for social media contests and giveaways</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">🎓</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Classroom</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Randomly call on students or create random groups</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">🏢</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Team Assignments</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Randomly assign tasks or select team members</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">🎰</span>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Raffles & Draws</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Pick raffle winners transparently and fairly</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Enter or paste names, one per line (or comma-separated)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Choose how many winners you want to pick</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Optionally enable animation for a more exciting reveal</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Click "Pick Random Winner" and see the results!</span>
            </li>
        </ol>
    </div>
    
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Random Number Generator"
                description="Generate random numbers in a range"
                icon="🔢"
                href="{{ url('/miscellaneous/random-number-generator') }}"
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
function randomNamePicker() {
    return {
        namesInput: '',
        names: [],
        numberOfWinners: 1,
        removeWinners: false,
        showAnimation: true,
        winners: [],
        isAnimating: false,
        currentAnimationName: '',
        showToast: false,
        
        updateNamesList() {
            // Support both newline and comma separation
            let namesList = this.namesInput
                .split(/[\n,]+/)
                .map(name => name.trim())
                .filter(name => name.length > 0);
            
            this.names = namesList;
            
            // Adjust numberOfWinners if it exceeds the list
            if (this.numberOfWinners > this.names.length) {
                this.numberOfWinners = this.names.length;
            }
        },
        
        async pickWinners() {
            if (this.names.length === 0) {
                alert('Please enter some names first');
                return;
            }
            
            if (this.numberOfWinners > this.names.length) {
                alert('Number of winners cannot exceed the number of names');
                return;
            }
            
            if (this.showAnimation) {
                await this.animateSelection();
            } else {
                this.selectWinners();
            }
        },
        
        async animateSelection() {
            this.isAnimating = true;
            const duration = 2000; // 2 seconds
            const interval = 100; // Update every 100ms
            const iterations = duration / interval;
            
            for (let i = 0; i < iterations; i++) {
                this.currentAnimationName = this.names[Math.floor(Math.random() * this.names.length)];
                await new Promise(resolve => setTimeout(resolve, interval));
            }
            
            this.isAnimating = false;
            this.selectWinners();
        },
        
        selectWinners() {
            const availableNames = [...this.names];
            this.winners = [];
            
            for (let i = 0; i < this.numberOfWinners; i++) {
                const randomIndex = Math.floor(Math.random() * availableNames.length);
                this.winners.push(availableNames[randomIndex]);
                availableNames.splice(randomIndex, 1);
            }
            
            if (this.removeWinners) {
                // Remove winners from the original list
                this.names = this.names.filter(name => !this.winners.includes(name));
                this.namesInput = this.names.join('\n');
            }
        },
        
        clearAll() {
            this.namesInput = '';
            this.names = [];
            this.winners = [];
            this.numberOfWinners = 1;
        },
        
        async copyWinners() {
            if (this.winners.length === 0) return;
            
            try {
                const text = this.winners.join('\n');
                await navigator.clipboard.writeText(text);
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy winners');
            }
        }
    }
}
</script>
@endpush
