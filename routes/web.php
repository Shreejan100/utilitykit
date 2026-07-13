<?php

use Illuminate\Support\Facades\Route;

// Test GD in Laravel
Route::get('/test-gd-laravel', function () {
    return response()->json([
        'gd_loaded' => extension_loaded('gd'),
        'gd_info' => function_exists('gd_info') ? gd_info() : null,
        'intervention_image' => class_exists('Intervention\Image\ImageManager'),
        'php_version' => PHP_VERSION,
        'php_ini' => php_ini_loaded_file(),
    ]);
});

// Homepage
Route::get('/', function () {
    return view('home');
});

// Category Pages
Route::get('/text-tools', function () {
    return view('categories.text-tools');
});
Route::get('/calculator-tools', function () {
    return view('categories.calculator-tools');
});
Route::get('/security-tools', function () {
    return view('categories.security-tools');
});
Route::get('/color-tools', function () {
    return view('categories.color-tools');
});
Route::get('/image-tools', function () {
    return view('categories.image-tools');
});
Route::get('/qr-barcode-tools', function () {
    return view('categories.qr-barcode-tools');
});
Route::get('/seo-tools', function () {
    return view('categories.seo-tools');
});
Route::get('/pdf-tools', function () {
    return view('categories.pdf-tools');
});
Route::get('/gaming-tools', function () {
    return view('categories.gaming-tools');
});
Route::get('/developer-tools', function () {
    return view('categories.developer-tools');
});

// Text Tools
Route::get('/text-tools/word-counter', function () {
    return view('tools.text.word-counter');
});
Route::get('/text-tools/character-counter', function () {
    return view('tools.text.character-counter');
});
Route::get('/text-tools/case-converter', function () {
    return view('tools.text.case-converter');
});
Route::get('/text-tools/lorem-ipsum-generator', function () {
    return view('tools.text.lorem-ipsum-generator');
});
Route::get('/text-tools/random-number-generator', function () {
    return view('tools.text.random-number-generator');
});
Route::get('/text-tools/random-name-picker', function () {
    return view('tools.text.random-name-picker');
});
// Phase 7: Pure JS Text Tools
Route::get('/text-tools/stylish-font-generator', function () {
    return view('tools.text.stylish-font-generator');
});
Route::get('/text-tools/invisible-character', function () {
    return view('tools.text.invisible-character');
});
Route::get('/text-tools/bubble-text-generator', function () {
    return view('tools.text.bubble-text-generator');
});
Route::get('/text-tools/zalgo-text-generator', function () {
    return view('tools.text.zalgo-text-generator');
});
Route::get('/text-tools/text-manipulator', function () {
    return view('tools.text.text-manipulator');
});

// Calculator Tools (placeholders for now)
Route::get('/calculator-tools/age-calculator', function () {
    return view('tools.calculator.age-calculator');
});
Route::get('/calculator-tools/percentage-calculator', function () {
    return view('tools.calculator.percentage-calculator');
});
Route::get('/calculator-tools/bmi-calculator', function () {
    return view('tools.calculator.bmi-calculator');
});
Route::get('/calculator-tools/unit-converter', function () {
    return view('tools.calculator.unit-converter');
});
Route::get('/calculator-tools/emi-calculator', function () {
    return view('tools.calculator.emi-calculator');
});
Route::get('/calculator-tools/loan-calculator', function () {
    return view('tools.calculator.loan-calculator');
});

// Security Tools
Route::get('/security-tools/password-generator', function () {
    return view('tools.security.password-generator');
});
Route::get('/security-tools/uuid-generator', function () {
    return view('tools.security.uuid-generator');
});
Route::get('/security-tools/password-strength-checker', function () {
    return view('tools.security.password-strength-checker');
});
Route::get('/security-tools/base64-encoder-decoder', function () {
    return view('tools.security.base64-encoder-decoder');
});
Route::get('/security-tools/hash-generator', function () {
    return view('tools.security.hash-generator');
});
Route::get('/security-tools/jwt-decoder', function () {
    return view('tools.security.jwt-decoder');
});

// Color Tools
Route::get('/color-tools/color-picker', function () {
    return view('tools.color.color-picker');
});
Route::get('/color-tools/hex-rgb-converter', function () {
    return view('tools.color.hex-rgb-converter');
});
Route::get('/color-tools/gradient-generator', function () {
    return view('tools.color.gradient-generator');
});

// SEO Tools
Route::get('/seo-tools/meta-tag-generator', function () {
    return view('tools.seo.meta-tag-generator');
});
Route::get('/seo-tools/robots-txt-generator', function () {
    return view('tools.seo.robots-txt-generator');
});
Route::get('/seo-tools/url-encoder-decoder', function () {
    return view('tools.seo.url-encoder-decoder');
});
Route::get('/seo-tools/keyword-density-checker', function () {
    return view('tools.seo.keyword-density-checker');
});
Route::get('/seo-tools/sitemap-generator', function () {
    return view('tools.seo.sitemap-generator');
});

