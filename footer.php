<?php
// বর্তমান পেজের নাম বের করা হচ্ছে (Active Tab চেনার জন্য)
$current_page = basename($_SERVER['PHP_SELF']);
?>

    

    <div class="md:hidden fixed bottom-0 left-0 right-0 z-[100] glass-card border-t border-white/10 bg-[#021a14]/90 backdrop-blur-xl">
        <div class="flex justify-around items-center h-16 px-2">
            
            <a href="index.php" class="flex flex-col items-center justify-center w-full h-full gap-1 <?php echo ($current_page == 'index.php') ? 'text-[#089577]' : 'text-white/40 hover:text-white/70'; ?> transition-colors">
                <div class="relative p-1">
                    <i data-lucide="wand-2" class="w-6 h-6 <?php echo ($current_page == 'index.php') ? 'fill-[#089577]/20' : ''; ?>"></i>
                    <?php if($current_page == 'index.php'): ?>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-[#089577] rounded-full shadow-[0_0_10px_#089577]"></span>
                    <?php endif; ?>
                </div>
                <span class="text-[10px] font-medium">তৈরি করুন</span>
            </a>

            <a href="history.php" class="flex flex-col items-center justify-center w-full h-full gap-1 <?php echo ($current_page == 'history.php') ? 'text-[#089577]' : 'text-white/40 hover:text-white/70'; ?> transition-colors">
                <div class="relative p-1">
                    <i data-lucide="image" class="w-6 h-6 <?php echo ($current_page == 'history.php') ? 'fill-[#089577]/20' : ''; ?>"></i>
                    <?php if($current_page == 'history.php'): ?>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-[#089577] rounded-full shadow-[0_0_10px_#089577]"></span>
                    <?php endif; ?>
                </div>
                <span class="text-[10px] font-medium">গ্যালারি</span>
            </a>

            <a href="about.php" class="flex flex-col items-center justify-center w-full h-full gap-1 <?php echo ($current_page == 'about.php') ? 'text-[#089577]' : 'text-white/40 hover:text-white/70'; ?> transition-colors">
                <div class="relative p-1">
                    <i data-lucide="user" class="w-6 h-6 <?php echo ($current_page == 'about.php') ? 'fill-[#089577]/20' : ''; ?>"></i>
                    <?php if($current_page == 'about.php'): ?>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-[#089577] rounded-full shadow-[0_0_10px_#089577]"></span>
                    <?php endif; ?>
                </div>
                <span class="text-[10px] font-medium">প্রোফাইল</span>
            </a>

        </div>
    </div>
    <div id="fullscreen-modal" class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/95 backdrop-blur-xl opacity-0 transition-opacity duration-300">
        <button onclick="closeModal()" class="absolute top-6 right-6 p-3 rounded-full bg-white/10 hover:bg-white/20 text-white transition z-10">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
        
        <div class="relative w-full max-w-5xl h-full flex flex-col items-center justify-center p-4">
            <img id="modal-img" src="" class="max-w-full max-h-[75vh] object-contain rounded-lg shadow-2xl transform transition-transform duration-300 scale-95" alt="Fullscreen">
            
            <div class="mt-6 w-full max-w-xl bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-4 text-center">
                <p id="modal-prompt" class="text-white/80 mb-4 text-sm line-clamp-2"></p>
                <div class="flex justify-center gap-3">
                    <button onclick="downloadCurrent()" class="btn-primary px-5 py-2 rounded-xl text-white text-sm flex items-center gap-2">
                        <i data-lucide="download" class="w-4 h-4"></i> ডাউনলোড
                    </button>
                    <button onclick="copyCurrentPrompt()" class="px-5 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-white text-sm flex items-center gap-2">
                        <i data-lucide="copy" class="w-4 h-4"></i> কপি প্রম্পট
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="toast-container" class="fixed top-20 right-4 z-[300] flex flex-col gap-2 pointer-events-none"></div>

</div> <script>
    // State
    let currentLang = 'bn';
    let currentTheme = 'dark';
    let isSettingsOpen = false;
    let settings = {
        size: 'square',
        style: 'realistic',
        hd: true,
        vibrant: false
    };
    let history = [];
    let currentModalImage = null;
    
    // Safe localStorage access
    try {
        currentLang = localStorage.getItem('chitro_language') || 'bn';
        currentTheme = localStorage.getItem('chitro_theme') || 'dark';
    } catch (e) {
        console.warn('LocalStorage access failed:', e);
    }

    // Data
    const translations = {
        bn: {
            title: 'চিত্র এআই',
            heroTitle: 'কল্পনাকে বাস্তবে রূপান্তর করুন',
            heroSub: 'এআই দিয়ে বিনামূল্যে যেকোনো ছবি তৈরি করুন',
            placeholder: 'আপনার কল্পনার ছবি বর্ণনা করুন... (বাংলা বা ইংরেজিতে)',
            examples: 'উদাহরণ',
            exList: ['সূর্যাস্তে সমুদ্র সৈকতে একটি নৌকা', 'ভবিষ্যতের ঢাকা শহর, সাইবারপাংক', 'বাংলাদেশি গ্রামের দৃশ্য, জলরঙ'],
            settings: 'উন্নত সেটিংস',
            size: 'ছবির আকার',
            style: 'শিল্পের ধরন',
            enhance: 'উন্নতি',
            generate: 'ছবি তৈরি করুন',
            generating: 'তৈরি হচ্ছে...',
            results: 'ফলাফল',
            history: 'সাম্প্রতিক',
            clear: 'মুছুন',
            sizes: { square: 'বর্গ (1:1)', portrait: 'পোর্ট্রেট', landscape: 'ল্যান্ডস্কেপ' },
            styles: { realistic: 'বাস্তবসম্মত', anime: 'অ্যানিমে', '3d': 'থ্রিডি', painting: 'পেইন্টিং', digital: 'ডিজিটাল', cinematic: 'সিনেমাটিক' },
            toast: { success: 'ছবি তৈরি সফল! ✨', error: 'ত্রুটি ঘটেছে!', empty: 'প্রম্পট লিখুন!', copy: 'কপি হয়েছে!', processing: 'প্রসেসিং হচ্ছে... অপেক্ষা করুন', downloading: 'ডাউনলোড শুরু হচ্ছে...', uploadFailed: 'আপলোড ব্যর্থ হয়েছে! আবার চেষ্টা করুন।', downloadLink: 'সরাসরি ডাউনলোড লিঙ্ক খোলা হচ্ছে...' },
            langModal: { title: 'ভাষা নির্বাচন করুন', subtitle: 'আপনার পছন্দের ভাষা বেছে নিন' },
            about: { 
                title: 'সৃজনশীলতার নতুন দিগন্ত',
                subtitle: 'চিত্র এআই (Chitro AI) হলো একটি আধুনিক প্ল্যাটফর্ম যেখানে আপনার কল্পনাকে মাত্র কয়েক সেকেন্ডের মধ্যে বাস্তবে রূপ দেওয়া হয়। এটি সম্পূর্ণ বিনামূল্যে এবং ব্যবহার করা অত্যন্ত সহজ।',
                langSettings: 'ভাষা সেটিংস',
                themeSettings: 'থিম সেটিংস',
                selectLang: 'ভাষা নির্বাচন করুন',
                selectTheme: 'থিম নির্বাচন করুন',
                dark: 'ডার্ক',
                light: 'লাইট'
            }
        },
        en: {
            title: 'Chitro AI',
            heroTitle: 'Transform Imagination to Reality',
            heroSub: 'Create any image with AI - Completely Free',
            placeholder: 'Describe your imagination... (in Bengali or English)',
            examples: 'Examples',
            exList: ['A boat on the beach at sunset', 'Futuristic Dhaka city, cyberpunk', 'Bangladeshi village scenery, watercolor'],
            settings: 'Advanced Settings',
            size: 'Image Size',
            style: 'Art Style',
            enhance: 'Enhancements',
            generate: 'Generate Image',
            generating: 'Generating...',
            results: 'Results',
            history: 'Recent',
            clear: 'Clear All',
            sizes: { square: 'Square', portrait: 'Portrait', landscape: 'Landscape' },
            styles: { realistic: 'Realistic', anime: 'Anime', '3d': '3D Render', painting: 'Painting', digital: 'Digital', cinematic: 'Cinematic' },
            toast: { success: 'Image Generated! ✨', error: 'Error occurred!', empty: 'Enter a prompt!', copy: 'Copied!', processing: 'Processing... Please wait', downloading: 'Download starting...', uploadFailed: 'Upload failed! Please try again.', downloadLink: 'Opening direct download link...' },
            langModal: { title: 'Select Language', subtitle: 'Choose your preferred language' },
            about: { 
                title: 'New Horizon of Creativity',
                subtitle: 'Chitro AI is a modern platform where your imagination is transformed into reality in just a few seconds. It is completely free and very easy to use.',
                langSettings: 'Language Settings',
                themeSettings: 'Theme Settings',
                selectLang: 'Select Language',
                selectTheme: 'Select Theme',
                dark: 'Dark',
                light: 'Light'
            }
        }
    };

    const styleOptions = [
        { id: 'realistic', icon: 'camera' },
        { id: 'digital', icon: 'palette' },
        { id: 'anime', icon: 'sparkles' },
        { id: 'painting', icon: 'image' },
        { id: 'cinematic', icon: 'clapperboard' },
        { id: '3d', icon: 'box' }
    ];

    // Theme Management
    function applyTheme(theme) {
        if (!theme || (theme !== 'dark' && theme !== 'light')) {
            console.error('Invalid theme:', theme);
            return;
        }
        
        const root = document.getElementById('chitro-app-root');
        if (!root) {
            console.error('Root element not found');
            return;
        }
        
        if (theme === 'light') {
            root.classList.add('light-mode');
            updateThemeIcon('light');
        } else {
            root.classList.remove('light-mode');
            updateThemeIcon('dark');
        }
        
        try {
            localStorage.setItem('chitro_theme', theme);
        } catch (e) {
            console.warn('Failed to save theme preference:', e);
        }
        
        currentTheme = theme;
        
        // Update theme buttons on about page
        updateThemeButtons();
        
        // Update scroll header styling
        const header = document.getElementById('app-header');
        if (header && window.scrollY > 20) {
            if (theme === 'dark') {
                header.classList.remove('bg-white/90', 'border-black/10');
                header.classList.add('bg-[#021a14]/80', 'backdrop-blur-2xl', 'shadow-lg', 'border-b', 'border-white/5');
            } else {
                header.classList.remove('bg-[#021a14]/80', 'backdrop-blur-2xl', 'shadow-lg', 'border-b', 'border-white/5');
                header.classList.add('bg-white/90', 'backdrop-blur-2xl', 'shadow-lg', 'border-b', 'border-black/10');
            }
        }
    }
    
    function updateThemeIcon(theme) {
        const icon = document.getElementById('theme-icon');
        const text = document.getElementById('theme-text');
        if (icon && typeof lucide !== 'undefined' && lucide.createIcons) {
            if (theme === 'light') {
                icon.setAttribute('data-lucide', 'sun');
            } else {
                icon.setAttribute('data-lucide', 'moon');
            }
            lucide.createIcons();
        }
        if (text && translations[currentLang]) {
            const t = translations[currentLang];
            text.innerText = theme === 'light' ? (currentLang === 'bn' ? 'লাইট' : 'Light') : (currentLang === 'bn' ? 'ডার্ক' : 'Dark');
        }
    }
    
    function toggleTheme() {
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        applyTheme(newTheme);
    }
    
    // Language Management
    function selectLanguage(lang, isFirstTime = false) {
        if (!lang || (lang !== 'bn' && lang !== 'en')) {
            console.error('Invalid language:', lang);
            return;
        }
        
        currentLang = lang;
        try {
            localStorage.setItem('chitro_language', lang);
        } catch (e) {
            console.warn('Failed to save language preference:', e);
        }
        
        // Update UI
        const langTextEl = document.getElementById('lang-text');
        if(langTextEl) {
            langTextEl.innerText = lang === 'bn' ? 'বাং' : 'EN';
        }
        
        // Update language buttons on about page
        updateLanguageButtons();
        
        // Update content
        if(document.getElementById('hero-heading')) {
            updateContent();
        }
        
        // Close modal if first time
        if (isFirstTime) {
            const modal = document.getElementById('lang-select-modal');
            if (modal) {
                modal.classList.add('opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }
        }
        
        // Update about page content
        updateAboutPageContent();
        
        // Update theme text
        updateThemeIcon(currentTheme);
        
        // Re-render icons
        if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
        }
    }
    
    function updateLanguageButtons() {
        const btnBn = document.getElementById('lang-btn-bn');
        const btnEn = document.getElementById('lang-btn-en');
        const checkBn = document.getElementById('lang-check-bn');
        const checkEn = document.getElementById('lang-check-en');
        
        if (!btnBn || !btnEn) return;
        
        const activeClass = 'w-full p-4 rounded-xl border-2 border-[#089577]/50 bg-gradient-to-br from-[#089577]/30 to-[#059669]/30 hover:from-[#089577]/40 hover:to-[#059669]/40 transition flex items-center justify-between group';
        const inactiveClass = 'w-full p-4 rounded-xl border-2 border-white/10 bg-white/5 hover:bg-white/10 transition flex items-center justify-between group';
        
        if (currentLang === 'bn') {
            btnBn.className = activeClass;
            btnEn.className = inactiveClass;
            if (checkBn) checkBn.classList.remove('opacity-0');
            if (checkEn) checkEn.classList.add('opacity-0');
        } else {
            btnEn.className = activeClass;
            btnBn.className = inactiveClass;
            if (checkEn) checkEn.classList.remove('opacity-0');
            if (checkBn) checkBn.classList.add('opacity-0');
        }
    }
    
    function updateThemeButtons() {
        const btnDark = document.getElementById('theme-btn-dark');
        const btnLight = document.getElementById('theme-btn-light');
        const checkDark = document.getElementById('theme-check-dark');
        const checkLight = document.getElementById('theme-check-light');
        
        if (!btnDark || !btnLight) return;
        
        const activeClass = 'w-full p-4 rounded-xl border-2 border-[#089577]/50 bg-gradient-to-br from-[#089577]/30 to-[#059669]/30 hover:from-[#089577]/40 hover:to-[#059669]/40 transition flex items-center justify-between group';
        const inactiveClass = 'w-full p-4 rounded-xl border-2 border-white/10 bg-white/5 hover:bg-white/10 transition flex items-center justify-between group';
        
        if (currentTheme === 'dark') {
            btnDark.className = activeClass;
            btnLight.className = inactiveClass;
            if (checkDark) checkDark.classList.remove('opacity-0');
            if (checkLight) checkLight.classList.add('opacity-0');
        } else {
            btnLight.className = activeClass;
            btnDark.className = inactiveClass;
            if (checkLight) checkLight.classList.remove('opacity-0');
            if (checkDark) checkDark.classList.add('opacity-0');
        }
    }
    
    function updateAboutPageContent() {
        const t = translations[currentLang];
        const safeSet = (id, txt) => {
            const el = document.getElementById(id);
            if(el) el.innerText = txt;
        };
        
        // Update language modal content
        if(document.getElementById('lang-modal-title')) {
            safeSet('lang-modal-title', t.langModal.title);
        }
        if(document.getElementById('lang-modal-subtitle')) {
            safeSet('lang-modal-subtitle', t.langModal.subtitle);
        }
        
        // Update about page specific content
        if(document.getElementById('about-title')) {
            safeSet('about-title', t.about.title);
        }
        if(document.getElementById('about-subtitle')) {
            safeSet('about-subtitle', t.about.subtitle);
        }
        if(document.getElementById('lang-section-title')) {
            safeSet('lang-section-title', t.about.langSettings);
        }
        if(document.getElementById('theme-section-title')) {
            safeSet('theme-section-title', t.about.themeSettings);
        }
        if(document.getElementById('select-lang-label')) {
            safeSet('select-lang-label', t.about.selectLang);
        }
        if(document.getElementById('select-theme-label')) {
            safeSet('select-theme-label', t.about.selectTheme);
        }
        if(document.getElementById('theme-dark-label')) {
            safeSet('theme-dark-label', t.about.dark);
        }
        if(document.getElementById('theme-light-label')) {
            safeSet('theme-light-label', t.about.light);
        }
    }

    // Initialization
    document.addEventListener('DOMContentLoaded', () => {
        // Apply saved theme
        try {
            applyTheme(currentTheme);
        } catch (e) {
            console.error('Error applying theme:', e);
        }
        
        // Check if first time visit (no language preference)
        let savedLang = null;
        try {
            savedLang = localStorage.getItem('chitro_language');
        } catch (e) {
            console.warn('LocalStorage access failed:', e);
        }
        
        if (!savedLang) {
            // Show language selection modal
            const modal = document.getElementById('lang-select-modal');
            if (modal) {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                }, 50);
            }
        } else {
            currentLang = savedLang;
        }
        
        // Initialize icons
        if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
        } else {
            console.warn('Lucide icons not available');
        }
        
        // Update language UI
        if(document.getElementById('lang-text')) {
            document.getElementById('lang-text').innerText = currentLang === 'bn' ? 'বাং' : 'EN';
        }
        
        // Check if loadHistory exists (only on index.php)
        if (typeof loadHistory === 'function') {
            loadHistory();
        }
        
        // Only run these if elements exist (to prevent errors on other pages)
        if(document.getElementById('style-grid')) renderStyles();
        if(document.getElementById('example-chips')) renderExamples();
        
        // Ensure HD toggle has correct initial color
        if(settings.hd && document.getElementById('toggle-bg-hd')) {
            const bg = document.getElementById('toggle-bg-hd');
            bg.style.background = 'linear-gradient(to right, #089577, #059669)';
        }
        
        // Scroll listener for header
        window.addEventListener('scroll', () => {
            const header = document.getElementById('app-header');
            if (header) {
                if (window.scrollY > 20) {
                    if (currentTheme === 'dark') {
                        header.classList.add('bg-[#021a14]/80', 'backdrop-blur-2xl', 'shadow-lg', 'border-b', 'border-white/5');
                    } else {
                        header.classList.add('bg-white/90', 'backdrop-blur-2xl', 'shadow-lg', 'border-b', 'border-black/10');
                    }
                } else {
                    header.classList.remove('bg-[#021a14]/80', 'backdrop-blur-2xl', 'shadow-lg', 'border-b', 'border-white/5', 'bg-white/90', 'border-black/10');
                }
            }
        });

        // Textarea listener
        const input = document.getElementById('prompt-input');
        if(input) {
            input.addEventListener('input', (e) => {
                document.getElementById('char-count').innerText = e.target.value.length;
                const clearBtn = document.getElementById('clear-btn');
                const exArea = document.getElementById('examples-area');
                
                if (e.target.value.length > 0) {
                    clearBtn.classList.remove('hidden');
                    exArea.classList.add('hidden');
                } else {
                    clearBtn.classList.add('hidden');
                    exArea.classList.remove('hidden');
                }
            });
        }
        
        // Update content based on saved language
        try {
            if(document.getElementById('hero-heading')) {
                updateContent();
            }
            updateAboutPageContent();
            updateLanguageButtons();
            updateThemeButtons();
        } catch (e) {
            console.error('Error updating content:', e);
        }
    });

    // --- UI Logic ---

    function toggleLanguage() {
        const newLang = currentLang === 'bn' ? 'en' : 'bn';
        selectLanguage(newLang, false);
        
        // Only update content if we are on the main page where these IDs exist
        if(document.getElementById('hero-heading')) {
            updateContent();
        }
        updateAboutPageContent();
    }

    function updateContent() {
        const t = translations[currentLang];
        // Safely try to update elements if they exist
        const safeSet = (id, txt) => {
            const el = document.getElementById(id);
            if(el) el.innerText = txt;
        };

        safeSet('app-title', t.title);
        safeSet('hero-heading', t.heroTitle);
        safeSet('hero-sub', t.heroSub);
        
        const input = document.getElementById('prompt-input');
        if(input) input.placeholder = t.placeholder;

        safeSet('ex-label', t.examples);
        safeSet('settings-title', t.settings);
        safeSet('lbl-size', t.size);
        safeSet('lbl-style', t.style);
        safeSet('lbl-enhance', t.enhance);
        safeSet('btn-text', t.generate);
        safeSet('txt-results', t.results);
        safeSet('txt-history', t.history);
        safeSet('txt-clear', t.clear);
        
        if(document.getElementById('example-chips')) renderExamples();
        if(document.getElementById('style-grid')) renderStyles(); 
        
        const sizeButtons = document.querySelectorAll('.size-btn span');
        if (sizeButtons && sizeButtons.length > 0) {
            const keys = ['square', 'portrait', 'landscape'];
            sizeButtons.forEach((span, idx) => {
                if (span && keys[idx] && t.sizes[keys[idx]]) {
                    span.innerText = t.sizes[keys[idx]];
                }
            });
        }
    }

    function renderExamples() {
        const container = document.getElementById('example-chips');
        if(!container) return;
        
        const t = translations[currentLang];
        if (!t || !t.exList || !Array.isArray(t.exList)) {
            console.warn('No examples found for language:', currentLang);
            return;
        }
        
        container.innerHTML = '';
        t.exList.forEach(ex => {
            if (!ex) return;
            const btn = document.createElement('button');
            btn.className = 'px-4 py-2 rounded-full bg-white/[0.03] hover:bg-white/[0.06] border border-white/[0.08] text-white/60 hover:text-white/90 text-sm transition-all';
            btn.innerText = ex;
            btn.onclick = () => {
                const input = document.getElementById('prompt-input');
                if (input) {
                    input.value = ex;
                    input.dispatchEvent(new Event('input'));
                }
            };
            container.appendChild(btn);
        });
    }

    function renderStyles() {
        const grid = document.getElementById('style-grid');
        if(!grid) return;
        
        const t = translations[currentLang];
        if (!t || !t.styles) {
            console.warn('No styles found for language:', currentLang);
            return;
        }
        
        grid.innerHTML = '';
        styleOptions.forEach(opt => {
            if (!opt || !opt.id) return;
            const isActive = settings.style === opt.id;
            const btn = document.createElement('button');
            btn.className = `flex items-center gap-2 px-3 py-2.5 rounded-xl border transition-all duration-200 ${isActive ? 'bg-gradient-to-br from-[#089577]/30 to-[#059669]/30 border-[#089577]/50 text-white' : 'bg-white/[0.02] border-white/[0.08] text-white/60 hover:bg-white/[0.05]'}`;
            btn.onclick = () => setStyle(opt.id);
            
            const styleName = t.styles[opt.id] || opt.id;
            // Escape HTML
            const safeStyleName = String(styleName).replace(/</g, '&lt;').replace(/>/g, '&gt;');
            
            btn.innerHTML = `
                <i data-lucide="${opt.icon || 'image'}" class="w-4 h-4"></i>
                <span class="text-sm truncate">${safeStyleName}</span>
            `;
            grid.appendChild(btn);
        });
        
        if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
        }
    }

    function toggleSettings() {
        const panel = document.getElementById('settings-panel');
        const arrow = document.getElementById('settings-arrow');
        
        if (!panel || !arrow) {
            console.warn('Settings elements not found');
            return;
        }
        
        isSettingsOpen = !isSettingsOpen;
        
        if (isSettingsOpen) {
            panel.classList.remove('hidden');
            arrow.style.transform = 'rotate(180deg)';
        } else {
            panel.classList.add('hidden');
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    function setSize(val) {
        settings.size = val;
        document.querySelectorAll('.size-btn').forEach(btn => {
            const btnVal = btn.dataset.val || btn.getAttribute('data-val');
            if (btnVal === val) {
                btn.className = 'size-btn active flex flex-col items-center gap-2 py-3 rounded-xl border bg-gradient-to-br from-[#089577]/30 to-[#059669]/30 border-[#089577]/50 text-white';
            } else {
                btn.className = 'size-btn flex flex-col items-center gap-2 py-3 rounded-xl border bg-white/[0.02] border-white/[0.08] text-white/60 hover:bg-white/[0.05]';
            }
        });
    }

    function setStyle(val) {
        settings.style = val;
        renderStyles();
    }

    function toggleSwitch(type) {
        const checkbox = document.getElementById(`check-${type}`);
        const dot = document.getElementById(`toggle-dot-${type}`);
        const bg = document.getElementById(`toggle-bg-${type}`);
        
        if (!checkbox || !dot || !bg) return;
        
        // Handle vibrant/vib mismatch
        const settingKey = type === 'vib' ? 'vibrant' : type;
        settings[settingKey] = checkbox.checked;
        
        if (checkbox.checked) {
            dot.style.transform = 'translateX(24px)';
            bg.style.background = 'linear-gradient(to right, #089577, #059669)';
        } else {
            dot.style.transform = 'translateX(0)';
            bg.style.background = 'rgba(255,255,255,0.1)';
        }
    }

    function clearPrompt() {
        const input = document.getElementById('prompt-input');
        if (!input) {
            console.warn('Prompt input not found');
            return;
        }
        input.value = '';
        input.dispatchEvent(new Event('input'));
        input.focus();
    }

    function showToast(msg, type = 'success') {
        if (!msg) return;
        
        const container = document.getElementById('toast-container');
        if (!container) {
            console.warn('Toast container not found');
            return;
        }
        
        const toast = document.createElement('div');
        const colors = type === 'success' ? 'border-green-500/30 text-green-400 bg-green-500/10' : 'border-red-500/30 text-red-400 bg-red-500/10';
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        
        // Escape HTML to prevent XSS
        const safeMsg = String(msg).replace(/</g, '&lt;').replace(/>/g, '&gt;');
        
        toast.className = `pointer-events-auto flex items-center gap-3 p-4 rounded-2xl backdrop-blur-xl border shadow-lg animate-scale-in ${colors}`;
        toast.innerHTML = `
            <i data-lucide="${iconName}" class="w-5 h-5"></i>
            <span class="text-sm font-medium text-white/90">${safeMsg}</span>
        `;
        
        container.appendChild(toast);
        
        if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
        }
        
        setTimeout(() => {
            if (toast && toast.parentNode) {
                toast.remove();
            }
        }, 3000);
    }

    // --- Core Logic ---

    async function translateToEnglish(text) {
        if (!/[\u0980-\u09FF]/.test(text)) return text;
        try {
            const res = await fetch(`https://api.mymemory.translated.net/get?q=${encodeURIComponent(text)}&langpair=bn|en`);
            const data = await res.json();
            return data.responseData.translatedText || text;
        } catch { return text; }
    }

    async function generateImage() {
        const input = document.getElementById('prompt-input');
        if (!input) {
            console.error('Prompt input not found');
            return;
        }
        
        const prompt = input.value.trim();
        const t = translations[currentLang] || translations.bn;

        if (!prompt) {
            showToast(t.toast.empty, 'error');
            return;
        }

        const btn = document.getElementById('btn-generate');
        const loading = document.getElementById('loading-overlay');
        
        if (!btn || !loading) {
            console.error('Generate button or loading overlay not found');
            return;
        }
        
        btn.disabled = true;
        loading.classList.remove('hidden');

        try {
            const enPrompt = await translateToEnglish(prompt);
            let finalPrompt = enPrompt;
            
            const styleMap = {
                realistic: 'photorealistic, 8k uhd, sharp focus',
                digital: 'digital art, trending on artstation',
                anime: 'anime style, studio ghibli, vibrant',
                painting: 'oil painting, artistic, masterpiece',
                cinematic: 'cinematic lighting, movie scene',
                '3d': '3d render, octane render'
            };
            finalPrompt += `, ${styleMap[settings.style]}`;
            if (settings.hd) finalPrompt += ', high quality, 8k';
            if (settings.vibrant) finalPrompt += ', vibrant colors';

            const sizeMap = {
                square: { w: 2048, h: 2048 },
                portrait: { w: 768, h: 1344 },
                landscape: { w: 1344, h: 768 }
            };
            const { w, h } = sizeMap[settings.size];
            const seed = Math.floor(Math.random() * 1000000);
            
            const url = `https://image.pollinations.ai/prompt/${encodeURIComponent(finalPrompt)}?width=${w}&height=${h}&nologo=true&seed=${seed}`;

            await new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = resolve;
                img.onerror = reject;
                img.src = url;
            });

            const imgData = { url, prompt, timestamp: Date.now() };
            
            // ১. হিস্টোরিতে সেভ করা
            saveHistory(imgData);
            
            // ২. সাকসেস মেসেজ দেখানো
            showToast(t.toast.success, 'success');

            // ৩. ১ সেকেন্ড পর history.php তে রিডাইরেক্ট করা
            setTimeout(() => {
                window.location.href = 'history.php';
            }, 1000);

        } catch (e) {
            console.error(e);
            showToast(t.toast.error, 'error');
            // এরর হলে লোডিং বন্ধ হবে
            btn.disabled = false;
            loading.classList.add('hidden');
        } 
        // নোট: রিডাইরেক্ট হয়ে গেলে loading hidden করার দরকার নেই, কারণ পেজ চেঞ্জ হয়ে যাবে।
    }

    // --- History Logic (Global for Footer) ---
    // Note: Some functions like addToGrid are page-specific, so we handle that check.

    function saveHistory(imgData) {
        if (!imgData || !imgData.url) {
            console.error('Invalid image data');
            return;
        }
        
        try {
            let history = [];
            try {
                const saved = localStorage.getItem('chitro_history');
                history = saved ? JSON.parse(saved) : [];
            } catch (e) {
                console.warn('Failed to parse history:', e);
                history = [];
            }
            
            history.unshift(imgData);
            if (history.length > 20) history.pop();
            
            localStorage.setItem('chitro_history', JSON.stringify(history));
            
            if (typeof loadHistory === 'function') {
                loadHistory();
            }
        } catch (e) {
            console.error('Failed to save history:', e);
        }
    }

    // --- Modal & Utilities ---

    function openModal(url, prompt) {
        if (!url) {
            console.error('No URL provided for modal');
            return;
        }
        
        const modal = document.getElementById('fullscreen-modal');
        const img = document.getElementById('modal-img');
        const txt = document.getElementById('modal-prompt');
        
        if (!modal || !img || !txt) {
            console.error('Modal elements not found');
            return;
        }
        
        // Escape HTML in prompt to prevent XSS
        const safePrompt = String(prompt || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        
        currentModalImage = url;
        img.src = url;
        txt.innerText = safePrompt;
        
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        img.classList.replace('scale-95', 'scale-100');
    }

    function closeModal() {
        const modal = document.getElementById('fullscreen-modal');
        const img = document.getElementById('modal-img');
        
        if (!modal || !img) {
            console.error('Modal elements not found');
            return;
        }
        
        modal.classList.add('opacity-0');
        img.classList.replace('scale-100', 'scale-95');
        setTimeout(() => {
            if (modal) {
                modal.classList.add('hidden');
            }
        }, 300);
    }

    // আপনার ImgBB API Key এখানে বসান
    const IMGBB_API_KEY = "0cbadfe40f15dbfe01b2d0c7f34ef68b"; 

    async function downloadImage(originalUrl) {
        if (!originalUrl) {
            console.error('No URL provided for download');
            return;
        }
        
        const t = translations[currentLang] || translations.bn;
        // ১. ইউজারকে জানানো যে কাজ হচ্ছে
        showToast(t.toast.processing || 'প্রসেসিং হচ্ছে... অপেক্ষা করুন', 'success');

        try {
            // ২. প্রথমে অরিজিনাল ছবিটি ফেচ (Fetch) করে ব্লব (Blob) এ কনভার্ট করা
            const response = await fetch(originalUrl);
            const blob = await response.blob();

            // ৩. ImgBB তে আপলোড করার জন্য ডাটা প্রস্তুত করা
            const formData = new FormData();
            formData.append('image', blob);
            formData.append('key', IMGBB_API_KEY);
            formData.append('expiration', 60); // ৬০ সেকেন্ড (১ মিনিট) পর ডিলিট হয়ে যাবে

            // ৪. ImgBB API তে আপলোড করা
            const uploadResponse = await fetch('https://api.imgbb.com/1/upload', {
                method: 'POST',
                body: formData
            });

            const result = await uploadResponse.json();

            if (result.success) {
                // ৫. ImgBB থেকে পাওয়া নতুন URL
                const imgbbUrl = result.data.url;
                
                // ৬. অ্যান্ড্রয়েড বা ব্রাউজারে ডাউনলোড ট্রিগার করা
                const link = document.createElement('a');
                link.href = imgbbUrl;
                link.target = "_blank"; // এটি Android WebView এর DownloadListener ট্রিগার করবে
                
                // ফাইলের নাম সেট করা
                const timestamp = new Date().getTime();
                link.download = `chitro-ai-${timestamp}.png`;
                
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                const t = translations[currentLang] || translations.bn;
                showToast(t.toast.downloading || 'ডাউনলোড শুরু হচ্ছে...', 'success');
            } else {
                console.error('ImgBB Error:', result);
                const t = translations[currentLang] || translations.bn;
                showToast(t.toast.uploadFailed || 'আপলোড ব্যর্থ হয়েছে! আবার চেষ্টা করুন।', 'error');
            }

        } catch (error) {
            console.error('Error:', error);
            // যদি ImgBB ফেইল করে, তাহলে ব্যাকআপ হিসেবে সরাসরি লিংক খোলার চেষ্টা করবে
            if (originalUrl) {
                window.open(originalUrl, '_blank');
            }
            const t = translations[currentLang] || translations.bn;
            showToast(t.toast.downloadLink || 'সরাসরি ডাউনলোড লিঙ্ক খোলা হচ্ছে...', 'success');
        }
    }

    function downloadCurrent() {
        if (currentModalImage) {
            downloadImage(currentModalImage);
        }
    }

    

    function copyCurrentPrompt() {
        const promptEl = document.getElementById('modal-prompt');
        if (!promptEl) {
            console.error('Prompt element not found');
            return;
        }
        
        const txt = promptEl.innerText;
        if (!txt) {
            console.warn('No text to copy');
            return;
        }
        
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(txt).then(() => {
                const t = translations[currentLang] || translations.bn;
                showToast(t.toast.copy);
            }).catch(err => {
                console.error('Failed to copy:', err);
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = txt;
                textArea.style.position = 'fixed';
                textArea.style.opacity = '0';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    const t = translations[currentLang] || translations.bn;
                    showToast(t.toast.copy);
                } catch (e) {
                    console.error('Fallback copy failed:', e);
                }
                document.body.removeChild(textArea);
            });
        } else {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = txt;
            textArea.style.position = 'fixed';
            textArea.style.opacity = '0';
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
                const t = translations[currentLang] || translations.bn;
                showToast(t.toast.copy);
            } catch (e) {
                console.error('Copy failed:', e);
            }
            document.body.removeChild(textArea);
        }
    }
</script>
</body>
</html>