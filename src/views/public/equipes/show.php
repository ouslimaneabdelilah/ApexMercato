<div class="max-w-6xl mx-auto space-y-10 pb-20 px-4">
    <nav class="flex items-center space-x-2 text-[10px] font-black text-slate-400 uppercase tracking-widest">
        <a href="/public/home" class="hover:text-indigo-600">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="/public/equipes" class="hover:text-indigo-600">Organizations</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-indigo-600"></i>
        <span class="text-slate-900">Karmine Corp</span>
    </nav>

    <div class="bg-slate-900 rounded-[3rem] p-8 md:p-12 text-white relative overflow-hidden shadow-2xl">
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="w-32 h-32 md:w-40 md:h-40 bg-white rounded-[2rem] flex items-center justify-center text-slate-900 font-black text-4xl shadow-xl italic">
                KC
            </div>
            <div class="text-center md:text-left space-y-4">
                <div class="space-y-1">
                    <h1 class="text-4xl md:text-6xl font-black italic tracking-tighter">Karmine Corp</h1>
                    <p class="text-indigo-400 font-bold uppercase tracking-widest text-sm">Paris, France • EMEA Region</p>
                </div>
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <div class="px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-xs font-bold">
                        Manager: Arthur Perticoz
                    </div>
                    <div class="px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-xs font-bold text-indigo-300">
                        12 Active Athletes
                    </div>
                </div>
            </div>
        </div>
        <i data-lucide="shield" class="absolute -right-10 -bottom-10 w-64 h-64 text-white/5 -rotate-12"></i>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <h2 class="text-2xl font-black text-slate-900 italic uppercase">Active Roster</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-indigo-500 transition-colors group">
                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mr-4">
                        <i data-lucide="user" class="w-6 h-6 text-slate-400 group-hover:text-indigo-600"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-slate-900 uppercase italic">Saken</h4>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Mid Lane • League of Legends</p>
                    </div>
                    <a href="/public/joueurs/show/1" class="ml-auto p-2 text-slate-300 hover:text-indigo-600">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                    </a>
                </div>
                
                <div class="flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-indigo-500 transition-colors group">
                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mr-4">
                        <i data-lucide="user" class="w-6 h-6 text-slate-400"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-slate-900 uppercase italic">Caliste</h4>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Bot Lane • League of Legends</p>
                    </div>
                    <a href="/public/joueurs/show/2" class="ml-auto p-2 text-slate-300">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] border border-slate-200 p-8 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">About Structure</h3>
                <p class="text-xs text-slate-500 leading-relaxed font-medium">
                    Karmine Corp, also known as the "Blue Wall," is one of the fastest-growing eSports organizations in Europe. With a massive fan base and elite performances in LoL and Valorant.
                </p>
                <div class="mt-6 pt-6 border-t border-slate-50 space-y-4">
                    <div class="flex items-center space-x-3 text-slate-600">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                        <span class="text-xs font-bold">www.karminecorp.fr</span>
                    </div>
                    <div class="flex items-center space-x-3 text-slate-600">
                        <i data-lucide="twitter" class="w-4 h-4"></i>
                        <span class="text-xs font-bold">@KarmineCorp</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>