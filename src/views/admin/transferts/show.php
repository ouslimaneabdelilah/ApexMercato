<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="/admin/transferts" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-indigo-600 transition-all">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Transfer #<?= $transfert->getId() ?></h1>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Apex Transfer Record</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
             <button onclick="window.print()" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-slate-600 font-bold text-xs flex items-center space-x-2 hover:bg-slate-50">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Record</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-[40px] border border-slate-200 shadow-2xl shadow-slate-200/50 overflow-hidden">
        <div class="bg-indigo-600 px-8 py-3 flex items-center justify-between text-white">
            <div class="flex items-center space-x-2">
                <i data-lucide="shield-check" class="w-4 h-4 text-indigo-200"></i>
                <span class="text-[10px] font-black uppercase tracking-[0.2em]">Verified Transaction</span>
            </div>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]"><?= date('M d, Y', strtotime($transfert->getDateTransfert())) ?></span>
        </div>

        <div class="p-12 space-y-12">
            <!-- Source -> Dest Flow -->
            <div class="flex flex-col md:flex-row items-center justify-center gap-12 text-center">
                <!-- Source Team -->
                <div class="space-y-3">
                    <div class="w-20 h-20 bg-slate-100 rounded-3xl mx-auto flex items-center justify-center text-slate-400 font-black text-xl border border-slate-200">
                        <?= $sourceTeam ? strtoupper(substr($sourceTeam->getName(), 0, 2)) : '??' ?>
                    </div>
                    <p class="font-black text-slate-400 uppercase text-xs tracking-widest">From</p>
                    <h4 class="text-lg font-bold text-slate-900">
                        <?= $sourceTeam ? htmlspecialchars($sourceTeam->getName()) : 'Unknown Team' ?>
                    </h4>
                </div>
                
                <!-- Arrow & Person -->
                <div class="flex flex-col items-center space-y-4">
                    <div class="px-6 py-2 bg-indigo-50 rounded-full border border-indigo-100 shadow-sm">
                        <span class="text-xs font-black text-indigo-600 uppercase italic tracking-tighter">
                            <?= $joueur ? htmlspecialchars($joueur->getName()) : ($coach ? htmlspecialchars($coach->getName()) : 'Unknown Person') ?>
                        </span>
                    </div>
                    <i data-lucide="move-right" class="w-12 h-12 text-indigo-200 hidden md:block"></i>
                    <i data-lucide="move-down" class="w-12 h-12 text-indigo-200 md:hidden"></i>
                </div>

                <!-- Destination Team -->
                <div class="space-y-3">
                    <div class="w-20 h-20 bg-indigo-50 rounded-3xl mx-auto flex items-center justify-center text-indigo-600 font-black text-xl border border-indigo-100">
                        <?= $destTeam ? strtoupper(substr($destTeam->getName(), 0, 2)) : '??' ?>
                    </div>
                    <p class="font-black text-slate-400 uppercase text-xs tracking-widest">To</p>
                    <h4 class="text-lg font-bold text-indigo-600">
                        <?= $destTeam ? htmlspecialchars($destTeam->getName()) : 'Unknown Team' ?>
                    </h4>
                </div>
            </div>

            <!-- Financials -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8 pt-12 border-t border-slate-50">
                <div>
                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Financial Breakdown</h5>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                            <span class="text-sm text-slate-500 font-medium">Transfer Fee</span>
                            <span class="text-sm font-black text-slate-900">$<?= number_format($transfert->getMontant(), 2) ?></span>
                        </div>
                         <!-- Placeholder for other fees if we had them -->
                        <div class="flex justify-between border-b border-slate-50 pb-2 bg-indigo-50/30 p-2 rounded-lg">
                            <span class="text-sm text-indigo-600 font-black">Total Transaction Value</span>
                            <span class="text-sm font-black text-indigo-600">$<?= number_format($transfert->getMontant(), 2) ?></span>
                        </div>
                    </div>
                </div>

                <div>
                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Metadata</h5>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                            <span class="text-sm text-slate-500 font-medium">Date Recorded</span>
                            <span class="text-sm font-mono font-bold text-slate-900"><?= $transfert->getDateTransfert() ?></span>
                        </div>
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                            <span class="text-sm text-slate-500 font-medium">Subject Type</span>
                            <span class="text-xs font-black text-slate-900 uppercase">
                                <?= $joueur ? 'Professional Player' : ($coach ? 'Head Coach' : 'Unknown') ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="px-8 py-6 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
            <a href="/admin/transfert/edit/<?= $transfert->getId() ?>" class="px-6 py-2 bg-white border border-slate-200 rounded-xl text-slate-700 font-bold text-xs hover:bg-slate-50 transition-all shadow-sm flex items-center space-x-2">
                <i data-lucide="settings-2" class="w-4 h-4"></i>
                <span>Edit Record</span>
            </a>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>