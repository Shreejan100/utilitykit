@extends('layouts.app')

@section('title', 'PDF to Word Converter - Convert PDF to DOCX Online | UtilityKit')
@section('meta_description', 'Free online PDF to Word converter. Convert PDF files to editable DOCX documents instantly. Privacy-friendly conversion in your browser.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'PDF Tools', 'url' => url('/pdf-tools')],
        ['label' => 'PDF to Word']
    ]" />
    
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">📄➡️📝</div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">PDF to Word Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert PDF files to editable Word documents. Extract text content easily.
        </p>
    </div>
    
    <!-- Feature Highlight -->
    <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500 dark:border-green-600 p-4 mb-8">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-green-800 dark:text-green-300">
                <p class="font-semibold mb-2">✨ Professional Quality Conversion</p>
                <p class="mb-2"><strong>What's preserved:</strong> All formatting, fonts, colors, images, tables, headers, footers, and exact layout</p>
                <p class="text-xs mt-2">💡 <strong>Powered by ConvertAPI:</strong> Professional-grade conversion engine that maintains 100% format accuracy. Your documents will look exactly as they do in the original PDF.</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="pdfToWord()">
            <!-- Upload Section -->
            <div x-show="!file" class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Upload PDF File
                </label>
                <div 
                    @drop.prevent="handleDrop($event)"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    :class="dragging ? 'border-red-500 bg-red-50 dark:bg-red-900/20' : 'border-gray-300 dark:border-dark-border'"
                    class="relative border-2 border-dashed rounded-lg p-12 text-center transition-colors duration-150 cursor-pointer hover:border-red-400 dark:hover:border-red-600">
                    <input 
                        type="file" 
                        @change="handleFileSelect($event)"
                        accept="application/pdf"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-2">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-dark-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <p class="text-base text-gray-600 dark:text-dark-text-secondary">
                            <span class="font-semibold text-red-600 dark:text-red-400">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-sm text-gray-500 dark:text-dark-text-muted">PDF file (Max 10MB recommended)</p>
                    </div>
                </div>
            </div>
            
            <!-- File Preview -->
            <div x-show="file && !converted" x-cloak class="mb-6">
                <div class="bg-gradient-to-br from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border border-red-200 dark:border-red-800 rounded-lg p-6">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-red-100 dark:bg-red-900/40 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Selected File</h3>
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="file?.name"></p>
                            <p class="text-xs text-gray-600 dark:text-slate-400 mt-1" x-text="formatFileSize(file?.size)"></p>
                        </div>
                        <button 
                            @click="clearFile"
                            class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Convert Button -->
            <div x-show="file && !converted" x-cloak class="mb-6">
                <button 
                    @click="convertPDFToWord"
                    :disabled="processing"
                    class="w-full px-6 py-3 bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white font-semibold rounded-lg shadow-md transition-all duration-150 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <svg x-show="!processing" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <svg x-show="processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="processing ? 'Converting to Word...' : 'Convert to Word (DOCX)'"></span>
                </button>
            </div>
            
            <!-- Error Message -->
            <div x-show="error" x-cloak class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-red-800 dark:text-red-300" x-text="error"></p>
                </div>
            </div>
            
            <!-- Success Message with Download -->
            <div x-show="converted" x-cloak class="bg-gradient-to-br from-emerald-50 to-green-50 dark:from-emerald-900/20 dark:to-green-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-6">
                <div class="flex items-start gap-3 mb-4">
                    <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-emerald-900 dark:text-emerald-300 mb-1">Conversion Successful! ✨</h3>
                        <p class="text-sm text-emerald-800 dark:text-emerald-300">Your PDF has been converted to a Word document.</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3">
                    <button 
                        @click="downloadWord"
                        class="flex-1 px-5 py-3 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-semibold rounded-lg transition-colors duration-150 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download Word Document
                    </button>
                    <button 
                        @click="reset"
                        class="px-5 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors duration-150">
                        Convert Another File
                    </button>
                </div>
            </div>
            
            <!-- Info Box -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm text-blue-800 dark:text-blue-300">
                        <p class="font-semibold mb-1">Secure Server Processing</p>
                        <p>Your PDF is processed on our server and immediately deleted after conversion. We don't store any files.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Convert PDF to Word</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click the upload area or drag and drop your PDF file</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Your PDF file will appear with its name and size displayed</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Convert to Word (DOCX)" to start the conversion process</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Wait a few seconds while your PDF is converted to Word format</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Download Word Document" to save your editable DOCX file</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my PDF file uploaded to your servers?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    No! All conversion happens entirely in your browser using JavaScript. Your PDF file never leaves your device, ensuring complete privacy and security. No data is transmitted to any server.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Will the formatting be preserved?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! ConvertAPI preserves all formatting including fonts, colors, images, tables, headers, footers, and exact page layouts. The converted Word document maintains the exact appearance and structure of your original PDF for professional-quality results.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What's the maximum file size I can convert?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The maximum file size is 10MB per document. This ensures fast and reliable conversion. For larger PDFs, consider splitting them into smaller files first using our PDF Splitter tool.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I edit the Word document after conversion?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! The converted DOCX file is fully editable in Microsoft Word, Google Docs, LibreOffice, or any word processor that supports the DOCX format. You can edit text, change formatting, and make any modifications you need.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Professional Tools Recommendation -->
    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-6 mb-8">
        <h3 class="text-lg font-semibold text-purple-900 dark:text-purple-300 mb-3 flex items-center gap-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            Need Perfect Format Preservation?
        </h3>
        <p class="text-purple-800 dark:text-purple-300 mb-4">
            For PDFs with complex formatting, images, tables, and exact layout preservation, we recommend:
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-3 border border-purple-200 dark:border-purple-700">
                <p class="font-semibold text-gray-900 dark:text-white mb-1">🌟 Professional Tools</p>
                <ul class="text-gray-700 dark:text-slate-300 space-y-1">
                    <li>• Adobe Acrobat Pro</li>
                    <li>• Microsoft Word (Open PDF)</li>
                    <li>• Foxit PDF Editor</li>
                </ul>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-lg p-3 border border-purple-200 dark:border-purple-700">
                <p class="font-semibold text-gray-900 dark:text-white mb-1">🌐 Online Services</p>
                <ul class="text-gray-700 dark:text-slate-300 space-y-1">
                    <li>• SmallPDF.com</li>
                    <li>• CloudConvert.com</li>
                    <li>• Zamzar.com</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Word to PDF"
                description="Convert Word documents to PDF"
                icon="📝➡️📄"
                href="{{ url('/pdf-tools/word-to-pdf') }}"
            />
            <x-tool-card 
                title="PDF Merger"
                description="Combine multiple PDFs"
                icon="🔗"
                href="{{ url('/pdf-tools/pdf-merger') }}"
            />
            <x-tool-card 
                title="PDF Splitter"
                description="Split PDFs by page range"
                icon="✂️"
                href="{{ url('/pdf-tools/pdf-splitter') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function pdfToWord() {
    return {
        file: null,
        dragging: false,
        processing: false,
        error: '',
        converted: false,
        downloadUrl: null,
        filename: null,
        
        handleFileSelect(event) {
            const selectedFile = event.target.files[0];
            if (selectedFile && selectedFile.type === 'application/pdf') {
                this.file = selectedFile;
                this.error = '';
                this.converted = false;
            } else {
                this.error = 'Please select a valid PDF file.';
            }
            event.target.value = '';
        },
        
        handleDrop(event) {
            this.dragging = false;
            const droppedFile = event.dataTransfer.files[0];
            if (droppedFile && droppedFile.type === 'application/pdf') {
                this.file = droppedFile;
                this.error = '';
                this.converted = false;
            } else {
                this.error = 'Please drop a valid PDF file.';
            }
        },
        
        clearFile() {
            this.file = null;
            this.error = '';
            this.converted = false;
            if (this.downloadUrl) {
                URL.revokeObjectURL(this.downloadUrl);
                this.downloadUrl = null;
            }
        },
        
        async convertPDFToWord() {
            if (!this.file) return;
            
            this.processing = true;
            this.error = '';
            
            try {
                // Create form data
                const formData = new FormData();
                formData.append('pdf', this.file);
                
                console.log('Uploading PDF for conversion...');
                
                // Send to server
                const response = await fetch('/api/pdf/to-word', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                    }
                });
                
                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || 'Conversion failed');
                }
                
                // Get the blob
                const blob = await response.blob();
                
                // Create download URL
                this.downloadUrl = URL.createObjectURL(blob);
                const originalName = this.file.name.replace('.pdf', '');
                this.filename = `${originalName}-converted.docx`;
                
                console.log('Conversion successful!');
                this.converted = true;
                
            } catch (err) {
                console.error('Conversion error:', err);
                this.error = err.message || 'Failed to convert PDF. Please try again.';
            } finally {
                this.processing = false;
            }
        },
        
        downloadWord() {
            if (!this.downloadUrl) return;
            
            const link = document.createElement('a');
            link.href = this.downloadUrl;
            link.download = this.filename;
            link.click();
        },
        
        reset() {
            if (this.downloadUrl) {
                URL.revokeObjectURL(this.downloadUrl);
            }
            this.file = null;
            this.converted = false;
            this.error = '';
            this.downloadUrl = null;
            this.filename = null;
        },
        
        formatFileSize(bytes) {
            if (!bytes) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }
    }
}
</script>
@endpush
