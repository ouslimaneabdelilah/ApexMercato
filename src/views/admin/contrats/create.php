<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-3 font-mono">
            <a href="/admin/contrats" class="hover:text-indigo-600 transition-colors">Contracts</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">New Legal Agreement</span>
        </div>
        <h1 class="text-3xl font-black text-slate-900">Draft New Contract</h1>
        <p class="text-slate-500 mt-1">Establish professional terms between players and organizations.</p>
    </div>

    <form action="/admin/contrats/store" method="POST" class="space-y-6">
        <div class="bg-slate-900 rounded-3xl p-6 border border-slate-800 shadow-xl flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-indigo-400">
                    <i data-lucide="fingerprint" class="w-6 h-6"></i>
                </div>
                <div>
                    <h2 class="text-white font-bold">System Generated Reference</h2>
                    <p class="text-slate-400 text-xs tracking-tight uppercase font-bold">Read-only Technical ID</p>
                </div>
            </div>
            <input type="text" value="CT-<?= date('Y') ?>-<?= strtoupper(bin2hex(random_bytes(2))) ?>" readonly class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-indigo-400 font-mono text-sm tracking-widest focus:outline-none">
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Contractual Parties</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">The Player (Contractor)</label>
                    <select name="player_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Select a Player...</option>
                        </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">The Team (Employer)</label>
                    <select name="team_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Select a Team...</option>
                        </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Financial Structure</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Monthly Base Salary ($)</label>
                    <div class="relative">
                        <i data-lucide="dollar-sign" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input type="number" name="salary" required class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-900" placeholder="e.g. 15000">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Buyout Clause / Release Fee ($)</label>
                    <div class="relative">
                        <i data-lucide="shield-alert" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input type="number" name="buyout" required class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none font-bold text-emerald-600" placeholder="e.g. 500000">
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Agreement Timeline</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Start Date (Lock on Save)</label>
                    <input type="date" name="start_date" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">End Date (Expiration)</label>
                    <input type="date" name="end_date" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-6 border-t border-slate-200">
            <a href="/admin/contrats" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">Discard Draft</a>
            <button type="submit" class="px-10 py-4 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 font-black text-sm transition-all shadow-xl shadow-indigo-100 flex items-center space-x-2">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span>Validate Agreement</span>
            </button>
        </div>
    </form>
</div>

<script>lucide.createIcons();</script>