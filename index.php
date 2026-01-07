<?php include 'header.php'; ?>

    <main class="relative z-10 pt-20 pb-20 px-4 max-w-4xl mx-auto">
        
        <div class="text-center mb-10 animate-fade-up" style="animation-delay: 0.1s;">
            <div class="inline-flex mb-6 animate-bounce-slow">
                <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#089577]/20 to-[#059669]/20 backdrop-blur-xl border border-white/10 flex items-center justify-center shadow-[0_8px_32px_rgba(8,149,119,0.2)]">
                    <i data-lucide="sparkles" class="w-8 h-8 text-[#089577]"></i>
                </div>
            </div>
            <h2 id="hero-heading" class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4 bg-gradient-to-r from-white via-[#089577] to-[#059669] bg-clip-text text-transparent">
                কল্পনাকে বাস্তবে রূপান্তর করুন
            </h2>
            <p id="hero-sub" class="text-lg text-white/60 max-w-2xl mx-auto">
                এআই দিয়ে বিনামূল্যে যেকোনো ছবি তৈরি করুন
            </p>
        </div>

        <div class="glass-card rounded-3xl p-1 animate-fade-up" style="animation-delay: 0.3s;">
            <div class="relative bg-[#021a14]/40 rounded-[22px]">
                <textarea id="prompt-input" maxlength="1000"
                    class="w-full min-h-[140px] p-5 pr-12 bg-transparent border-none text-white/90 text-lg placeholder:text-white/30 resize-none focus:outline-none focus:ring-0"
                    placeholder="আপনার কল্পনার ছবি বর্ণনা করুন... (বাংলা বা ইংরেজিতে)"></textarea>
                
                <button onclick="clearPrompt()" id="clear-btn" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/5 hover:bg-red-500/20 flex items-center justify-center text-white/40 hover:text-red-400 transition hidden">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
                
                <div class="absolute bottom-4 right-4 text-xs text-white/30">
                    <span id="char-count">0</span>/1000
                </div>
            </div>
            
            <div id="examples-area" class="p-4 pt-2">
                <div class="flex items-center gap-2 text-white/40 text-sm mb-3">
                    <i data-lucide="lightbulb" class="w-4 h-4"></i>
                    <span id="ex-label">উদাহরণ</span>
                </div>
                <div class="flex flex-wrap gap-2" id="example-chips">
                </div>
            </div>
        </div>

        <div class="mt-4 animate-fade-up" style="animation-delay: 0.4s;">
            <button onclick="toggleSettings()" class="w-full flex items-center justify-between px-5 py-4 rounded-2xl bg-white/[0.03] hover:bg-white/[0.05] border border-white/[0.08] transition text-left">
                <div class="flex items-center gap-3">
                    <i data-lucide="settings" class="w-5 h-5 text-white/60"></i>
                    <span id="settings-title" class="text-white/80 font-medium">উন্নত সেটিংস</span>
                </div>
                <i data-lucide="chevron-down" id="settings-arrow" class="w-5 h-5 text-white/40 transition-transform duration-300"></i>
            </button>

            <div id="settings-panel" class="hidden overflow-hidden transition-all duration-300">
                <div class="glass-card mt-2 p-5 rounded-2xl space-y-6">
                    
                    <div>
                        <label id="lbl-size" class="text-xs text-white/50 uppercase tracking-wider block mb-3">ছবির আকার</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button onclick="setSize('square')" class="size-btn active flex flex-col items-center gap-2 py-3 rounded-xl border bg-gradient-to-br from-[#089577]/30 to-[#059669]/30 border-[#089577]/50 text-white" data-val="square">
                                <i data-lucide="square" class="w-5 h-5"></i>
                                <span class="text-xs">বর্গ (1:1)</span>
                            </button>
                            <button onclick="setSize('portrait')" class="size-btn flex flex-col items-center gap-2 py-3 rounded-xl border bg-white/[0.02] border-white/[0.08] text-white/60 hover:bg-white/[0.05]" data-val="portrait">
                                <i data-lucide="smartphone" class="w-5 h-5"></i>
                                <span class="text-xs">পোর্ট্রেট</span>
                            </button>
                            <button onclick="setSize('landscape')" class="size-btn flex flex-col items-center gap-2 py-3 rounded-xl border bg-white/[0.02] border-white/[0.08] text-white/60 hover:bg-white/[0.05]" data-val="landscape">
                                <i data-lucide="monitor" class="w-5 h-5"></i>
                                <span class="text-xs">ল্যান্ডস্কেপ</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label id="lbl-style" class="text-xs text-white/50 uppercase tracking-wider block mb-3">শিল্পের ধরন</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2" id="style-grid">
                        </div>
                    </div>

                    <div>
                        <label id="lbl-enhance" class="text-xs text-white/50 uppercase tracking-wider block mb-3">উন্নতি</label>
                        <div class="space-y-3">
                            <label class="flex items-center justify-between cursor-pointer group">
                                <span class="text-white/70 text-sm">💎 HD Quality</span>
                                <div class="relative w-12 h-6 rounded-full bg-white/10 transition-colors duration-300" id="toggle-bg-hd">
                                    <input type="checkbox" id="check-hd" class="hidden" checked onchange="toggleSwitch('hd')">
                                    <div class="absolute top-1 left-1 bg-white w-4 h-4 rounded-full shadow transition-transform duration-300" id="toggle-dot-hd" style="transform: translateX(24px);"></div>
                                </div>
                            </label>
                            <label class="flex items-center justify-between cursor-pointer group">
                                <span class="text-white/70 text-sm">🌈 Vibrant Colors</span>
                                <div class="relative w-12 h-6 rounded-full bg-white/10 transition-colors duration-300" id="toggle-bg-vib">
                                    <input type="checkbox" id="check-vib" class="hidden" onchange="toggleSwitch('vib')">
                                    <div class="absolute top-1 left-1 bg-white w-4 h-4 rounded-full shadow transition-transform duration-300" id="toggle-dot-vib"></div>
                                </div>
                            </label>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="mt-6 animate-fade-up" style="animation-delay: 0.5s;">
            <button onclick="generateImage()" id="btn-generate" class="btn-primary w-full py-4 rounded-2xl text-white font-semibold text-lg relative overflow-hidden transition-all disabled:opacity-70 disabled:cursor-not-allowed">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <i data-lucide="wand-2" class="w-5 h-5"></i>
                    <span id="btn-text">ছবি তৈরি করুন</span>
                </span>
            </button>
        </div>

        <div id="loading-overlay" class="fixed inset-0 z-[150] flex flex-col items-center justify-center bg-[#021a14]/90 backdrop-blur-xl hidden">
            <div class="relative w-32 h-32 mb-8">
                <div class="absolute inset-0 rounded-full border-4 border-[#089577]/20 border-t-[#089577] animate-spin-slow"></div>
                <div class="absolute inset-4 rounded-full border-4 border-[#059669]/20 border-t-[#059669] animate-spin-fast" style="animation-direction: reverse;"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                     <i data-lucide="sparkles" class="w-8 h-8 text-[#089577] animate-pulse"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold mb-2 bg-gradient-to-r from-[#089577] to-[#059669] bg-clip-text text-transparent">তৈরি হচ্ছে...</h3>
            <p class="text-white/60 text-sm">অনুগ্রহ করে অপেক্ষা করুন</p>
        </div>

        <div id="results-container" class="mt-10 hidden animate-fade-up">
            <h3 class="text-white/50 text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
                <span class="w-8 h-px bg-white/20"></span>
                <span id="txt-results">ফলাফল</span>
            </h3>
            <div id="image-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            </div>
        </div>

        <div id="history-container" class="mt-12 hidden animate-fade-up">
            <div class="glass-card p-4 rounded-2xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2 text-white/80 font-medium">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                        <span id="txt-history">সাম্প্রতিক</span>
                    </div>
                    <button onclick="clearHistory()" class="text-red-400/70 hover:text-red-400 text-xs flex items-center gap-1 px-2 py-1 hover:bg-red-500/10 rounded">
                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                        <span id="txt-clear">মুছুন</span>
                    </button>
                </div>
                <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide scroll-smooth" id="history-scroll">
                </div>
            </div>
        </div>


    </main>

<?php include 'footer.php'; ?>