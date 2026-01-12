<div class="min-h-[80vh] flex items-center justify-center px-4 text-center">
    <div class="max-w-2xl w-full">
        <div class="mb-10 relative">
            <div class="absolute inset-0 bg-rose-500/5 blur-[100px] rounded-full"></div>
            <div class="relative w-40 h-40 bg-rose-50 border border-rose-100 rounded-[3rem] mx-auto flex items-center justify-center shadow-2xl shadow-rose-100 rotate-3 group hover:rotate-0 transition-transform duration-500">
                <i data-lucide="server-crash" class="w-20 h-20 text-rose-600"></i>
            </div>
        </div>

        <div class="space-y-4">
            <div class="inline-block px-4 py-1.5 bg-rose-100 text-rose-700 rounded-full text-[10px] font-black uppercase tracking-[0.3em] mb-2">
                System Overload / Engine Failure
            </div>
            <h1 class="text-5xl font-black text-slate-900 tracking-tight italic">A technical breach occurred.</h1>
            <p class="text-slate-500 max-w-md mx-auto leading-relaxed">
                The <span class="font-bold text-slate-800">Financial Engine</span> or the <span class="font-bold text-slate-800">Database Interface</span> encountered an unhandled exception. Our systems are currently restoring data integrity.
            </p>
        </div>

        <div class="mt-8 mb-10 max-w-sm mx-auto bg-slate-900 rounded-2xl p-6 text-left border border-slate-800 shadow-2xl">
            <div class="flex items-center space-x-2 mb-3">
                <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                <div class="w-2 h-2 rounded-full bg-amber-500"></div>
                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
            </div>
            <code class="text-[10px] font-mono text-indigo-300 block leading-normal">
                [SYSTEM_FATAL]: PDOInterface->save() failed <br>
                [CAUSE]: Transaction lock on FinancialEngine.php <br>
                [REF]: ERR-500-APEX-<?= strtoupper(substr(uniqid(), -6)) ?>
            </code>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <button onclick="window.location.reload()" class="w-full sm:w-auto px-10 py-4 bg-slate-900 text-white rounded-2xl font-black text-sm hover:bg-black transition-all shadow-xl shadow-slate-200 flex items-center justify-center space-x-2 group">
                <i data-lucide="refresh-cw" class="w-4 h-4 group-hover:rotate-180 transition-transform duration-500"></i>
                <span>Re-initialize System</span>
            </button>
            <a href="/admin/dashboard" class="w-full sm:w-auto px-8 py-4 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all flex items-center justify-center">
                <i data-lucide="home" class="w-4 h-4 mr-2"></i>
                <span>Safety Dashboard</span>
            </a>
        </div>
        
        <p class="mt-8 text-xs font-bold text-slate-400 uppercase tracking-widest">If the problem persists, contact Apex Engineering Support.</p>
    </div>
</div>

<script>lucide.createIcons();</script>