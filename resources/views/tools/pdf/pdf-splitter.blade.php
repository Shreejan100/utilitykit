@extends('layouts.app')

@section('title', 'PDF Splitter - Split PDF by Page Range | UtilityKit')
@section('meta_description', 'Free online PDF splitter. Extract pages or split PDF by page range. All processing in your browser.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'PDF Tools', 'url' => url('/pdf-tools')],
        ['label' => 'PDF Splitter']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">PDF Splitter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Split PDF files by page range or extract specific pages. Fast and secure in your browser.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="pdfSplitter()">
            <!-- Upload Section -->
            <div x-show="!file" class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Upload PDF File
                </label>
                <div 
                    @drop.prevent="handleDrop($event)"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    :class="dragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-300 dark:border-dark-border'"
                    class="relative border-2 border-dashed rounded-lg p-12 text-center transition-colors duration-150 cursor-pointer hover:border-primary-400 dark:hover:border-primary-600">
                    <input 
                        type="file" 
                        @change="handleFileSelect($event)"
                        accept="application/pdf"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-2">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-dark-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-base text-gray-600 dark:text-dark-text-secondary">
                            <span class="font-semibold text-primary-600 dark:text-primary-400">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-sm text-gray-500 dark:text-dark-text-muted">PDF file (no size limit)</p>
                    </div>
                </div>
            </div>
            
            <!-- File Info -->
            <div x-show="file" x-cloak class="mb-6">
                <div class="bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white" x-text="file?.name"></p>
                                <p class="text-sm text-gray-500 dark:text-slate-400">
                                    <span x-text="pageCount"></span> pages • <span x-text="formatFileSize(file?.size || 0)"></span>
                                </p>
                            </div>
                        </div>
                        <button 
                            @click="reset"
                            class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Split Mode Selection -->
            <div x-show="file" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Split Mode
                </label>
                <select 
                    x-model="splitMode"
                    class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="range">Extract Page Range (e.g., pages 1-5)</option>
                    <option value="custom">Extract Specific Pages (e.g., 1, 3, 5)</option>
                    <option value="split">Split Every N Pages</option>
                </select>
            </div>
            
            <!-- Range Input -->
            <div x-show="file && splitMode === 'range'" x-cloak class="mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            From Page
                        </label>
                        <input 
                            type="number"
                            x-model.number="startPage"
                            min="1"
                            :max="pageCount"
                            class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                            To Page
                        </label>
                        <input 
                            type="number"
                            x-model.number="endPage"
                            :min="startPage"
                            :max="pageCount"
                            class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
            </div>
            
            <!-- Custom Pages Input -->
            <div x-show="file && splitMode === 'custom'" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Page Numbers (comma-separated)
                </label>
                <input 
                    type="text"
                    x-model="customPages"
                    placeholder="e.g., 1, 3, 5, 7"
                    class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                    Enter page numbers separated by commas (1-<span x-text="pageCount"></span>)
                </p>
            </div>
            
            <!-- Split Every N Pages -->
            <div x-show="file && splitMode === 'split'" x-cloak class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Pages per File
                </label>
                <input 
                    type="number"
                    x-model.number="pagesPerFile"
                    min="1"
                    :max="pageCount"
                    class="w-full px-4 py-2.5 border border-gray-300 dark:border-dark-border bg-white dark:bg-slate-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                    Split into files with <span x-text="pagesPerFile"></span> pages each
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div x-show="file" x-cloak class="flex items-center gap-3 mb-6">
                <button 
                    @click="splitPDF"
                    :disabled="processing"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-lg shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                    <svg x-show="!processing" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                    </svg>
                    <svg x-show="processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="processing ? 'Splitting...' : 'Split PDF'"></span>
                </button>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <p class="text-sm text-red-800 dark:text-red-300" x-text="error"></p>
            </div>
            
            <!-- Success Message -->
            <div x-show="splitFiles.length > 0" x-cloak class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-6">
                <div class="flex items-start gap-3 mb-4">
                    <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-emerald-900 dark:text-emerald-300 mb-2">
                            PDF Split Successfully!
                        </h3>
                        <p class="text-sm text-emerald-800 dark:text-emerald-300 mb-4">
                            Created <span x-text="splitFiles.length"></span> <span x-text="splitFiles.length === 1 ? 'file' : 'files'"></span>
                        </p>
                        <div class="space-y-2 mb-4">
                            <template x-for="(splitFile, index) in splitFiles" :key="index">
                                <button 
                                    @click="downloadSplitFile(index)"
                                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-emerald-200 dark:border-emerald-700 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-900/30 transition-colors flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="splitFile.name"></span>
                                    </div>
                                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use the PDF Splitter</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click the upload area or drag and drop your PDF file</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>View the file information including total page count</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Choose your split mode: range, custom pages, or split every N pages</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Enter the page numbers or range you want to extract</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Split PDF" to process the file</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">6</span>
                <span>Download each split PDF file individually</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my PDF file secure?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! All PDF splitting happens entirely in your browser. Your file never leaves your device and is not uploaded to any server. Complete privacy guaranteed.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the difference between split modes?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Range mode extracts consecutive pages (e.g., 1-5). Custom mode lets you pick specific pages (e.g., 1, 3, 5). Split mode divides the PDF into equal chunks (e.g., every 10 pages).
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I extract the same page multiple times?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, in custom mode you can list the same page number multiple times (e.g., 1, 1, 2, 3, 3) and it will create a PDF with duplicated pages.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is there a limit on PDF size?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No server-side limits! The constraint is only your browser's available memory. Most browsers handle PDFs up to 100-200MB. Very large files may take longer to process.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="PDF Merger"
                description="Combine multiple PDFs into one"
                icon="🔗"
                href="{{ url('/pdf-tools/pdf-merger') }}"
            />
            <x-tool-card 
                title="Image Converter"
                description="Convert between image formats"
                icon="🔄"
                href="{{ url('/image-tools/image-converter') }}"
            />
            <x-tool-card 
                title="Image Compressor"
                description="Reduce image file sizes"
                icon="🗜️"
                href="{{ url('/image-tools/image-compressor') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
<script>
function pdfSplitter() {
    return {
        file: null,
        pdfDoc: null,
        pageCount: 0,
        dragging: false,
        processing: false,
        error: '',
        splitMode: 'range',
        startPage: 1,
        endPage: 1,
        customPages: '',
        pagesPerFile: 1,
        splitFiles: [],
        
        async handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                await this.loadPDF(file);
            }
            event.target.value = '';
        },
        
        async handleDrop(event) {
            this.dragging = false;
            const file = event.dataTransfer.files[0];
            if (file && file.type === 'application/pdf') {
                await this.loadPDF(file);
            } else {
                this.error = 'Please select a PDF file.';
                setTimeout(() => this.error = '', 3000);
            }
        },
        
        async loadPDF(file) {
            this.error = '';
            this.file = file;
            this.splitFiles = [];
            
            try {
                const arrayBuffer = await file.arrayBuffer();
                const { PDFDocument } = PDFLib;
                this.pdfDoc = await PDFDocument.load(arrayBuffer);
                this.pageCount = this.pdfDoc.getPageCount();
                this.endPage = this.pageCount;
            } catch (err) {
                this.error = 'Failed to load PDF. Please ensure the file is valid.';
                console.error(err);
                this.file = null;
            }
        },
        
        async splitPDF() {
            if (!this.pdfDoc) return;
            
            this.processing = true;
            this.error = '';
            this.splitFiles = [];
            
            try {
                const { PDFDocument } = PDFLib;
                
                if (this.splitMode === 'range') {
                    // Extract page range
                    if (this.startPage < 1 || this.endPage > this.pageCount || this.startPage > this.endPage) {
                        throw new Error('Invalid page range');
                    }
                    
                    const newPdf = await PDFDocument.create();
                    const pages = await newPdf.copyPages(
                        this.pdfDoc, 
                        Array.from({ length: this.endPage - this.startPage + 1 }, (_, i) => this.startPage - 1 + i)
                    );
                    pages.forEach(page => newPdf.addPage(page));
                    
                    const pdfBytes = await newPdf.save();
                    this.splitFiles.push({
                        name: `pages-${this.startPage}-${this.endPage}.pdf`,
                        bytes: pdfBytes
                    });
                    
                } else if (this.splitMode === 'custom') {
                    // Extract specific pages
                    const pageNumbers = this.customPages
                        .split(',')
                        .map(n => parseInt(n.trim()))
                        .filter(n => n >= 1 && n <= this.pageCount);
                    
                    if (pageNumbers.length === 0) {
                        throw new Error('Please enter valid page numbers');
                    }
                    
                    const newPdf = await PDFDocument.create();
                    const pages = await newPdf.copyPages(this.pdfDoc, pageNumbers.map(n => n - 1));
                    pages.forEach(page => newPdf.addPage(page));
                    
                    const pdfBytes = await newPdf.save();
                    this.splitFiles.push({
                        name: `pages-${pageNumbers.join('-')}.pdf`,
                        bytes: pdfBytes
                    });
                    
                } else if (this.splitMode === 'split') {
                    // Split every N pages
                    if (this.pagesPerFile < 1) {
                        throw new Error('Pages per file must be at least 1');
                    }
                    
                    for (let i = 0; i < this.pageCount; i += this.pagesPerFile) {
                        const newPdf = await PDFDocument.create();
                        const endIdx = Math.min(i + this.pagesPerFile, this.pageCount);
                        const pages = await newPdf.copyPages(
                            this.pdfDoc,
                            Array.from({ length: endIdx - i }, (_, idx) => i + idx)
                        );
                        pages.forEach(page => newPdf.addPage(page));
                        
                        const pdfBytes = await newPdf.save();
                        const partNum = Math.floor(i / this.pagesPerFile) + 1;
                        this.splitFiles.push({
                            name: `split-part-${partNum}.pdf`,
                            bytes: pdfBytes
                        });
                    }
                }
                
            } catch (err) {
                this.error = err.message || 'Failed to split PDF. Please check your input.';
                console.error(err);
            } finally {
                this.processing = false;
            }
        },
        
        downloadSplitFile(index) {
            const splitFile = this.splitFiles[index];
            if (!splitFile) return;
            
            const blob = new Blob([splitFile.bytes], { type: 'application/pdf' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = splitFile.name;
            link.click();
            URL.revokeObjectURL(url);
        },
        
        reset() {
            this.file = null;
            this.pdfDoc = null;
            this.pageCount = 0;
            this.splitMode = 'range';
            this.startPage = 1;
            this.endPage = 1;
            this.customPages = '';
            this.pagesPerFile = 1;
            this.splitFiles = [];
            this.error = '';
        },
        
        formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }
    }
}
</script>
@endpush
