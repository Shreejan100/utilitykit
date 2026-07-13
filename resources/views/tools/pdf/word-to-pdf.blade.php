@extends('layouts.app')

@section('title', 'Word to PDF Converter - Convert DOCX to PDF Online | UtilityKit')
@section('meta_description', 'Free online Word to PDF converter. Convert DOCX documents to PDF format instantly. Privacy-friendly conversion in your browser.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'PDF Tools', 'url' => url('/pdf-tools')],
        ['label' => 'Word to PDF']
    ]" />
    
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">📝➡️📄</div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">Word to PDF Converter</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Convert Word documents (DOCX) to PDF format. Create professional PDFs instantly.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <div x-data="wordToPdf()">
            <!-- Upload Section -->
            <div x-show="!file" class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Upload Word File
                </label>
                <div 
                    @drop.prevent="handleDrop($event)"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    :class="dragging ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-dark-border'"
                    class="relative border-2 border-dashed rounded-lg p-12 text-center transition-colors duration-150 cursor-pointer hover:border-blue-400 dark:hover:border-blue-600">
                    <input 
                        type="file" 
                        @change="handleFileSelect($event)"
                        accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-2">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-dark-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-base text-gray-600 dark:text-dark-text-secondary">
                            <span class="font-semibold text-blue-600 dark:text-blue-400">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-sm text-gray-500 dark:text-dark-text-muted">DOCX file (Max 10MB recommended)</p>
                    </div>
                </div>
            </div>
            
            <!-- File Preview -->
            <div x-show="file && !converted" x-cloak class="mb-6">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/40 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
                            class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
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
                    @click="convertWordToPdf"
                    :disabled="processing"
                    class="w-full px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg shadow-md transition-all duration-150 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <svg x-show="!processing" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <svg x-show="processing" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="processing ? 'Converting to PDF...' : 'Convert to PDF'"></span>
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
                        <p class="text-sm text-emerald-800 dark:text-emerald-300">Your Word document has been converted to PDF.</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3">
                    <button 
                        @click="downloadPdf"
                        class="flex-1 px-5 py-3 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-semibold rounded-lg transition-colors duration-150 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download PDF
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
                        <p class="font-semibold mb-1">Professional Conversion</p>
                        <p>Your document is converted on ConvertAPI servers with perfect format preservation. Files are deleted immediately after conversion.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How to Use -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Convert Word to PDF</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Click the upload area or drag and drop your DOCX file</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Your Word file will appear with its name and size displayed</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click "Convert to PDF" to start the conversion process</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Wait a few seconds while your Word document is converted to PDF</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>Click "Download PDF" to save your professional PDF document</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is my Word document uploaded to your servers?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Your Word document is uploaded to ConvertAPI servers for professional conversion with perfect format preservation. The file is automatically deleted after conversion for your privacy and security.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Will the formatting be preserved in the PDF?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! ConvertAPI preserves all formatting including fonts, colors, images, tables, headers, footers, and page layouts. The resulting PDF is a professional-quality conversion that maintains the exact appearance of your Word document.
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
                    The maximum file size is 10MB per document. This limit ensures fast processing times. For larger documents, consider splitting them into smaller files or compressing images within the Word document before conversion.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I convert DOC files (older Word format)?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    This tool currently supports DOCX files (Office 2007+). For DOC files, please open them in Word and save as DOCX first, then convert. Most modern word processors can do this conversion easily.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="PDF to Word"
                description="Convert PDF to editable Word"
                icon="📄➡️📝"
                href="{{ url('/pdf-tools/pdf-to-word') }}"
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
function wordToPdf() {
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
            if (selectedFile && (selectedFile.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' || selectedFile.name.endsWith('.docx'))) {
                this.file = selectedFile;
                this.error = '';
                this.converted = false;
            } else {
                this.error = 'Please select a valid DOCX file.';
            }
            event.target.value = '';
        },
        
        handleDrop(event) {
            this.dragging = false;
            const droppedFile = event.dataTransfer.files[0];
            if (droppedFile && (droppedFile.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' || droppedFile.name.endsWith('.docx'))) {
                this.file = droppedFile;
                this.error = '';
                this.converted = false;
            } else {
                this.error = 'Please drop a valid DOCX file.';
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
        
        async convertWordToPdf() {
            if (!this.file) return;
            
            this.processing = true;
            this.error = '';
            
            try {
                // Create form data
                const formData = new FormData();
                formData.append('docx', this.file);
                
                console.log('Uploading Word document for conversion...');
                
                // Send to server
                const response = await fetch('/api/pdf/word-to-pdf', {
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
                const originalName = this.file.name.replace('.docx', '');
                this.filename = `${originalName}.pdf`;
                
                console.log('Conversion successful!');
                this.converted = true;
                
            } catch (err) {
                console.error('Conversion error:', err);
                this.error = err.message || 'Failed to convert Word document. Please try again.';
            } finally {
                this.processing = false;
            }
        },
        
        downloadPdf() {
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
