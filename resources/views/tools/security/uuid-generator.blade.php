@extends('layouts.app')

@section('title', 'UUID Generator - Generate Unique Identifiers v4 | UtilityKit')
@section('meta_description', 'Free UUID v4 generator. Create unique identifiers for databases, APIs, and applications. Generate single or bulk UUIDs instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Security Tools', 'url' => url('/security-tools')],
        ['label' => 'UUID Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">UUID Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Generate UUID v4 (Universally Unique Identifiers) for databases, APIs, and applications. Create single or multiple UUIDs at once.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="uuidGenerator()">
            <!-- Quantity Selector -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Number of UUIDs to Generate
                </label>
                <select 
                    x-model.number="quantity"
                    class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-dark-border rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="1">1 UUID</option>
                    <option value="5">5 UUIDs</option>
                    <option value="10">10 UUIDs</option>
                    <option value="25">25 UUIDs</option>
                    <option value="50">50 UUIDs</option>
                    <option value="100">100 UUIDs</option>
                </select>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 mb-6">
                <button 
                    @click="generateUUIDs"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg transition-colors duration-150">
                    Generate UUID<span x-show="quantity > 1">s</span>
                </button>
                <button 
                    @click="copyAll"
                    x-show="uuids.length > 0"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    Copy All
                </button>
            </div>
            
            <!-- Generated UUIDs Display -->
            <div x-show="uuids.length > 0" x-cloak class="space-y-4">
                <!-- Single UUID Display -->
                <div x-show="uuids.length === 1" class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/20 border border-primary-200 dark:border-primary-800 rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <code class="text-lg font-mono text-primary-700 dark:text-primary-300" x-text="uuids[0]"></code>
                        <button 
                            @click="copySingle(uuids[0])"
                            class="p-2 text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 transition-colors"
                            title="Copy UUID">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Multiple UUIDs Display -->
                <div x-show="uuids.length > 1" class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                            Generated <span x-text="uuids.length"></span> UUIDs
                        </h3>
                        <button 
                            @click="copyAll"
                            class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 font-medium">
                            Copy All
                        </button>
                    </div>
                    <div class="max-h-96 overflow-y-auto space-y-2">
                        <template x-for="(uuid, index) in uuids" :key="index">
                            <div class="flex items-center justify-between bg-white dark:bg-slate-900 border border-gray-200 dark:border-dark-border rounded px-3 py-2 group">
                                <code class="text-sm font-mono text-gray-900 dark:text-white" x-text="uuid"></code>
                                <button 
                                    @click="copySingle(uuid)"
                                    class="opacity-0 group-hover:opacity-100 p-1 text-gray-600 hover:text-primary-600 dark:text-slate-400 dark:hover:text-primary-400 transition-all"
                                    title="Copy this UUID">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- UUID Information -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm text-gray-700 dark:text-slate-300">
                            <strong>Format:</strong> UUID v4 (Random) - 8-4-4-4-12 format with 122 random bits. Example: <code class="text-xs bg-white dark:bg-slate-900 px-1 py-0.5 rounded">550e8400-e29b-41d4-a716-446655440000</code>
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
                    <span class="font-medium" x-text="toastMessage"></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">What is a UUID?</h2>
        <div class="space-y-3 text-gray-700 dark:text-slate-300">
            <p>A UUID (Universally Unique Identifier) is a 128-bit number used to uniquely identify information in computer systems. UUID v4 uses random numbers to ensure uniqueness.</p>
            <p><strong>Format:</strong> UUIDs are typically displayed as 32 hexadecimal digits in groups: <code class="bg-gray-100 dark:bg-slate-800 px-2 py-1 rounded text-sm">xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx</code></p>
            <p><strong>Collision Probability:</strong> The chance of generating duplicate UUID v4s is astronomically small (about 1 in 2<sup>122</sup>), making them suitable for distributed systems.</p>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Common Use Cases</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-xl">💾</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Database Records</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Use as primary keys for distributed databases</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-xl">🔌</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">API Identifiers</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Unique IDs for REST API resources</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-xl">📁</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">File Names</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Generate unique file or directory names</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-xl">🎫</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Session IDs</h3>
                    <p class="text-sm text-gray-600 dark:text-slate-400">Track user sessions and transactions</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Select how many UUIDs you need (1-100)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click "Generate UUID" to create unique identifiers</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Copy individual UUIDs or all at once for bulk operations</span>
            </li>
        </ol>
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
                description="Generate MD5 and SHA-256 hashes"
                icon="#️⃣"
                href="{{ url('/security-tools/hash-generator') }}"
            />
            <x-tool-card 
                title="Base64 Encoder"
                description="Encode and decode Base64 strings"
                icon="🔤"
                href="{{ url('/security-tools/base64-encoder-decoder') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function uuidGenerator() {
    return {
        quantity: 1,
        uuids: [],
        showToast: false,
        toastMessage: '',
        
        init() {
            this.generateUUIDs();
        },
        
        generateUUIDs() {
            this.uuids = [];
            for (let i = 0; i < this.quantity; i++) {
                this.uuids.push(this.generateUUID());
            }
        },
        
        generateUUID() {
            // UUID v4 generation
            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                const r = Math.random() * 16 | 0;
                const v = c === 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });
        },
        
        async copySingle(uuid) {
            try {
                await navigator.clipboard.writeText(uuid);
                this.toastMessage = 'UUID copied to clipboard!';
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy UUID');
            }
        },
        
        async copyAll() {
            try {
                const text = this.uuids.join('\n');
                await navigator.clipboard.writeText(text);
                this.toastMessage = `${this.uuids.length} UUID${this.uuids.length > 1 ? 's' : ''} copied!`;
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            } catch (err) {
                alert('Failed to copy UUIDs');
            }
        }
    }
}
</script>
@endpush
