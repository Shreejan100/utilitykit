@extends('layouts.app')

@section('title', 'Stylish Font Generator - Cool Fancy Text | UtilityKit')
@section('meta_description', 'Create fancy stylish text with cool fonts for Instagram, WhatsApp, Facebook, TikTok. Copy and paste unique text styles instantly.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Text Tools', 'url' => url('/text-tools')],
        ['label' => 'Stylish Font Generator']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">✨ Stylish Font Generator</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Create fancy stylish text with cool fonts for Instagram bio, WhatsApp status, Facebook posts, and TikTok names.
        </p>
    </div>
    
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Enter Your Text</label>
        <input 
            type="text" 
            id="textInput"
            placeholder="Type your text here..."
            class="w-full px-4 py-3 border border-gray-200 dark:border-dark-border rounded-lg mb-4 text-gray-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
        >
        
        <div class="text-sm text-gray-500 dark:text-slate-400 mb-6">
            ⚡ Instant preview • 📋 Click to copy • ✨ 30+ font styles
        </div>
        
        <div id="results"></div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Type or paste your text in the input box above</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Browse through 30+ stylish font variations generated instantly</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Click the "Copy" button next to your favorite style</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Paste the stylish text anywhere - Instagram bio, WhatsApp status, Facebook post, TikTok name!</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">How does the stylish font generator work?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    This tool converts your regular text into fancy Unicode characters that look like different fonts. These are actual Unicode symbols, not images, so they work everywhere - social media, messaging apps, and websites.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Will these fonts work on Instagram, WhatsApp, and Facebook?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! These stylish fonts work on all major platforms including Instagram bio, WhatsApp status, Facebook posts, TikTok names, Twitter, Discord, and more. They're Unicode characters supported universally.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Is this tool free to use?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes, 100% free! No registration required. Generate unlimited stylish text and use it anywhere you want. All processing happens in your browser for instant results.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Are these fonts or special characters?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    They're Unicode characters that look like different fonts. Unicode has thousands of special mathematical and decorative symbols that resemble stylish fonts, making your text stand out on social media.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="Word Counter"
                description="Count words, characters, and sentences in your text"
                icon="📊"
                href="{{ url('/text-tools/word-counter') }}"
            />
            <x-tool-card 
                title="Case Converter"
                description="Convert text between uppercase, lowercase, and title case"
                icon="🔠"
                href="{{ url('/text-tools/case-converter') }}"
            />
            <x-tool-card 
                title="Lorem Ipsum Generator"
                description="Generate placeholder text for designs"
                icon="📝"
                href="{{ url('/miscellaneous/lorem-ipsum-generator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('textInput');
    const results = document.getElementById('results');
    
    input.addEventListener('input', function() {
        const text = this.value;
        if (!text) {
            results.innerHTML = '';
            return;
        }
        
        const fonts = [
            { name: '𝗕𝗼𝗹𝗱', displayName: 'Bold', text: convertBold(text) },
            { name: '𝘐𝘵𝘢𝘭𝘪𝘤', displayName: 'Italic', text: convertItalic(text) },
            { name: '𝙱𝚘𝚕𝚍 𝙸𝚝𝚊𝚕𝚒𝚌', displayName: 'Bold Italic', text: convertBoldItalic(text) },
            { name: '𝓢𝓬𝓻𝓲𝓹𝓽', displayName: 'Script', text: convertScript(text) },
            { name: '𝓑𝓸𝓵𝓭 𝓢𝓬𝓻𝓲𝓹𝓽', displayName: 'Bold Script', text: convertBoldScript(text) },
            { name: 'Ⓒⓘⓡⓒⓛⓔⓓ', displayName: 'Circled', text: convertCircled(text) },
            { name: '🅒🅘🅡🅒🅛🅔🅓 🅝🅔🅖', displayName: 'Circled Negative', text: convertCircledNeg(text) },
            { name: '🅂🆀🆄🅰🆁🅴🅳', displayName: 'Squared', text: convertSquared(text) },
            { name: '🆂🆀🆄🅰🆁🅴🅳 🅽🅴🅶', displayName: 'Squared Negative', text: convertSquaredNeg(text) },
            { name: 'Ｆｕｌｌｗｉｄｔｈ', displayName: 'Fullwidth', text: convertFullwidth(text) },
            { name: 'u̲n̲d̲e̲r̲l̲i̲n̲e̲', displayName: 'Underline', text: convertUnderline(text) },
            { name: 'd͟o͟u͟b͟l͟e͟ ͟u͟n͟d͟e͟r͟', displayName: 'Double Underline', text: convertDoubleUnderline(text) },
            { name: 's̶t̶r̶i̶k̶e̶t̶h̶r̶o̶u̶g̶h̶', displayName: 'Strikethrough', text: convertStrikethrough(text) },
            { name: 's̴l̴a̴s̴h̴', displayName: 'Slash Through', text: convertSlash(text) },
            { name: 'o̅v̅e̅r̅l̅i̅n̅e̅', displayName: 'Overline', text: convertOverline(text) },
            { name: 'Ⓑⓤⓑⓑⓛⓔ', displayName: 'Bubble', text: convertBubble(text) },
            { name: 'upsıpǝ poʍu', displayName: 'Upside Down', text: convertUpsideDown(text) },
            { name: 'ʇxǝʇ pǝsɹǝʌǝɹ', displayName: 'Reversed', text: convertReversed(text) },
            { name: 'ᴍɪʀʀᴏʀᴇᴅ', displayName: 'Mirrored', text: convertMirrored(text) },
            { name: 'ＳＭＡＬＬ　ＣＡＰＳ', displayName: 'Small Caps', text: convertSmallCaps(text) },
            { name: '【Asian】', displayName: 'Asian Brackets', text: convertAsian(text) },
            { name: '｢Future｣', displayName: 'Future Brackets', text: convertFuture(text) },
            { name: '★Starred★', displayName: 'Starred', text: convertStarred(text) },
            { name: '✧Sparkle✧', displayName: 'Sparkle', text: convertSparkle(text) },
            { name: '♡Cute Hearts♡', displayName: 'Hearts', text: convertHearts(text) },
            { name: '(◕‿◕)', displayName: 'Cute Face', text: convertCute(text) },
            { name: '°•Dots•°', displayName: 'Dotted', text: convertDotted(text) },
            { name: '═Boxed═', displayName: 'Boxed', text: convertBoxed(text) },
            { name: '░Shadow░', displayName: 'Shadow', text: convertShadow(text) },
            { name: '≋Wave≋', displayName: 'Wavy', text: convertWavy(text) }
        ];
        
        results.innerHTML = fonts.map(f => `
            <div class="p-4 mb-3 bg-gray-50 dark:bg-slate-800/50 border border-gray-200 dark:border-dark-border rounded-lg hover:border-primary-500 dark:hover:border-primary-500 transition-colors">
                <div class="text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">${f.name}</div>
                <div class="text-xl text-gray-900 dark:text-white font-medium break-all mb-3">${f.text}</div>
                <button onclick="copyText('${escapeText(f.text)}', this)" class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg text-sm font-medium transition-colors">Copy</button>
            </div>
        `).join('');
    });
    
    function escapeText(text) {
        return text.replace(/'/g, "\\'").replace(/"/g, '\\"');
    }
    
    function convertBold(text) {
        const map = {A:'𝗔',B:'𝗕',C:'𝗖',D:'𝗗',E:'𝗘',F:'𝗙',G:'𝗚',H:'𝗛',I:'𝗜',J:'𝗝',K:'𝗞',L:'𝗟',M:'𝗠',N:'𝗡',O:'𝗢',P:'𝗣',Q:'𝗤',R:'𝗥',S:'𝗦',T:'𝗧',U:'𝗨',V:'𝗩',W:'𝗪',X:'𝗫',Y:'𝗬',Z:'𝗭',a:'𝗮',b:'𝗯',c:'𝗰',d:'𝗱',e:'𝗲',f:'𝗳',g:'𝗴',h:'𝗵',i:'𝗶',j:'𝗷',k:'𝗸',l:'𝗹',m:'𝗺',n:'𝗻',o:'𝗼',p:'𝗽',q:'𝗾',r:'𝗿',s:'𝘀',t:'𝘁',u:'𝘂',v:'𝘃',w:'𝘄',x:'𝘅',y:'𝘆',z:'𝘇'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertItalic(text) {
        const map = {A:'𝘈',B:'𝘉',C:'𝘊',D:'𝘋',E:'𝘌',F:'𝘍',G:'𝘎',H:'𝘏',I:'𝘐',J:'𝘑',K:'𝘒',L:'𝘓',M:'𝘔',N:'𝘕',O:'𝘖',P:'𝘗',Q:'𝘘',R:'𝘙',S:'𝘚',T:'𝘛',U:'𝘜',V:'𝘝',W:'𝘞',X:'𝘟',Y:'𝘠',Z:'𝘡',a:'𝘢',b:'𝘣',c:'𝘤',d:'𝘥',e:'𝘦',f:'𝘧',g:'𝘨',h:'𝘩',i:'𝘪',j:'𝘫',k:'𝘬',l:'𝘭',m:'𝘮',n:'𝘯',o:'𝘰',p:'𝘱',q:'𝘲',r:'𝘳',s:'𝘴',t:'𝘵',u:'𝘶',v:'𝘷',w:'𝘸',x:'𝘹',y:'𝘺',z:'𝘻'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertBoldItalic(text) {
        const map = {A:'𝘼',B:'𝘽',C:'𝘾',D:'𝘿',E:'𝙀',F:'𝙁',G:'𝙂',H:'𝙃',I:'𝙄',J:'𝙅',K:'𝙆',L:'𝙇',M:'𝙈',N:'𝙉',O:'𝙊',P:'𝙋',Q:'𝙌',R:'𝙍',S:'𝙎',T:'𝙏',U:'𝙐',V:'𝙑',W:'𝙒',X:'𝙓',Y:'𝙔',Z:'𝙕',a:'𝙖',b:'𝙗',c:'𝙘',d:'𝙙',e:'𝙚',f:'𝙛',g:'𝙜',h:'𝙝',i:'𝙞',j:'𝙟',k:'𝙠',l:'𝙡',m:'𝙢',n:'𝙣',o:'𝙤',p:'𝙥',q:'𝙦',r:'𝙧',s:'𝙨',t:'𝙩',u:'𝙪',v:'𝙫',w:'𝙬',x:'𝙭',y:'𝙮',z:'𝙯'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertScript(text) {
        const map = {A:'𝒜',B:'𝐵',C:'𝒞',D:'𝒟',E:'𝐸',F:'𝐹',G:'𝒢',H:'𝐻',I:'𝐼',J:'𝒥',K:'𝒦',L:'𝐿',M:'𝑀',N:'𝒩',O:'𝒪',P:'𝒫',Q:'𝒬',R:'𝑅',S:'𝒮',T:'𝒯',U:'𝒰',V:'𝒱',W:'𝒲',X:'𝒳',Y:'𝒴',Z:'𝒵',a:'𝒶',b:'𝒷',c:'𝒸',d:'𝒹',e:'𝑒',f:'𝒻',g:'𝑔',h:'𝒽',i:'𝒾',j:'𝒿',k:'𝓀',l:'𝓁',m:'𝓂',n:'𝓃',o:'𝑜',p:'𝓅',q:'𝓆',r:'𝓇',s:'𝓈',t:'𝓉',u:'𝓊',v:'𝓋',w:'𝓌',x:'𝓍',y:'𝓎',z:'𝓏'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertBoldScript(text) {
        const map = {A:'𝓐',B:'𝓑',C:'𝓒',D:'𝓓',E:'𝓔',F:'𝓕',G:'𝓖',H:'𝓗',I:'𝓘',J:'𝓙',K:'𝓚',L:'𝓛',M:'𝓜',N:'𝓝',O:'𝓞',P:'𝓟',Q:'𝓠',R:'𝓡',S:'𝓢',T:'𝓣',U:'𝓤',V:'𝓥',W:'𝓦',X:'𝓧',Y:'𝓨',Z:'𝓩',a:'𝓪',b:'𝓫',c:'𝓬',d:'𝓭',e:'𝓮',f:'𝓯',g:'𝓰',h:'𝓱',i:'𝓲',j:'𝓳',k:'𝓴',l:'𝓵',m:'𝓶',n:'𝓷',o:'𝓸',p:'𝓹',q:'𝓺',r:'𝓻',s:'𝓼',t:'𝓽',u:'𝓾',v:'𝓿',w:'𝔀',x:'𝔁',y:'𝔂',z:'𝔃'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertCircled(text) {
        return text.split('').map(char => {
            const code = char.charCodeAt(0);
            if (code >= 65 && code <= 90) return String.fromCharCode(code - 65 + 0x24B6);
            if (code >= 97 && code <= 122) return String.fromCharCode(code - 97 + 0x24D0);
            if (code >= 48 && code <= 57) return String.fromCharCode(code - 48 + 0x2460);
            return char;
        }).join('');
    }
    
    function convertCircledNeg(text) {
        const map = {A:'🅐',B:'🅑',C:'🅒',D:'🅓',E:'🅔',F:'🅕',G:'🅖',H:'🅗',I:'🅘',J:'🅙',K:'🅚',L:'🅛',M:'🅜',N:'🅝',O:'🅞',P:'🅟',Q:'🅠',R:'🅡',S:'🅢',T:'🅣',U:'🅤',V:'🅥',W:'🅦',X:'🅧',Y:'🅨',Z:'🅩',a:'🅐',b:'🅑',c:'🅒',d:'🅓',e:'🅔',f:'🅕',g:'🅖',h:'🅗',i:'🅘',j:'🅙',k:'🅚',l:'🅛',m:'🅜',n:'🅝',o:'🅞',p:'🅟',q:'🅠',r:'🅡',s:'🅢',t:'🅣',u:'🅤',v:'🅥',w:'🅦',x:'🅧',y:'🅨',z:'🅩'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertSquared(text) {
        const map = {A:'🄰',B:'🄱',C:'🄲',D:'🄳',E:'🄴',F:'🄵',G:'🄶',H:'🄷',I:'🄸',J:'🄹',K:'🄺',L:'🄻',M:'🄼',N:'🄽',O:'🄾',P:'🄿',Q:'🅀',R:'🅁',S:'🅂',T:'🅃',U:'🅄',V:'🅅',W:'🅆',X:'🅇',Y:'🅈',Z:'🅉',a:'🄰',b:'🄱',c:'🄲',d:'🄳',e:'🄴',f:'🄵',g:'🄶',h:'🄷',i:'🄸',j:'🄹',k:'🄺',l:'🄻',m:'🄼',n:'🄽',o:'🄾',p:'🄿',q:'🅀',r:'🅁',s:'🅂',t:'🅃',u:'🅄',v:'🅅',w:'🅆',x:'🅇',y:'🅈',z:'🅉'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertSquaredNeg(text) {
        const map = {A:'🅰',B:'🅱',C:'🅲',D:'🅳',E:'🅴',F:'🅵',G:'🅶',H:'🅷',I:'🅸',J:'🅹',K:'🅺',L:'🅻',M:'🅼',N:'🅽',O:'🅾',P:'🅿',Q:'🆀',R:'🆁',S:'🆂',T:'🆃',U:'🆄',V:'🆅',W:'🆆',X:'🆇',Y:'🆈',Z:'🆉',a:'🅰',b:'🅱',c:'🅲',d:'🅳',e:'🅴',f:'🅵',g:'🅶',h:'🅷',i:'🅸',j:'🅹',k:'🅺',l:'🅻',m:'🅼',n:'🅽',o:'🅾',p:'🅿',q:'🆀',r:'🆁',s:'🆂',t:'🆃',u:'🆄',v:'🆅',w:'🆆',x:'🆇',y:'🆈',z:'🆉'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertFullwidth(text) {
        return text.split('').map(char => {
            const code = char.charCodeAt(0);
            if (code >= 33 && code <= 126) return String.fromCharCode(code - 33 + 0xFF01);
            if (code === 32) return String.fromCharCode(0x3000);
            return char;
        }).join('');
    }
    
    function convertUpsideDown(text) {
        const map = {a:'ɐ',b:'q',c:'ɔ',d:'p',e:'ǝ',f:'ɟ',g:'ƃ',h:'ɥ',i:'ᴉ',j:'ɾ',k:'ʞ',l:'l',m:'ɯ',n:'u',o:'o',p:'d',q:'b',r:'ɹ',s:'s',t:'ʇ',u:'n',v:'ʌ',w:'ʍ',x:'x',y:'ʎ',z:'z',A:'∀',B:'q',C:'Ɔ',D:'p',E:'Ǝ',F:'Ⅎ',G:'פ',H:'H',I:'I',J:'ſ',K:'ʞ',L:'˥',M:'W',N:'N',O:'O',P:'Ԁ',Q:'b',R:'ɹ',S:'S',T:'┴',U:'∩',V:'Λ',W:'M',X:'X',Y:'⅄',Z:'Z','1':'Ɩ','2':'ᄅ','3':'Ɛ','4':'ㄣ','5':'ϛ','6':'9','7':'ㄥ','8':'8','9':'6','0':'0','.':'˙',',':'\'','?':'¿','!':'¡','\'':',','"':'„','(':')',')':'(','{':'}','}':'{','[':']',']':'[','<':'>','>':'<'};
        return text.split('').reverse().map(char => map[char] || char).join('');
    }
    
    function convertStrikethrough(text) {
        return text.split('').map(char => char + '\u0336').join('');
    }
    
    function convertUnderline(text) {
        return text.split('').map(char => char + '\u0332').join('');
    }
    
    function convertDoubleUnderline(text) {
        return text.split('').map(char => char + '\u0333').join('');
    }
    
    function convertOverline(text) {
        return text.split('').map(char => char + '\u0305').join('');
    }
    
    function convertSlash(text) {
        return text.split('').map(char => char + '\u0334').join('');
    }
    
    function convertReversed(text) {
        return text.split('').reverse().join('');
    }
    
    function convertSmallCaps(text) {
        const map = {a:'ᴀ',b:'ʙ',c:'ᴄ',d:'ᴅ',e:'ᴇ',f:'ꜰ',g:'ɢ',h:'ʜ',i:'ɪ',j:'ᴊ',k:'ᴋ',l:'ʟ',m:'ᴍ',n:'ɴ',o:'ᴏ',p:'ᴘ',q:'ǫ',r:'ʀ',s:'ꜱ',t:'ᴛ',u:'ᴜ',v:'ᴠ',w:'ᴡ',x:'x',y:'ʏ',z:'ᴢ'};
        return text.split('').map(char => map[char.toLowerCase()] || char.toUpperCase()).join('');
    }
    
    function convertMirrored(text) {
        const map = {a:'ɒ',b:'d',c:'ɔ',d:'b',e:'ɘ',f:'ʇ',g:'ǫ',h:'ʜ',i:'i',j:'ꞁ',k:'ʞ',l:'l',m:'m',n:'n',o:'o',p:'q',q:'p',r:'ɿ',s:'ƨ',t:'ƚ',u:'u',v:'v',w:'w',x:'x',y:'ʏ',z:'z',A:'A',B:'B',C:'Ɔ',D:'D',E:'Ǝ',F:'ꟻ',G:'G',H:'H',I:'I',J:'Ⴑ',K:'K',L:'⅃',M:'M',N:'N',O:'O',P:'ꟼ',Q:'Ọ',R:'Я',S:'Ꙅ',T:'T',U:'U',V:'V',W:'W',X:'X',Y:'Y',Z:'Z'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertStarred(text) {
        return '★ ' + text + ' ★';
    }
    
    function convertSparkle(text) {
        return '✧･ﾟ: *✧･ﾟ:* ' + text + ' *:･ﾟ✧*:･ﾟ✧';
    }
    
    function convertHearts(text) {
        return '♡ ' + text + ' ♡';
    }
    
    function convertDotted(text) {
        return '•°¯`•• ' + text + ' ••´¯°•';
    }
    
    function convertBoxed(text) {
        return '「' + text + '」';
    }
    
    function convertShadow(text) {
        return '░▒▓ ' + text + ' ▓▒░';
    }
    
    function convertWavy(text) {
        return '≋ ' + text + ' ≋';
    }
    
    function convertBubble(text) {
        const map = {a:'ⓐ',b:'ⓑ',c:'ⓒ',d:'ⓓ',e:'ⓔ',f:'ⓕ',g:'ⓖ',h:'ⓗ',i:'ⓘ',j:'ⓙ',k:'ⓚ',l:'ⓛ',m:'ⓜ',n:'ⓝ',o:'ⓞ',p:'ⓟ',q:'ⓠ',r:'ⓡ',s:'ⓢ',t:'ⓣ',u:'ⓤ',v:'ⓥ',w:'ⓦ',x:'ⓧ',y:'ⓨ',z:'ⓩ',A:'Ⓐ',B:'Ⓑ',C:'Ⓒ',D:'Ⓓ',E:'Ⓔ',F:'Ⓕ',G:'Ⓖ',H:'Ⓗ',I:'Ⓘ',J:'Ⓙ',K:'Ⓚ',L:'Ⓛ',M:'Ⓜ',N:'Ⓝ',O:'Ⓞ',P:'Ⓟ',Q:'Ⓠ',R:'Ⓡ',S:'Ⓢ',T:'Ⓣ',U:'Ⓤ',V:'Ⓥ',W:'Ⓦ',X:'Ⓧ',Y:'Ⓨ',Z:'Ⓩ',0:'⓪',1:'①',2:'②',3:'③',4:'④',5:'⑤',6:'⑥',7:'⑦',8:'⑧',9:'⑨'};
        return text.split('').map(char => map[char] || char).join('');
    }
    
    function convertAsian(text) {
        return text.split('').map(char => (char.trim() ? '【' + char + '】' : char)).join('');
    }
    
    function convertCute(text) {
        return '(◕‿◕) ' + text + ' (◕‿◕)';
    }
    
    function convertFuture(text) {
        return '｢ ' + text + ' ｣';
    }
    
    window.convertBold = convertBold;
    window.convertItalic = convertItalic;
    window.convertBoldItalic = convertBoldItalic;
    window.convertScript = convertScript;
    window.convertBoldScript = convertBoldScript;
    window.convertCircled = convertCircled;
    window.convertCircledNeg = convertCircledNeg;
    window.convertSquared = convertSquared;
    window.convertSquaredNeg = convertSquaredNeg;
    window.convertFullwidth = convertFullwidth;
    window.convertUpsideDown = convertUpsideDown;
    window.convertStrikethrough = convertStrikethrough;
    window.convertUnderline = convertUnderline;
    window.convertDoubleUnderline = convertDoubleUnderline;
    window.convertOverline = convertOverline;
    window.convertSlash = convertSlash;
    window.convertReversed = convertReversed;
    window.convertSmallCaps = convertSmallCaps;
    window.convertMirrored = convertMirrored;
    window.convertBubble = convertBubble;
    window.convertAsian = convertAsian;
    window.convertCute = convertCute;
    window.convertFuture = convertFuture;
    window.convertStarred = convertStarred;
    window.convertSparkle = convertSparkle;
    window.convertHearts = convertHearts;
    window.convertDotted = convertDotted;
    window.convertBoxed = convertBoxed;
    window.convertShadow = convertShadow;
    window.convertWavy = convertWavy;
});

function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const originalText = btn.textContent;
        btn.textContent = '✓ Copied!';
        btn.classList.add('bg-green-500');
        btn.classList.remove('bg-primary-500', 'hover:bg-primary-600');
        setTimeout(() => {
            btn.textContent = originalText;
            btn.classList.remove('bg-green-500');
            btn.classList.add('bg-primary-500', 'hover:bg-primary-600');
        }, 2000);
    });
}
</script>
@endpush
