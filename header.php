<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>চিত্র AI - কল্পনাকে বাস্তবে রূপান্তর করুন</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* Global Styles */
        body { margin: 0; padding: 0; }
        #chitro-app-root * {
            font-family: 'Hind Siliguri', sans-serif !important;
            box-sizing: border-box;
        }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes scaleIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        .animate-fade-up { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        .animate-scale-in { animation: scaleIn 0.3s ease-out forwards; }
        .animate-spin-slow { animation: spin 8s linear infinite; }
        .animate-spin-fast { animation: spin 1s linear infinite; }

        /* Glassmorphism Classes */
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        .glass-card-hover:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.15);
        }

        /* Buttons & Colors Theme: #089577 */
        .btn-primary {
            background: linear-gradient(to right, #089577, #059669);
            box-shadow: 0 8px 24px rgba(8, 149, 119, 0.35);
        }
        .btn-primary:hover {
            box-shadow: 0 12px 32px rgba(8, 149, 119, 0.5);
            transform: translateY(-1px);
        }
        .btn-primary:active { transform: scale(0.98); }

        /* Scrollbar Hide */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        /* Custom Toggle Switch */
        .toggle-checkbox:checked { right: 0; border-color: #089577; }
        .toggle-checkbox:checked + .toggle-label { background: linear-gradient(to right, #089577, #059669); }
        
        /* Tooltip */
        .tooltip { visibility: hidden; opacity: 0; transition: 0.2s; }
        .group:hover .tooltip { visibility: visible; opacity: 1; }
        
        .pt-10 {
    padding-top: 5rem;
    padding-bottom: 5rem;
}

        /* Light Mode Styles */
        .light-mode {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f8fafc 100%) !important;
            color: #1e293b !important;
        }
        
        .light-mode .glass-card {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }
        
        .light-mode .glass-card-hover:hover {
            background: rgba(255, 255, 255, 0.85);
            border-color: rgba(0, 0, 0, 0.15);
        }
        
        .light-mode .text-white,
        .light-mode .text-white\/90,
        .light-mode .text-white\/80,
        .light-mode .text-white\/70,
        .light-mode .text-white\/60,
        .light-mode .text-white\/50,
        .light-mode .text-white\/40,
        .light-mode .text-white\/30 {
            color: #1e293b !important;
        }
        
        .light-mode .text-white\/60 {
            color: #475569 !important;
        }
        
        .light-mode .text-white\/50 {
            color: #64748b !important;
        }
        
        .light-mode .text-white\/40 {
            color: #94a3b8 !important;
        }
        
        .light-mode .text-white\/30 {
            color: #cbd5e1 !important;
        }
        
        .light-mode .bg-white\/5 {
            background: rgba(0, 0, 0, 0.05) !important;
        }
        
        .light-mode .bg-white\/10 {
            background: rgba(0, 0, 0, 0.1) !important;
        }
        
        .light-mode .border-white\/10 {
            border-color: rgba(0, 0, 0, 0.1) !important;
        }
        
        .light-mode .border-white\/5 {
            border-color: rgba(0, 0, 0, 0.05) !important;
        }
        
        .light-mode .hover\:bg-white\/5:hover {
            background: rgba(0, 0, 0, 0.05) !important;
        }
        
        .light-mode .hover\:bg-white\/10:hover {
            background: rgba(0, 0, 0, 0.1) !important;
        }
        
        .light-mode .hover\:text-white\/70:hover {
            color: #475569 !important;
        }
        
        .light-mode .bg-\[#021a14\]\/40 {
            background: rgba(255, 255, 255, 0.6) !important;
        }
        
        .light-mode .bg-\[#021a14\]\/80 {
            background: rgba(255, 255, 255, 0.9) !important;
        }
        
        .light-mode .bg-\[#021a14\]\/90 {
            background: rgba(255, 255, 255, 0.95) !important;
        }
        
        .light-mode .bg-black\/20 {
            background: rgba(0, 0, 0, 0.05) !important;
        }
        
        .light-mode .bg-black\/40 {
            background: rgba(0, 0, 0, 0.2) !important;
        }
        
        .light-mode .placeholder\:text-white\/30::placeholder {
            color: #94a3b8 !important;
        }
        
        .light-mode .bg-white\/\[0\.02\] {
            background: rgba(0, 0, 0, 0.02) !important;
        }
        
        .light-mode .bg-white\/\[0\.03\] {
            background: rgba(0, 0, 0, 0.03) !important;
        }
        
        .light-mode .bg-white\/\[0\.05\] {
            background: rgba(0, 0, 0, 0.05) !important;
        }
        
        .light-mode .bg-white\/\[0\.06\] {
            background: rgba(0, 0, 0, 0.06) !important;
        }
        
        .light-mode .border-white\/\[0\.08\] {
            border-color: rgba(0, 0, 0, 0.08) !important;
        }
        
        .light-mode .text-white\/\[0\.08\] {
            color: rgba(0, 0, 0, 0.6) !important;
        }
        
        /* Light mode header scroll */
        .light-mode header.bg-white\/90 {
            background: rgba(255, 255, 255, 0.9) !important;
            border-color: rgba(0, 0, 0, 0.1) !important;
        }
        
        /* Light mode gradient text adjustments */
        .light-mode .bg-gradient-to-r.from-white {
            background: linear-gradient(to right, #1e293b, #089577, #059669) !important;
            -webkit-background-clip: text !important;
            background-clip: text !important;
        }
        
        .light-mode .bg-gradient-to-r.from-white.via-\[#089577\] {
            background: linear-gradient(to right, #1e293b, #089577, #059669) !important;
            -webkit-background-clip: text !important;
            background-clip: text !important;
        }
    </style>
</head>
<body>

<div id="chitro-app-root" class="relative min-h-screen text-white overflow-x-hidden" style="background: linear-gradient(135deg, #021a14 0%, #062c26 50%, #01120f 100%);">
    
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] rounded-full bg-[#089577]/10 blur-[120px]"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[50%] h-[50%] rounded-full bg-[#059669]/10 blur-[120px]"></div>
    </div>

    <header id="app-header" class="fixed top-0 left-0 w-full z-50 transition-all duration-500 px-4 py-3">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
        
        <a href="index.php" class="flex items-center gap-3 hover:scale-105 transition-transform">
            
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#089577]/20 to-[#059669]/20 backdrop-blur-xl border border-white/10 flex items-center justify-center shadow-[0_8px_32px_rgba(8,149,119,0.2)]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles w-6 h-6 text-[#089577]">
                    <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path>
                    <path d="M20 2v4"></path>
                    <path d="M22 4h-4"></path>
                    <circle cx="4" cy="20" r="2"></circle>
                </svg>
            </div>

            <h1 id="app-title" class="text-xl font-bold bg-gradient-to-r from-white to-white/70 bg-clip-text text-transparent">চিত্র AI</h1>
        </a>

        <div class="flex items-center gap-2">
            <div class="hidden sm:flex items-center gap-2">
                <a href="history.php" class="px-4 py-2 rounded-full hover:bg-white/5 text-white/70 hover:text-[#089577] transition border border-transparent hover:border-white/10 text-sm font-medium">
                    গ্যালারি
                </a>
                <a href="about.php" class="px-4 py-2 rounded-full hover:bg-white/5 text-white/70 hover:text-[#089577] transition border border-transparent hover:border-white/10 text-sm font-medium">
                    পরিচিতি
                </a>
            </div>
            <button onclick="toggleTheme()" id="theme-toggle" class="px-3 py-2 rounded-full hover:bg-white/5 text-white/70 hover:text-[#089577] transition border border-transparent hover:border-white/10 text-sm font-medium flex items-center gap-2" title="Toggle Theme">
                <i data-lucide="moon" id="theme-icon" class="w-4 h-4"></i>
                <span id="theme-text" class="hidden sm:inline">থিম</span>
            </button>
        </div>

    </div>
</header>

    <!-- First-time Language Selection Modal -->
    <div id="lang-select-modal" class="fixed inset-0 z-[400] flex items-center justify-center bg-black/80 backdrop-blur-xl opacity-0 transition-opacity duration-300 hidden">
        <div class="glass-card rounded-3xl p-8 max-w-md w-full mx-4 animate-scale-in">
            <div class="text-center mb-8">
                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-[#089577]/20 to-[#059669]/20 flex items-center justify-center mb-4">
                    <i data-lucide="languages" class="w-10 h-10 text-[#089577]"></i>
                </div>
                <h2 class="text-2xl font-bold text-white/90 mb-2" id="lang-modal-title">ভাষা নির্বাচন করুন</h2>
                <p class="text-white/60 text-sm" id="lang-modal-subtitle">আপনার পছন্দের ভাষা বেছে নিন</p>
            </div>
            
            <div class="space-y-3 mb-6">
                <button onclick="selectLanguage('bn', true)" class="w-full p-4 rounded-xl border-2 border-[#089577]/30 bg-gradient-to-br from-[#089577]/20 to-[#059669]/20 hover:from-[#089577]/30 hover:to-[#059669]/30 transition flex items-center justify-between group">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🇧🇩</span>
                        <div class="text-left">
                            <div class="font-semibold text-white/90">বাংলা</div>
                            <div class="text-xs text-white/60">Bangla</div>
                        </div>
                    </div>
                    <i data-lucide="check" class="w-5 h-5 text-[#089577] opacity-0 group-hover:opacity-100 transition"></i>
                </button>
                
                <button onclick="selectLanguage('en', true)" class="w-full p-4 rounded-xl border-2 border-white/10 bg-white/5 hover:bg-white/10 transition flex items-center justify-between group">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🇬🇧</span>
                        <div class="text-left">
                            <div class="font-semibold text-white/90">English</div>
                            <div class="text-xs text-white/60">English</div>
                        </div>
                    </div>
                    <i data-lucide="check" class="w-5 h-5 text-[#089577] opacity-0 group-hover:opacity-100 transition"></i>
                </button>
            </div>
        </div>
    </div>