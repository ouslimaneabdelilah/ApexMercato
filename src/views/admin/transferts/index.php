<div class="space-y-6 no-scrollbar">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Transfer History</h1>
            <p class="text-slate-500 mt-1 font-medium">
                Global log of all player movements and transactions.
            </p>
        </div>
        <div class="flex items-center space-x-3">
            <button class="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                <i data-lucide="download-cloud" class="w-5 h-5"></i>
            </button>
            <a href="/admin/transfert/create"
                class="flex items-center space-x-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 font-bold">
                <i data-lucide="arrow-right-left" class="w-5 h-5"></i>
                <span>Register Transfer</span>
            </a>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
        <div class="relative flex-1 max-w-lg">
            <i data-lucide="search"
                class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
            <input type="text"
                placeholder="Search by Team, Player or ID..."
                class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
        </div>
        <div class="flex items-center space-x-3">
            <select
                class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 focus:outline-none no-scrollbar">
                <option value="">All Transactions</option>
                <option value="buy">Buys</option>
                <option value="sell">Sells</option>
            </select>
        </div>
    </div>

    <!-- Transfers Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                        <th class="px-8 py-5">Date</th>
                        <th class="px-6 py-5">Subject</th>
                        <th class="px-6 py-5 text-right">From</th>
                        <th class="px-2 py-5 text-center"></th>
                        <th class="px-6 py-5">To</th>
                        <th class="px-6 py-5 text-right">Fee ($)</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($transferts)): ?>
                        <tr>
                            <td colspan="7" class="px-8 py-12 text-center text-slate-500 font-medium">
                                No transfers recorded.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transferts as $transfert): ?>
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="px-8 py-5 text-center">
                                    <span class="text-[10px] font-mono font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-md">
                                        <?= date('Y-m-d', strtotime($transfert->getDateTransfert())) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center space-x-3">
                                        <?php if ($transfert->getJoueur()): ?>
                                            <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-black text-xs">
                                                <?= substr($transfert->getJoueur()->getName(), 0, 1) ?>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($transfert->getJoueur()->getName()) ?></div>
                                                <div class="text-[10px] text-slate-400 font-black uppercase tracking-wider">Player</div>
                                            </div>
                                        <?php elseif ($transfert->getCoach()): ?>
                                            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 font-black text-xs">
                                                <?= substr($transfert->getCoach()->getName(), 0, 1) ?>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($transfert->getCoach()->getName()) ?></div>
                                                <div class="text-[10px] text-slate-400 font-black uppercase tracking-wider">Coach</div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-slate-400 italic">Unknown</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-right font-bold text-slate-500 text-xs">
                                    <?php if ($transfert->getSourceTeam()): ?>
                                        <?= htmlspecialchars($transfert->getSourceTeam()->getName()) ?>
                                    <?php else: ?>
                                        ID: <?= $transfert->getEquipeDepart() ?>
                                    <?php endif; ?>
                                </td>
                                <td class="px-2 py-5 text-center">
                                    <i data-lucide="arrow-right" class="w-3 h-3 text-slate-300 mx-auto"></i>
                                </td>
                                <td class="px-6 py-5 font-bold text-slate-900 text-xs">
                                    <?php if ($transfert->getDestinationTeam()): ?>
                                        <?= htmlspecialchars($transfert->getDestinationTeam()->getName()) ?>
                                    <?php else: ?>
                                        ID: <?= $transfert->getEquipeArrivee() ?>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <span class="font-mono font-bold text-slate-700 text-sm">
                                        $<?= number_format($transfert->getMontant(), 2) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase rounded-full tracking-wider border border-emerald-200">
                                        <?= htmlspecialchars($transfert->getStatus()) ?>
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <div class="flex items-center justify-end space-x-1">
                                        <a href="/admin/transfert/edit/<?= $transfert->getId() ?>"
                                            class="p-2.5 text-slate-400 hover:text-slate-900 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all">
                                            <i data-lucide="edit-2" class="w-4 h-4"></i>
                                        </a>
                                        <form action="/admin/transfert/delete/<?= $transfert->getId() ?>" method="POST" class="inline"
                                            onsubmit="return confirm('Undo this transfer?');">
                                            <button type="submit"
                                                class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>