// Image Tools
Route::get('/image-tools/image-compressor', function () {
    return view('tools.image.image-compressor');
});
Route::get('/image-tools/image-resizer', function () {
    return view('tools.image.image-resizer');
});
Route::get('/image-tools/image-converter', function () {
    return view('tools.image.image-converter');
});
Route::get('/image-tools/image-cropper', function () {
    return view('tools.image.image-cropper');
});
Route::get('/image-tools/image-watermark', function () {
    return view('tools.image.image-watermark');
});
// Redirect old format converter URLs to unified converter
Route::get('/image-tools/jpg-to-png', function () {
    return redirect('/image-tools/image-converter');
});
Route::get('/image-tools/png-to-jpg', function () {
    return redirect('/image-tools/image-converter');
});
Route::get('/image-tools/webp-converter', function () {
    return redirect('/image-tools/image-converter');
});

// QR Code & Barcode Tools
Route::get('/qr-barcode-tools/qr-code-generator', function () {
    return view('tools.qr-barcode.qr-code-generator');
});
Route::get('/qr-barcode-tools/barcode-generator', function () {
    return view('tools.qr-barcode.barcode-generator');
});
Route::get('/qr-barcode-tools/qr-code-scanner', function () {
    return view('tools.qr-barcode.qr-code-scanner');
});
Route::get('/qr-barcode-tools/barcode-scanner', function () {
    return view('tools.qr-barcode.barcode-scanner');
});

// PDF Tools
Route::get('/pdf-tools/pdf-merger', function () {
    return view('tools.pdf.pdf-merger');
});
Route::get('/pdf-tools/pdf-splitter', function () {
    return view('tools.pdf.pdf-splitter');
});
Route::get('/pdf-tools/pdf-to-word', function () {
    return view('tools.pdf.pdf-to-word');
});
Route::get('/pdf-tools/word-to-pdf', function () {
    return view('tools.pdf.word-to-pdf');
});

// Phase 8: Gaming Name Generators
Route::get('/gaming-tools/pubg-name-generator', function () {
    return view('tools.gaming.pubg-name-generator');
});
Route::get('/gaming-tools/free-fire-name-generator', function () {
    return view('tools.gaming.free-fire-name-generator');
});
Route::get('/gaming-tools/bgmi-name-generator', function () {
    return view('tools.gaming.bgmi-name-generator');
});
Route::get('/gaming-tools/clan-name-generator', function () {
    return view('tools.gaming.clan-name-generator');
});

// Phase 9: Developer Tools
Route::get('/developer-tools/regex-tester', function () {
    return view('tools.developer.regex-tester');
});
Route::get('/developer-tools/json-formatter', function () {
    return view('tools.developer.json-formatter');
});
Route::get('/developer-tools/timestamp-converter', function () {
    return view('tools.developer.timestamp-converter');
});
Route::get('/developer-tools/css-formatter', function () {
    return view('tools.developer.css-formatter');
});
Route::get('/developer-tools/cron-generator', function () {
    return view('tools.developer.cron-generator');
});
Route::get('/developer-tools/code-minifier', function () {
    return view('tools.developer.code-minifier');
});

// Phase 10: Student Tools
Route::get('/student-tools', function () {
    return view('categories.student-tools');
});
Route::get('/student-tools/cgpa-calculator', function () {
    return view('tools.student.cgpa-calculator');
});
Route::get('/student-tools/attendance-calculator', function () {
    return view('tools.student.attendance-calculator');
});
Route::get('/student-tools/gpa-converter', function () {
    return view('tools.student.gpa-converter');
});
Route::get('/student-tools/days-calculator', function () {
    return view('tools.student.days-calculator');
});
Route::get('/student-tools/study-timer', function () {
    return view('tools.student.study-timer');
});
Route::get('/student-tools/grade-calculator', function () {
    return view('tools.student.grade-calculator');
});

// Phase 11: Finance Tools
Route::get('/finance-tools', function () {
    return view('categories.finance-tools');
});
Route::get('/finance-tools/sip-calculator', function () {
    return view('tools.finance.sip-calculator');
});
Route::get('/finance-tools/compound-interest', function () {
    return view('tools.finance.compound-interest');
});
Route::get('/finance-tools/gst-calculator', function () {
    return view('tools.finance.gst-calculator');
});
Route::get('/finance-tools/discount-calculator', function () {
    return view('tools.finance.discount-calculator');
});
Route::get('/finance-tools/salary-calculator', function () {
    return view('tools.finance.salary-calculator');
});
