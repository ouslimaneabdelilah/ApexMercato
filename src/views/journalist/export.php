<div class="max-w-5xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Export Intelligence</h1>
            <p class="text-slate-500 mt-1 font-medium">Download structured eSports market data for offline analysis.</p>
        </div>
        <div class="px-4 py-2 bg-indigo-50 rounded-2xl border border-indigo-100">
            <span class="text-[10px] font-black text-indigo-600 uppercase">Available Credits: Unlimited</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <form action="/journalist/export/generate" method="POST" class="space-y-6">
                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">1. Select Intelligence Source</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="source" value="players" class="peer hidden" checked>
                            <div class="p-4 border-2 border-slate-100 rounded-2xl group-hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 transition-all text-center">
                                <i data-lucide="users" class="w-6 h-6 mx-auto mb-2 text-slate-400 peer-checked:text-indigo-600"></i>
                                <span class="block text-xs font-black text-slate-900 uppercase">Players</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="source" value="teams" class="peer hidden">
                            <div class="p-4 border-2 border-slate-100 rounded-2xl group-hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 transition-all text-center">
                                <i data-lucide="shield" class="w-6 h-6 mx-auto mb-2 text-slate-400"></i>
                                <span class="block text-xs font-black text-slate-900 uppercase">Teams</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="source" value="transfers" class="peer hidden">
                            <div class="p-4 border-2 border-slate-100 rounded-2xl group-hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 transition-all text-center">
                                <i data-lucide="arrow-left-right" class="w-6 h-6 mx-auto mb-2 text-slate-400"></i>
                                <span class="block text-xs font-black text-slate-900 uppercase">Mercato</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">2. Choose Output Format</h3>
                    <div class="flex flex-wrap gap-4">
                        <button type="button" class="flex-1 min-w-[120px] p-4 bg-slate-50 border border-slate-200 rounded-2xl hover:border-indigo-500 transition-all group">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-indigo-100 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                                </div>
                                <div class="text-left">
                                    <span class="block text-xs font-black text-slate-900">CSV</span>
                                    <span class="text-[10px] text-slate-400">Spreadsheet</span>
                                </div>
                            </div>
                        </button>
                        <button type="button" class="flex-1 min-w-[120px] p-4 bg-slate-50 border border-slate-200 rounded-2xl hover:border-indigo-500 transition-all group">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-rose-100 rounded-lg group-hover:bg-rose-600 group-hover:text-white transition-colors">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </div>
                                <div class="text-left">
                                    <span class="block text-xs font-black text-slate-900">PDF</span>
                                    <span class="text-[10px] text-slate-400">Formatted Report</span>
                                </div>
                            </div>
                        </button>
                        <button type="button" class="flex-1 min-w-[120px] p-4 bg-slate-50 border border-slate-200 rounded-2xl hover:border-indigo-500 transition-all group">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-amber-100 rounded-lg group-hover:bg-amber-600 group-hover:text-white transition-colors">
                                    <i data-lucide="code" class="w-4 h-4"></i>
                                </div>
                                <div class="text-left">
                                    <span class="block text-xs font-black text-slate-900">JSON</span>
                                    <span class="text-[10px] text-slate-400">Raw API Data</span>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 font-bold text-sm uppercase tracking-widest flex items-center justify-center space-x-3 group">
                    <i data-lucide="download-cloud" class="w-5 h-5 group-hover:-translate-y-1 transition-transform"></i>
                    <span>Generate Export File</span>
                </button>
            </form>
        </div>

        <div class="space-y-6">
            <div class="bg-slate-900 rounded-3xl p-8 text-white shadow-xl shadow-slate-200">
                <h3 class="text-lg font-black italic mb-4">Export Guidelines</h3>
                <ul class="space-y-4 text-xs text-slate-400 leading-relaxed font-medium">
                    <li class="flex items-start space-x-3">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                        <span>Includes restricted buyout clauses and commission data.</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                        <span>Annual cost calculated via <span class="text-indigo-400 italic">FinancialEngine</span> polymorphism.</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-amber-500 shrink-0"></i>
                        <span>Data is for internal journalist use only (NDA applicable).</span>
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Recent Exports</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                        <div class="text-[10px] font-bold text-slate-900 italic">players_mercato_2026.csv</div>
                        <i data-lucide="download" class="w-3 h-3 text-slate-400 cursor-pointer hover:text-indigo-600"></i>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                        <div class="text-[10px] font-bold text-slate-900 italic">vitality_audit_q1.pdf</div>
                        <i data-lucide="download" class="w-3 h-3 text-slate-400 cursor-pointer hover:text-indigo-600"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

