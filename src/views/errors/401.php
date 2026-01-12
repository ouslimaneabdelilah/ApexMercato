<div class="min-h-[80vh] flex items-center justify-center px-4">
    <div class="max-w-lg w-full text-center space-y-8">
        <div class="relative">
            <div class="absolute inset-0 bg-indigo-500/10 blur-3xl rounded-full scale-150"></div>
            <div class="relative w-32 h-32 bg-white border border-slate-200 rounded-[2.5rem] mx-auto flex items-center justify-center shadow-2xl shadow-indigo-100">
                <i data-lucide="shield-alert" class="w-16 h-16 text-indigo-600"></i>
            </div>
        </div>

        <div class="space-y-3">
            <h1 class="text-7xl font-black text-slate-900 tracking-tighter">401</h1>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight italic">Access Restricted</h2>
            <p class="text-slate-500 max-w-sm mx-auto leading-relaxed">
                Your current credentials do not have the required permissions to access this professional sector of <span class="font-bold text-indigo-600 italic">Apex Management</span>.
            </p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 inline-flex items-center space-x-3">
            <div class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></div>
            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-widest">Security Protocol Level 4 Active</span>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
            <a href="/auth/login" class="w-full sm:w-auto px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 flex items-center justify-center space-x-2">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span>Sign In as Authorized Staff</span>
            </a>
            <a href="/public/home" class="w-full sm:w-auto px-8 py-4 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all flex items-center justify-center">
                <span>Back to Public View</span>
            </a>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>