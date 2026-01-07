<?php include 'header.php'; ?>

<main class="relative z-10 pt-20 pb-20 px-4 max-w-6xl mx-auto min-h-screen">
    
    <div class="flex flex-col md:flex-row items-center justify-between mb-10 animate-fade-up">
        <div>
            <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-white via-[#089577] to-[#059669] bg-clip-text text-transparent mb-2">
                আমার গ্যালারি
            </h2>
            <p class="text-white/60">আপনার তৈরি করা সকল ছবির সংগ্রহ</p>
        </div>
        
        <div class="mt-4 md:mt-0 flex gap-3">
            <a href="index.php" class="px-5 py-2.5 rounded-xl border border-white/10 hover:bg-white/5 text-white/70 hover:text-white transition flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                নতুন তৈরি করুন
            </a>
            <button onclick="clearAllGallery()" class="px-5 py-2.5 rounded-xl bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 text-red-400 hover:text-red-300 transition flex items-center gap-2">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                সব মুছুন
            </button>
        </div>
    </div>

    <div id="empty-state" class="hidden flex flex-col items-center justify-center py-20 text-center animate-fade-in">
        <div class="w-24 h-24 rounded-full bg-white/5 flex items-center justify-center mb-6">
            <i data-lucide="image-off" class="w-10 h-10 text-white/20"></i>
        </div>
        <h3 class="text-xl font-semibold text-white/80 mb-2">কোনো ইতিহাস পাওয়া যায়নি</h3>
        <p class="text-white/40 max-w-md mx-auto mb-8">আপনি এখনো কোনো ছবি তৈরি করেননি। নতুন ছবি তৈরি করতে হোম পেজে যান।</p>
        <a href="index.php" class="btn-primary px-8 py-3 rounded-xl text-white font-medium hover:shadow-lg transition">
            ছবি তৈরি করুন
        </a>
    </div>

    <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 animate-fade-up" style="animation-delay: 0.2s;">
        </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadGallery();
});

function loadGallery() {
    let history = [];
    try {
        const saved = localStorage.getItem('chitro_history');
        history = saved ? JSON.parse(saved) : [];
        if (!Array.isArray(history)) history = [];
    } catch (e) {
        console.error('Failed to load gallery:', e);
        history = [];
    }
    
    const grid = document.getElementById('gallery-grid');
    const emptyState = document.getElementById('empty-state');
    
    if (!grid || !emptyState) {
        console.error('Gallery elements not found');
        return;
    }
    
    grid.innerHTML = '';

    if (history.length === 0) {
        emptyState.classList.remove('hidden');
        grid.classList.add('hidden');
        return;
    } else {
        emptyState.classList.add('hidden');
        grid.classList.remove('hidden');
    }

    history.forEach((img, index) => {
        if (!img || !img.url) return;
        
        const card = document.createElement('div');
        card.className = 'glass-card group rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 relative';
        
        // Escape HTML and quotes for safety
        const safeUrl = String(img.url).replace(/'/g, "\\'").replace(/"/g, '&quot;');
        const safePrompt = String(img.prompt || '').replace(/'/g, "\\'").replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        const displayPrompt = safePrompt.length > 100 ? safePrompt.substring(0, 100) + '...' : safePrompt;
        
        card.innerHTML = `
            <div class="aspect-square relative overflow-hidden bg-black/20">
                <img src="${safeUrl}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy" alt="Generated image">
                
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3 backdrop-blur-[2px]">
                    <button onclick="openModal('${safeUrl}', '${safePrompt}')" 
                        class="w-10 h-10 rounded-full bg-white/20 hover:bg-[#089577] text-white border border-white/20 transition flex items-center justify-center tooltip-trigger" title="View">
                        <i data-lucide="maximize-2" class="w-5 h-5"></i>
                    </button>
                    <button onclick="downloadImage('${safeUrl}')" 
                        class="w-10 h-10 rounded-full bg-white/20 hover:bg-blue-500 text-white border border-white/20 transition flex items-center justify-center tooltip-trigger" title="Download">
                        <i data-lucide="download" class="w-5 h-5"></i>
                    </button>
                    <button onclick="deleteSingle(${index})" 
                        class="w-10 h-10 rounded-full bg-white/20 hover:bg-red-500 text-white border border-white/20 transition flex items-center justify-center tooltip-trigger" title="Delete">
                        <i data-lucide="trash" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-4 border-t border-white/5">
                <p class="text-white/80 text-sm line-clamp-2 leading-relaxed h-10 mb-2">${displayPrompt}</p>
                <div class="flex items-center justify-between text-white/30 text-xs">
                    <span>${img.timestamp ? new Date(img.timestamp).toLocaleDateString() : 'N/A'}</span>
                    <span class="uppercase tracking-wider">AI Generated</span>
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
    
    if (typeof lucide !== 'undefined' && lucide.createIcons) {
        lucide.createIcons();
    }
}

function deleteSingle(index) {
    if (typeof index !== 'number' || index < 0) {
        console.error('Invalid index:', index);
        return;
    }
    
    if(!confirm('আপনি কি এই ছবিটি মুছে ফেলতে চান?')) return;
    
    try {
        let history = [];
        try {
            const saved = localStorage.getItem('chitro_history');
            history = saved ? JSON.parse(saved) : [];
            if (!Array.isArray(history)) history = [];
        } catch (e) {
            console.error('Failed to parse history:', e);
            return;
        }
        
        if (index >= history.length) {
            console.error('Index out of bounds');
            return;
        }
        
        history.splice(index, 1);
        localStorage.setItem('chitro_history', JSON.stringify(history));
        
        if (typeof showToast === 'function') {
            showToast('ছবি মুছে ফেলা হয়েছে', 'success');
        }
        loadGallery();
    } catch (e) {
        console.error('Failed to delete image:', e);
    }
}

function clearAllGallery() {
    if(!confirm('আপনি কি সব ইতিহাস মুছে ফেলতে চান? এটি আর ফিরিয়ে আনা যাবে না।')) return;
    
    try {
        localStorage.removeItem('chitro_history');
        if (typeof showToast === 'function') {
            showToast('সব ইতিহাস মুছে ফেলা হয়েছে', 'success');
        }
        loadGallery();
    } catch (e) {
        console.error('Failed to clear gallery:', e);
    }
}
</script>

<?php include 'footer.php'; ?>