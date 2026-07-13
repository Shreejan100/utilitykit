<header class="sticky top-0 z-50 bg-white/80 dark:bg-dark-surface/80 backdrop-blur-md border-b border-gray-200 dark:border-dark-border transition-colors duration-200" 
        x-data="{ scrolled: false }" 
        @scroll.window="scrolled = window.pageYOffset > 20"
        :class="scrolled ? 'shadow-sm' : ''">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-3">
            <!-- Logo -->
            <div class="flex items-center flex-shrink-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2 md:gap-3 group">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform duration-150">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-lg md:text-xl font-bold text-gray-900 dark:text-white">UtilityKit</span>
                </a>
            </div>
            
            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-6">
                <!-- Categories Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" 
                            class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-slate-300 dark:hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Categories
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         x-cloak
                         class="absolute left-0 mt-2 w-56 bg-white dark:bg-dark-surface rounded-lg shadow-lg border border-gray-200 dark:border-dark-border py-2">
                        <a href="{{ url('/text-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            📝 Text Tools
                        </a>
                        <a href="{{ url('/calculator-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            🧮 Calculator Tools
                        </a>
                        <a href="{{ url('/security-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            🔒 Security Tools
                        </a>
                        <a href="{{ url('/color-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            🎨 Color Tools
                        </a>
                        <a href="{{ url('/image-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            🖼️ Image Tools
                        </a>
                        <a href="{{ url('/qr-barcode-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            📱 QR & Barcode Tools
                        </a>
                        <a href="{{ url('/seo-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            🚀 SEO Tools
                        </a>
                        <a href="{{ url('/pdf-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            📄 PDF Tools
                        </a>
                        <a href="{{ url('/gaming-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            🎮 Gaming Tools
                        </a>
                        <a href="{{ url('/developer-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            💻 Developer Tools
                        </a>
                        <a href="{{ url('/student-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            🎓 Student Tools
                        </a>
                        <a href="{{ url('/finance-tools') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            💰 Finance Tools
                        </a>
                    </div>
                </div>
                
                <!-- Search Bar with Autocomplete -->
                <div class="relative flex-1 md:flex-none" x-data="{ 
                    searchQuery: '', 
                    showResults: false,
                    allTools: [
                        // Text Tools
                        { name: 'Word Counter', url: '/text-tools/word-counter', category: 'Text' },
                        { name: 'Case Converter', url: '/text-tools/case-converter', category: 'Text' },
                        { name: 'Character Counter', url: '/text-tools/character-counter', category: 'Text' },
                        { name: 'Lorem Ipsum Generator', url: '/text-tools/lorem-ipsum-generator', category: 'Text' },
                        { name: 'Stylish Font Generator', url: '/text-tools/stylish-font-generator', category: 'Text' },
                        { name: 'Invisible Character', url: '/text-tools/invisible-character', category: 'Text' },
                        { name: 'Bubble Text Generator', url: '/text-tools/bubble-text-generator', category: 'Text' },
                        { name: 'Zalgo Text Generator', url: '/text-tools/zalgo-text-generator', category: 'Text' },
                        { name: 'Text Manipulator', url: '/text-tools/text-manipulator', category: 'Text' },
                        // Calculator Tools
                        { name: 'Age Calculator', url: '/calculator-tools/age-calculator', category: 'Calculator' },
                        { name: 'Percentage Calculator', url: '/calculator-tools/percentage-calculator', category: 'Calculator' },
                        { name: 'BMI Calculator', url: '/calculator-tools/bmi-calculator', category: 'Calculator' },
                        // Security Tools
                        { name: 'Password Generator', url: '/security-tools/password-generator', category: 'Security' },
                        { name: 'UUID Generator', url: '/security-tools/uuid-generator', category: 'Security' },
                        { name: 'Base64 Encoder Decoder', url: '/security-tools/base64-encoder-decoder', category: 'Security' },
                        { name: 'Hash Generator', url: '/security-tools/hash-generator', category: 'Security' },
                        { name: 'JWT Decoder', url: '/security-tools/jwt-decoder', category: 'Security' },
                        // Color Tools
                        { name: 'Color Picker', url: '/color-tools/color-picker', category: 'Color' },
                        { name: 'Gradient Generator', url: '/color-tools/gradient-generator', category: 'Color' },
                        { name: 'HEX RGB Converter', url: '/color-tools/hex-rgb-converter', category: 'Color' },
                        // Image Tools
                        { name: 'Image Compressor', url: '/image-tools/image-compressor', category: 'Image' },
                        { name: 'Image Resizer', url: '/image-tools/image-resizer', category: 'Image' },
                        { name: 'Image Converter', url: '/image-tools/image-converter', category: 'Image' },
                        { name: 'Image Cropper', url: '/image-tools/image-cropper', category: 'Image' },
                        // QR & Barcode
                        { name: 'QR Code Generator', url: '/qr-barcode-tools/qr-code-generator', category: 'QR' },
                        { name: 'QR Code Scanner', url: '/qr-barcode-tools/qr-code-scanner', category: 'QR' },
                        { name: 'Barcode Generator', url: '/qr-barcode-tools/barcode-generator', category: 'QR' },
                        { name: 'Barcode Scanner', url: '/qr-barcode-tools/barcode-scanner', category: 'QR' },
                        // SEO Tools
                        { name: 'Meta Tag Generator', url: '/seo-tools/meta-tag-generator', category: 'SEO' },
                        { name: 'Robots.txt Generator', url: '/seo-tools/robots-txt-generator', category: 'SEO' },
                        { name: 'Keyword Density Checker', url: '/seo-tools/keyword-density-checker', category: 'SEO' },
                        { name: 'Sitemap Generator', url: '/seo-tools/sitemap-generator', category: 'SEO' },
                        // PDF Tools
                        { name: 'PDF Merger', url: '/pdf-tools/pdf-merger', category: 'PDF' },
                        { name: 'PDF Splitter', url: '/pdf-tools/pdf-splitter', category: 'PDF' },
                        { name: 'PDF to Word', url: '/pdf-tools/pdf-to-word', category: 'PDF' },
                        { name: 'Word to PDF', url: '/pdf-tools/word-to-pdf', category: 'PDF' },
                        // Gaming Tools
                        { name: 'PUBG Name Generator', url: '/gaming-tools/pubg-name-generator', category: 'Gaming' },
                        { name: 'Free Fire Name Generator', url: '/gaming-tools/free-fire-name-generator', category: 'Gaming' },
                        { name: 'BGMI Name Generator', url: '/gaming-tools/bgmi-name-generator', category: 'Gaming' },
                        { name: 'Clan Name Generator', url: '/gaming-tools/clan-name-generator', category: 'Gaming' },
                        // Developer Tools
                        { name: 'Regex Tester', url: '/developer-tools/regex-tester', category: 'Developer' },
                        { name: 'JSON Formatter', url: '/developer-tools/json-formatter', category: 'Developer' },
                        { name: 'Timestamp Converter', url: '/developer-tools/timestamp-converter', category: 'Developer' },
                        { name: 'CSS Formatter', url: '/developer-tools/css-formatter', category: 'Developer' },
                        { name: 'Cron Generator', url: '/developer-tools/cron-generator', category: 'Developer' },
                        { name: 'Code Minifier', url: '/developer-tools/code-minifier', category: 'Developer' },
                        // Student Tools
                        { name: 'CGPA Calculator', url: '/student-tools/cgpa-calculator', category: 'Student' },
                        { name: 'Attendance Calculator', url: '/student-tools/attendance-calculator', category: 'Student' },
                        { name: 'GPA Converter', url: '/student-tools/gpa-converter', category: 'Student' },
                        { name: 'Days Calculator', url: '/student-tools/days-calculator', category: 'Student' },
                        { name: 'Study Timer', url: '/student-tools/study-timer', category: 'Student' },
                        { name: 'Grade Calculator', url: '/student-tools/grade-calculator', category: 'Student' },
                        // Finance Tools
                        { name: 'SIP Calculator', url: '/finance-tools/sip-calculator', category: 'Finance' },
                        { name: 'Compound Interest', url: '/finance-tools/compound-interest', category: 'Finance' },
                        { name: 'GST Calculator', url: '/finance-tools/gst-calculator', category: 'Finance' },
                        { name: 'Discount Calculator', url: '/finance-tools/discount-calculator', category: 'Finance' },
                        { name: 'Salary Calculator', url: '/finance-tools/salary-calculator', category: 'Finance' }
                    ],
                    get filteredTools() {
                        if (!this.searchQuery) return [];
                        const query = this.searchQuery.toLowerCase();
                        
                        // Filter and score each tool
                        const scored = this.allTools
                            .map(tool => {
                                const nameLower = tool.name.toLowerCase();
                                const categoryLower = tool.category.toLowerCase();
                                let score = 0;
                                
                                // Exact match gets highest priority
                                if (nameLower === query) score = 1000;
                                else if (categoryLower === query) score = 900;
                                // Starts with query gets high priority
                                else if (nameLower.startsWith(query)) score = 500;
                                else if (categoryLower.startsWith(query)) score = 400;
                                // Word boundary match (matches whole words)
                                else if (nameLower.includes(' ' + query)) score = 300;
                                // Contains query anywhere
                                else if (nameLower.includes(query)) score = 200;
                                else if (categoryLower.includes(query)) score = 100;
                                
                                return { tool, score };
                            })
                            .filter(item => item.score > 0)
                            .sort((a, b) => b.score - a.score)
                            .map(item => item.tool)
                            .slice(0, 8);
                        
                        return scored;
                    }
                }" 
                @click.away="showResults = false">
                    <input type="text" 
                           x-model="searchQuery"
                           @focus="showResults = true"
                           @input="showResults = true"
                           placeholder="Search tools..." 
                           class="w-full md:w-64 px-4 py-2 pl-10 text-sm bg-gray-100 dark:bg-slate-800 border border-transparent rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white placeholder-gray-500 dark:placeholder-slate-400 transition-all">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    
                    <!-- Search Results Dropdown -->
                    <div x-show="showResults && filteredTools.length > 0" 
                         x-cloak
                         class="absolute top-full mt-2 left-0 right-0 md:w-96 md:left-auto md:right-auto bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg shadow-xl z-50 max-h-96 overflow-y-auto">
                        <template x-for="tool in filteredTools" :key="tool.url">
                            <a :href="tool.url" 
                               class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-700 border-b border-gray-100 dark:border-slate-700 last:border-b-0 transition-colors">
                                <div class="font-medium text-gray-900 dark:text-white" x-text="tool.name"></div>
                                <div class="text-xs text-gray-500 dark:text-slate-400" x-text="tool.category + ' Tools'"></div>
                            </a>
                        </template>
                    </div>
                    
                    <!-- No Results -->
                    <div x-show="showResults && searchQuery.length >= 1 && filteredTools.length === 0" 
                         x-cloak
                         class="absolute top-full mt-2 left-0 right-0 md:w-96 md:left-auto md:right-auto bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg shadow-xl z-50 p-4">
                        <p class="text-sm text-gray-500 dark:text-slate-400">No tools found for "<span x-text="searchQuery"></span>"</p>
                    </div>
                </div>
            </div>
            
            <!-- Right side: Dark Mode Toggle -->
            <div class="flex items-center gap-3">
                <button @click="darkMode = !darkMode" 
                        class="p-2 text-gray-600 hover:text-gray-900 dark:text-slate-400 dark:hover:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors"
                        aria-label="Toggle dark mode">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
                
                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="md:hidden p-2 text-gray-600 hover:text-gray-900 dark:text-slate-400 dark:hover:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700"
                        aria-label="Toggle mobile menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             x-cloak
             class="md:hidden py-4 border-t border-gray-200 dark:border-dark-border">
            
            <!-- Mobile Search (moved to top of mobile menu for better UX) -->
            <div class="px-3 mb-4" x-data="{ 
                searchQuery: '', 
                showResults: false,
                allTools: [
                    // Text Tools
                    { name: 'Word Counter', url: '/text-tools/word-counter', category: 'Text' },
                    { name: 'Case Converter', url: '/text-tools/case-converter', category: 'Text' },
                    { name: 'Character Counter', url: '/text-tools/character-counter', category: 'Text' },
                    { name: 'Lorem Ipsum Generator', url: '/text-tools/lorem-ipsum-generator', category: 'Text' },
                    { name: 'Stylish Font Generator', url: '/text-tools/stylish-font-generator', category: 'Text' },
                    { name: 'Invisible Character', url: '/text-tools/invisible-character', category: 'Text' },
                    { name: 'Bubble Text Generator', url: '/text-tools/bubble-text-generator', category: 'Text' },
                    { name: 'Zalgo Text Generator', url: '/text-tools/zalgo-text-generator', category: 'Text' },
                    { name: 'Text Manipulator', url: '/text-tools/text-manipulator', category: 'Text' },
                    // Calculator Tools
                    { name: 'Age Calculator', url: '/calculator-tools/age-calculator', category: 'Calculator' },
                    { name: 'Percentage Calculator', url: '/calculator-tools/percentage-calculator', category: 'Calculator' },
                    { name: 'BMI Calculator', url: '/calculator-tools/bmi-calculator', category: 'Calculator' },
                    // Security Tools
                    { name: 'Password Generator', url: '/security-tools/password-generator', category: 'Security' },
                    { name: 'UUID Generator', url: '/security-tools/uuid-generator', category: 'Security' },
                    { name: 'Base64 Encoder Decoder', url: '/security-tools/base64-encoder-decoder', category: 'Security' },
                    { name: 'Hash Generator', url: '/security-tools/hash-generator', category: 'Security' },
                    { name: 'JWT Decoder', url: '/security-tools/jwt-decoder', category: 'Security' },
                    // Color Tools
                    { name: 'Color Picker', url: '/color-tools/color-picker', category: 'Color' },
                    { name: 'Gradient Generator', url: '/color-tools/gradient-generator', category: 'Color' },
                    { name: 'HEX RGB Converter', url: '/color-tools/hex-rgb-converter', category: 'Color' },
                    // Image Tools
                    { name: 'Image Compressor', url: '/image-tools/image-compressor', category: 'Image' },
                    { name: 'Image Resizer', url: '/image-tools/image-resizer', category: 'Image' },
                    { name: 'Image Converter', url: '/image-tools/image-converter', category: 'Image' },
                    { name: 'Image Cropper', url: '/image-tools/image-cropper', category: 'Image' },
                    // QR & Barcode
                    { name: 'QR Code Generator', url: '/qr-barcode-tools/qr-code-generator', category: 'QR' },
                    { name: 'QR Code Scanner', url: '/qr-barcode-tools/qr-code-scanner', category: 'QR' },
                    { name: 'Barcode Generator', url: '/qr-barcode-tools/barcode-generator', category: 'QR' },
                    { name: 'Barcode Scanner', url: '/qr-barcode-tools/barcode-scanner', category: 'QR' },
                    // SEO Tools
                    { name: 'Meta Tag Generator', url: '/seo-tools/meta-tag-generator', category: 'SEO' },
                    { name: 'Robots.txt Generator', url: '/seo-tools/robots-txt-generator', category: 'SEO' },
                    { name: 'Keyword Density Checker', url: '/seo-tools/keyword-density-checker', category: 'SEO' },
                    { name: 'Sitemap Generator', url: '/seo-tools/sitemap-generator', category: 'SEO' },
                    // PDF Tools
                    { name: 'PDF Merger', url: '/pdf-tools/pdf-merger', category: 'PDF' },
                    { name: 'PDF Splitter', url: '/pdf-tools/pdf-splitter', category: 'PDF' },
                    { name: 'PDF to Word', url: '/pdf-tools/pdf-to-word', category: 'PDF' },
                    { name: 'Word to PDF', url: '/pdf-tools/word-to-pdf', category: 'PDF' },
                    // Gaming Tools
                    { name: 'PUBG Name Generator', url: '/gaming-tools/pubg-name-generator', category: 'Gaming' },
                    { name: 'Free Fire Name Generator', url: '/gaming-tools/free-fire-name-generator', category: 'Gaming' },
                    { name: 'BGMI Name Generator', url: '/gaming-tools/bgmi-name-generator', category: 'Gaming' },
                    { name: 'Clan Name Generator', url: '/gaming-tools/clan-name-generator', category: 'Gaming' },
                    // Developer Tools
                    { name: 'Regex Tester', url: '/developer-tools/regex-tester', category: 'Developer' },
                    { name: 'JSON Formatter', url: '/developer-tools/json-formatter', category: 'Developer' },
                    { name: 'Timestamp Converter', url: '/developer-tools/timestamp-converter', category: 'Developer' },
                    { name: 'CSS Formatter', url: '/developer-tools/css-formatter', category: 'Developer' },
                    { name: 'Cron Generator', url: '/developer-tools/cron-generator', category: 'Developer' },
                    { name: 'Code Minifier', url: '/developer-tools/code-minifier', category: 'Developer' },
                    // Student Tools
                    { name: 'CGPA Calculator', url: '/student-tools/cgpa-calculator', category: 'Student' },
                    { name: 'Attendance Calculator', url: '/student-tools/attendance-calculator', category: 'Student' },
                    { name: 'GPA Converter', url: '/student-tools/gpa-converter', category: 'Student' },
                    { name: 'Days Calculator', url: '/student-tools/days-calculator', category: 'Student' },
                    { name: 'Study Timer', url: '/student-tools/study-timer', category: 'Student' },
                    { name: 'Grade Calculator', url: '/student-tools/grade-calculator', category: 'Student' },
                    // Finance Tools
                    { name: 'SIP Calculator', url: '/finance-tools/sip-calculator', category: 'Finance' },
                    { name: 'Compound Interest', url: '/finance-tools/compound-interest', category: 'Finance' },
                    { name: 'GST Calculator', url: '/finance-tools/gst-calculator', category: 'Finance' },
                    { name: 'Discount Calculator', url: '/finance-tools/discount-calculator', category: 'Finance' },
                    { name: 'Salary Calculator', url: '/finance-tools/salary-calculator', category: 'Finance' }
                ],
                get filteredTools() {
                    if (!this.searchQuery) return [];
                    const query = this.searchQuery.toLowerCase();
                    
                    // Filter and score each tool
                    const scored = this.allTools
                        .map(tool => {
                            const nameLower = tool.name.toLowerCase();
                            const categoryLower = tool.category.toLowerCase();
                            let score = 0;
                            
                            // Exact match gets highest priority
                            if (nameLower === query) score = 1000;
                            else if (categoryLower === query) score = 900;
                            // Starts with query gets high priority
                            else if (nameLower.startsWith(query)) score = 500;
                            else if (categoryLower.startsWith(query)) score = 400;
                            // Word boundary match (matches whole words)
                            else if (nameLower.includes(' ' + query)) score = 300;
                            // Contains query anywhere
                            else if (nameLower.includes(query)) score = 200;
                            else if (categoryLower.includes(query)) score = 100;
                            
                            return { tool, score };
                        })
                        .filter(item => item.score > 0)
                        .sort((a, b) => b.score - a.score)
                        .map(item => item.tool)
                        .slice(0, 8);
                    
                    return scored;
                }
            }" @click.away="showResults = false">
                <div class="relative">
                    <input type="text" 
                           x-model="searchQuery"
                           @focus="showResults = true"
                           @input="showResults = true"
                           placeholder="Search 65 tools..." 
                           class="w-full px-4 py-2.5 pl-10 text-sm bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent dark:text-white placeholder-gray-500 dark:placeholder-slate-400">
                    <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    
                    <!-- Mobile Search Results -->
                    <div x-show="showResults && filteredTools.length > 0" 
                         x-cloak
                         class="absolute top-full mt-2 left-0 right-0 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg shadow-xl z-50 max-h-80 overflow-y-auto">
                        <template x-for="tool in filteredTools" :key="tool.url">
                            <a :href="tool.url" 
                               class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-700 border-b border-gray-100 dark:border-slate-700 last:border-b-0">
                                <div class="font-medium text-gray-900 dark:text-white" x-text="tool.name"></div>
                                <div class="text-xs text-gray-500 dark:text-slate-400" x-text="tool.category + ' Tools'"></div>
                            </a>
                        </template>
                    </div>
                    
                    <!-- No Results -->
                    <div x-show="showResults && searchQuery.length >= 1 && filteredTools.length === 0" 
                         x-cloak
                         class="absolute top-full mt-2 left-0 right-0 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg shadow-xl z-50 p-4">
                        <p class="text-sm text-gray-500 dark:text-slate-400">No tools found for "<span x-text="searchQuery"></span>"</p>
                    </div>
                </div>
            </div>
            
            <div class="space-y-1">
                <a href="{{ url('/text-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    📝 Text Tools
                </a>
                <a href="{{ url('/calculator-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    🧮 Calculator Tools
                </a>
                <a href="{{ url('/security-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    🔒 Security Tools
                </a>
                <a href="{{ url('/color-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    🎨 Color Tools
                </a>
                <a href="{{ url('/image-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    🖼️ Image Tools
                </a>
                <a href="{{ url('/qr-barcode-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    📱 QR & Barcode Tools
                </a>
                <a href="{{ url('/seo-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    🚀 SEO Tools
                </a>
                <a href="{{ url('/pdf-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    📄 PDF Tools
                </a>
                <a href="{{ url('/gaming-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    🎮 Gaming Tools
                </a>
                <a href="{{ url('/developer-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    💻 Developer Tools
                </a>
                <a href="{{ url('/student-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    🎓 Student Tools
                </a>
                <a href="{{ url('/finance-tools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-lg">
                    💰 Finance Tools
                </a>
            </div>
        </div>
    </nav>
</header>
