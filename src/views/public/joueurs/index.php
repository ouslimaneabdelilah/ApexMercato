<div class="space-y-10 pb-20">
    <div class="text-center max-w-2xl mx-auto space-y-4">
        <h1 class="text-4xl font-black text-slate-900 tracking-tight italic uppercase">Elite Roster</h1>
        <p class="text-slate-500 font-medium">Discover the world-class professional athletes represented by Apex Management across all major titles.</p>
    </div>

    <div class="max-w-2xl mx-auto relative group">
        <div class="absolute inset-0 bg-indigo-500/5 blur-2xl rounded-full group-hover:bg-indigo-500/10 transition-all"></div>
        <div class="relative flex items-center bg-white border border-slate-200 rounded-[2rem] p-2 shadow-sm focus-within:ring-2 focus-within:ring-indigo-500 transition-all">
            <div class="pl-4 pr-2">
                <i data-lucide="search" class="w-5 h-5 text-slate-400"></i>
            </div>
            <input type="text" id="publicSearch" placeholder="Search by pseudo or role (e.g. s1mple, Duelist)..." class="w-full py-3 bg-transparent outline-none text-sm font-medium text-slate-900 placeholder:text-slate-400">
            <button class="px-6 py-3 bg-slate-900 text-white rounded-[1.5rem] font-black text-[10px] uppercase tracking-widest hover:bg-black transition-all">
                Search
            </button>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="playerGrid">
            <div class="player-card group bg-white border border-slate-200 rounded-[2.5rem] p-6 hover:shadow-xl transition-all duration-500" data-pseudo="s1mple" data-role="AWPer">
                <div class="relative mb-6">
                    <div class="w-full aspect-square bg-slate-100 rounded-[2rem] flex items-center justify-center overflow-hidden border border-slate-100 group-hover:scale-[1.02] transition-transform">
                        <i data-lucide="user" class="w-16 h-16 text-slate-300"></i>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-white rounded-xl shadow-lg border border-slate-100 flex items-center justify-center">
                        <span class="text-[10px] font-black italic">NV</span>
                    </div>
                </div>
                
                <div class="space-y-1">
                    <h3 class="text-xl font-black text-slate-900 group-hover:text-indigo-600 transition-colors">s1mple</h3>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Oleksandr Kostyliev</p>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-black rounded uppercase tracking-tighter">AWPer</span>
                    <span class="px-2 py-1 bg-slate-50 text-slate-500 text-[10px] font-black rounded uppercase tracking-tighter">Ukraine</span>
                </div>

                <a href="/public/joueurs/show/1" class="mt-6 flex items-center justify-center w-full py-3 border border-slate-100 bg-slate-50 rounded-2xl group-hover:bg-indigo-600 group-hover:text-white group-hover:border-indigo-600 transition-all font-black text-[10px] uppercase tracking-widest">
                    Full Profile
                </a>
            </div>

            <div class="player-card group bg-white border border-slate-200 rounded-[2.5rem] p-6 hover:shadow-xl transition-all duration-500" data-pseudo="TenZ" data-role="Duelist">
                <div class="relative mb-6">
                    <div class="w-full aspect-square bg-slate-100 rounded-[2rem] flex items-center justify-center overflow-hidden border border-slate-100 group-hover:scale-[1.02] transition-transform">
                        <i data-lucide="user" class="w-16 h-16 text-slate-300"></i>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-rose-600 rounded-xl shadow-lg flex items-center justify-center">
                        <span class="text-[10px] font-black italic text-white">SEN</span>
                    </div>
                </div>
                
                <div class="space-y-1">
                    <h3 class="text-xl font-black text-slate-900 group-hover:text-indigo-600 transition-colors">TenZ</h3>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tyson Ngo</p>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-black rounded uppercase tracking-tighter">Duelist</span>
                    <span class="px-2 py-1 bg-slate-50 text-slate-500 text-[10px] font-black rounded uppercase tracking-tighter">Canada</span>
                </div>

                <a href="/public/joueurs/show/2" class="mt-6 flex items-center justify-center w-full py-3 border border-slate-100 bg-slate-50 rounded-2xl group-hover:bg-indigo-600 group-hover:text-white group-hover:border-indigo-600 transition-all font-black text-[10px] uppercase tracking-widest">
                    Full Profile
                </a>
            </div>
            
            </div>
    </div>
</div>

<script>
    lucide.createIcons();

    const searchInput = document.getElementById('publicSearch');
    const cards = document.querySelectorAll('.player-card');

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        
        cards.forEach(card => {
            const pseudo = card.getAttribute('data-pseudo').toLowerCase();
            const role = card.getAttribute('data-role').toLowerCase();
            
            if (pseudo.includes(query) || role.includes(query)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>