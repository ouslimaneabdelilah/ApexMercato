<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-3 font-mono">
            <a href="/admin/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <a href="/admin/contrats" class="hover:text-indigo-600 transition-colors">Contracts</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">Edit Agreement</span>
        </div>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900">Modify Terms</h1>
                <p class="text-slate-500 mt-1">Update financial clauses or extend contract duration.</p>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Contract Ref</span>
                <span class="px-4 py-2 bg-slate-900 text-indigo-400 text-sm font-mono rounded-xl border border-slate-800 shadow-sm">
                    CT-2026-77A2
                </span>
            </div>
        </div>
    </div>

    <form action="/admin/contrats/update/1" method="POST" class="space-y-6">
        
        <div class="bg-slate-50 rounded-3xl border border-slate-200 p-6 opacity-80">
            <div class="flex items-center space-x-3 mb-4">
                <i data-lucide="lock" class="w-4 h-4 text-slate-400"></i>
                <h2 class="text-xs font-black text-slate-500 uppercase tracking-widest">Locked Properties (Readonly)</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Signing Date</label>
                    <input type="text" value="2024-01-15" readonly class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm font-mono text-slate-500 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Player</label>
                    <input type="text" value="s1mple" readonly class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold text-slate-500 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Organization</label>
                    <input type="text" value="Natus Vincere" readonly class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold text-slate-500 cursor-not-allowed">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
            <div class="flex items-center space-x-3 mb-6">
                <div class="p-2 bg-emerald-50 rounded-xl">
                    <i data-lucide="banknote" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Financial Adjustments</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label for="salary" class="block text-sm font-bold text-slate-700 mb-2">Monthly Salary ($)</label>
                    <input type="number" id="salary" name="salary" value="45000" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm font-black text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                </div>
                <div>
                    <label for="buyout" class="block text-sm font-bold text-slate-700 mb-2">Buyout Clause ($)</label>
                    <input type="number" id="buyout" name="buyout" value="2500000" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm font-black text-emerald-600 focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
            <div class="flex items-center space-x-3 mb-6">
                <div class="p-2 bg-indigo-50 rounded-xl">
                    <i data-lucide="calendar" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Duration & Status</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label for="end_date" class="block text-sm font-bold text-slate-700 mb-2">Expiration Date</label>
                    <input type="date" id="end_date" name="end_date" value="2026-12-31" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                </div>
                <div>
                    <label for="status" class="block text-sm font-bold text-slate-700 mb-2">Agreement Status</label>
                    <select id="status" name="status" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="active" selected>Active / Binding</option>
                        <option value="pending_renewal">Pending Renewal</option>
                        <option value="terminated">Terminated</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-6 border-t border-slate-200">
            <button type="button" class="px-6 py-3 text-sm font-bold text-rose-600 hover:bg-rose-50 rounded-2xl transition-all flex items-center space-x-2 border border-transparent hover:border-rose-100">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                <span>Void Contract</span>
            </button>
            
            <div class="flex items-center space-x-3">
                <a href="/admin/contrats" class="px-6 py-3 text-sm font-bold text-slate-400 hover:text-slate-600 transition-all">
                    Cancel
                </a>
                <button type="submit" class="px-10 py-4 bg-slate-900 text-white rounded-2xl hover:bg-black font-black text-sm transition-all shadow-xl shadow-slate-200 flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4 text-indigo-400"></i>
                    <span>Update Agreement</span>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    lucide.createIcons();
</script>