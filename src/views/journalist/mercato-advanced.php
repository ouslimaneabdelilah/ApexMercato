<div class="space-y-6">
    <?php if(!isset($isDashboard)): ?>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Mercato Deep-Dive</h1>
            <p class="text-slate-500 mt-1 font-medium">Advanced tracking of buyouts, commissions, and tax impacts.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="/journalist/export" class="flex items-center space-x-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 font-bold">
                <i data-lucide="download" class="w-5 h-5"></i>
                <span>Export Intelligence</span>
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="mb-4 flex items-center justify-between">
         <div>
            <h2 class="text-xl font-bold text-slate-900">Mercato Deep-Dive</h2>
            <p class="text-sm text-slate-500">Top market valuations and clauses</p>
        </div>
        <a href="/journalist/mercato-advanced" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">View All</a>
    </div>
    <?php endif; ?>

    <?php if(!isset($isDashboard)): ?>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center gap-6">
            <div class="flex-1">
                <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wide">Filter by Market Value</label>
                <div class="flex items-center space-x-4">
                    <input type="range" id="valueRange" min="0" max="5000000" step="50000" class="flex-1 h-2 bg-slate-100 rounded-lg appearance-none cursor-pointer accent-indigo-600" oninput="updateRangeLabel(this.value)">
                    <span id="rangeValue" class="text-sm font-black text-indigo-600 font-mono min-w-[100px]">$0</span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <select id="roleFilter" class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 outline-none focus:ring-2 focus:ring-indigo-500" onchange="filterTable()">
                    <option value="all">All Roles</option>
                    <option value="Duelist">Duelist</option>
                    <option value="Controller">Controller</option>
                    <option value="Initiator">Initiator</option>
                    <option value="Sentinel">Sentinel</option>
                </select>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="mercatoTable">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                        <th class="px-8 py-5">Asset / Player</th>
                        <th class="px-6 py-5">Buyout Clause (Est.)</th>
                        <th class="px-6 py-5">Agency Comm. (10%)</th>
                        <th class="px-6 py-5">Annual Cost (Poly)</th>
                        <th class="px-6 py-5">Market Trend</th>
                        <th class="px-8 py-5 text-right">Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php 
                        $displayPlayers = (isset($isDashboard) && $isDashboard) ? array_slice($players, 0, 5) : $players;
                        foreach($displayPlayers as $p): 
                    ?>
                        <?php 
                            $val = $p->getValeurMarchande();
                            $buyout = $val * 1.25; // Estimated 125%
                            $comm = $val * 0.10;
                            $cost = $p->getAnnualCost();
                        ?>
                        <tr class="hover:bg-slate-50/50 transition-all" data-value="<?= $val ?>" data-role="<?= htmlspecialchars($p->getRole()) ?>">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-black text-xs shadow-md shadow-indigo-100">
                                        <?= strtoupper(substr($p->getName(), 0, 2)) ?>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-sm italic"><?= htmlspecialchars($p->getName()) ?></div>
                                        <div class="text-[10px] text-slate-400 font-bold uppercase"><?= $p->getEquipe() ? htmlspecialchars($p->getEquipe()->getName()) : 'Free Agent' ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-sm font-black text-slate-900">$<?= number_format($buyout, 0) ?></div>
                                <div class="text-[9px] text-emerald-600 font-bold">LOCKED</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-sm font-bold text-indigo-600">$<?= number_format($comm, 0) ?></div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-sm font-black text-slate-900">$<?= number_format($cost, 0) ?></div>
                                <div class="text-[9px] text-slate-400 italic">Salary + Bonuses</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center text-emerald-500 font-bold text-xs">
                                    <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                                    +<?= rand(2, 25) ?>.%
                                </div>
                            </td>
                            <td class="px-8 py-5 text-right">
                                 <button class="p-2 bg-slate-100 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-white border border-transparent hover:border-slate-200 transition-all">
                                    <i data-lucide="file-search" class="w-4 h-4"></i>
                                 </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function updateRangeLabel(val) {
        document.getElementById('rangeValue').textContent = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumSignificantDigits: 3 }).format(val);
        filterTable();
    }

    function filterTable() {
        const threshold = parseFloat(document.getElementById('valueRange').value) || 0;
        const role = document.getElementById('roleFilter').value.toLowerCase();
        
        const rows = document.querySelectorAll('#mercatoTable tbody tr');
        rows.forEach(row => {
            const rowVal = parseFloat(row.getAttribute('data-value'));
            const rowRole = row.getAttribute('data-role').toLowerCase();
            
            let show = true;
            if(rowVal < threshold) show = false;
            if(role !== 'all' && !rowRole.includes(role)) show = false;
            
            row.style.display = show ? '' : 'none';
        });
    }
</script>