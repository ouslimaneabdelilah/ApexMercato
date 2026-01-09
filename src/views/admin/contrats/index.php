<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Contract Registry</h1>
            <p class="text-slate-500 mt-1">Legal documents and salary structures for all roster members.</p>
        </div>
        <a href="/admin/contrats/create" class="flex items-center space-x-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 font-bold">
            <i data-lucide="file-signature" class="w-5 h-5"></i>
            <span>New Contract</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Payroll</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">$842,500<span class="text-xs font-normal text-slate-400">/mo</span></h3>
            </div>
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600">
                <i data-lucide="banknote" class="w-6 h-6"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Buyout Potential</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">$14.2M</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Expiring Soon</p>
                <h3 class="text-2xl font-black text-rose-600 mt-1">5 <span class="text-xs font-normal text-slate-400">Contracts</span></h3>
            </div>
            <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600">
                <i data-lucide="calendar-clock" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                        <th class="px-8 py-5">Reference</th>
                        <th class="px-6 py-5">Contractor (Player)</th>
                        <th class="px-6 py-5">Employer (Team)</th>
                        <th class="px-6 py-5">Salary (Monthly)</th>
                        <th class="px-6 py-5">End Date</th>
                        <th class="px-8 py-5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="hover:bg-slate-50/80 transition-all cursor-pointer" onclick="window.location='/admin/contrats/show/1'">
                        <td class="px-8 py-5">
                            <span class="text-xs font-mono font-bold text-slate-400">CT-2026-77A2</span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="font-bold text-slate-900 text-sm">s1mple</div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-2">
                                <div class="w-6 h-6 bg-slate-900 rounded flex items-center justify-center text-[8px] text-white font-black">NV</div>
                                <span class="text-xs font-bold text-slate-700">Natus Vincere</span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-sm font-black text-slate-900">$45,000</div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-xs font-bold text-slate-600">31 DEC 2026</div>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[9px] font-black rounded-full border border-emerald-200">Active</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>