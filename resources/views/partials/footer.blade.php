<footer class="bg-gray-900 dark:bg-slate-950 text-gray-300 border-t border-gray-800 dark:border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand Section -->
            <div class="col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-white">UtilityKit</span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Professional online tools for everyday tasks. Fast, free, and built with privacy in mind.
                </p>
            </div>
            
            <!-- Categories Column -->
            <div>
                <h3 class="text-white font-semibold mb-4">Categories</h3>
                <ul class="space-y-2">
                    <li><a href="{{ url('/text-tools') }}" class="text-sm hover:text-primary-400 transition-colors">Text Tools</a></li>
                    <li><a href="{{ url('/calculator-tools') }}" class="text-sm hover:text-primary-400 transition-colors">Calculator Tools</a></li>
                    <li><a href="{{ url('/security-tools') }}" class="text-sm hover:text-primary-400 transition-colors">Security Tools</a></li>
                    <li><a href="{{ url('/color-tools') }}" class="text-sm hover:text-primary-400 transition-colors">Color Tools</a></li>
                </ul>
            </div>
            
            <!-- Popular Tools Column -->
            <div>
                <h3 class="text-white font-semibold mb-4">Popular Tools</h3>
                <ul class="space-y-2">
                    <li><a href="{{ url('/text-tools/word-counter') }}" class="text-sm hover:text-primary-400 transition-colors">Word Counter</a></li>
                    <li><a href="{{ url('/security-tools/password-generator') }}" class="text-sm hover:text-primary-400 transition-colors">Password Generator</a></li>
                    <li><a href="{{ url('/image-tools/image-compressor') }}" class="text-sm hover:text-primary-400 transition-colors">Image Compressor</a></li>
                    <li><a href="{{ url('/qr-barcode-tools/qr-code-generator') }}" class="text-sm hover:text-primary-400 transition-colors">QR Code Generator</a></li>
                </ul>
            </div>
            
            <!-- More Tools Column -->
            <div>
                <h3 class="text-white font-semibold mb-4">More Tools</h3>
                <ul class="space-y-2">
                    <li><a href="{{ url('/image-tools') }}" class="text-sm hover:text-primary-400 transition-colors">Image Tools</a></li>
                    <li><a href="{{ url('/qr-barcode-tools') }}" class="text-sm hover:text-primary-400 transition-colors">QR & Barcode</a></li>
                    <li><a href="{{ url('/seo-tools') }}" class="text-sm hover:text-primary-400 transition-colors">SEO Tools</a></li>
                    <li><a href="{{ url('/pdf-tools') }}" class="text-sm hover:text-primary-400 transition-colors">PDF Tools</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="mt-12 pt-8 border-t border-gray-800 dark:border-slate-900 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} UtilityKit. All tools are free to use.
            </p>
            <div class="flex items-center gap-6">
                <a href="#" class="text-sm text-gray-500 hover:text-primary-400 transition-colors">Privacy Policy</a>
                <a href="#" class="text-sm text-gray-500 hover:text-primary-400 transition-colors">Terms of Service</a>
                <a href="#" class="text-sm text-gray-500 hover:text-primary-400 transition-colors">Contact</a>
            </div>
        </div>
    </div>
</footer>
