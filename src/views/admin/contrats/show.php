<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="/admin/contrats" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-indigo-600 transition-all">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Contract CT-<?= str_pad($contrat->getId(), 6, '0', STR_PAD_LEFT) ?></h1>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Apex Legal Management System</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
             <button onclick="window.print()" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-slate-600 font-bold text-xs flex items-center space-x-2 hover:bg-slate-50">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print PDF</span>
            </button>
             <form action="/admin/contrat/delete/<?= $contrat->getId() ?>" method="POST" onsubmit="return confirm('Terminate this agreement? This cannot be undone.')">
                 <button type="submit" class="px-4 py-2 bg-rose-50 text-rose-600 border border-rose-100 rounded-xl font-bold text-xs flex items-center space-x-2 hover:bg-rose-100">
                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                    <span>Terminate Agreement</span>
                </button>
             </form>
        </div>
    </div>

    <div class="bg-white rounded-[40px] border border-slate-200 shadow-2xl shadow-slate-200/50 overflow-hidden">
        <div class="bg-indigo-600 px-8 py-3 flex items-center justify-between text-white">
            <div class="flex items-center space-x-2">
                <i data-lucide="shield-check" class="w-4 h-4 text-indigo-200"></i>
                <span class="text-[10px] font-black uppercase tracking-[0.2em]">Verified by FinancialEngine™</span>
            </div>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Status: Legally Binding</span>
        </div>

        <div class="p-12 space-y-12">
            <div class="flex flex-col md:flex-row items-center justify-center gap-12 text-center">
                <div class="space-y-3">
                    <div class="w-20 h-20 bg-slate-900 rounded-3xl mx-auto flex items-center justify-center text-white font-black text-xl">APEX</div>
                    <p class="font-black text-slate-900 uppercase text-xs tracking-widest">Organization</p>
                    <h4 class="text-lg font-bold text-indigo-600">Apex Management</h4>
                </div>
                <div class="h-px w-24 bg-slate-200 hidden md:block"></div>
                <div class="space-y-3">
                    <div class="w-20 h-20 bg-indigo-50 rounded-3xl mx-auto flex items-center justify-center text-indigo-600 border border-indigo-100">
                        <i data-lucide="user" class="w-10 h-10"></i>
                    </div>
                    <p class="font-black text-slate-400 uppercase text-xs tracking-widest">Contractor</p>
                    <h4 class="text-lg font-bold text-slate-900">
                        <?php 
                        if ($contrat->getJoueur()) {
                            echo htmlspecialchars($contrat->getJoueur()->getName());
                        } elseif ($contrat->getCoach()) {
                            echo htmlspecialchars($contrat->getCoach()->getName());
                        } else {
                            echo "Unknown";
                        }
                        ?>
                    </h4>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8 pt-12 border-t border-slate-50">
                <div>
                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Financial Terms</h5>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                            <span class="text-sm text-slate-500 font-medium">Monthly Salary</span>
                            <span class="text-sm font-black text-slate-900">$<?= number_format($contrat->getMontant(), 2) ?></span>
                        </div>
                        <div class="flex justify-between border-b border-slate-50 pb-2 bg-indigo-50/30 p-2 rounded-lg">
                            <span class="text-sm text-indigo-600 font-black">Annual Total Cost</span>
                            <span class="text-sm font-black text-indigo-600">$<?= number_format($contrat->getMontant() * 12, 2) ?></span>
                        </div>
                    </div>
                </div>

                <div>
                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Duration & Limits</h5>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                            <span class="text-sm text-slate-500 font-medium">Start Date</span>
                            <span class="text-sm font-mono font-bold text-slate-900"><?= $contrat->getDateDebut() ? date('Y-m-d', strtotime($contrat->getDateDebut())) : 'N/A' ?></span>
                        </div>
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                            <span class="text-sm text-slate-500 font-medium">Expiry Date</span>
                            <span class="text-sm font-mono font-bold text-rose-600"><?= $contrat->getDateEnd() ? date('Y-m-d', strtotime($contrat->getDateEnd())) : 'Ongoing' ?></span>
                        </div>
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                            <span class="text-sm text-slate-500 font-medium">Contract Type</span>
                            <span class="text-xs font-black text-slate-900 uppercase">
                                <?= $contrat->getJoueur() ? 'Professional Athlete' : 'Head Coach' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="px-8 py-6 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
            <a href="/admin/contrat/edit/<?= $contrat->getId() ?>" class="px-6 py-2 bg-white border border-slate-200 rounded-xl text-slate-700 font-bold text-xs hover:bg-slate-50 transition-all shadow-sm flex items-center space-x-2">
                <i data-lucide="settings-2" class="w-4 h-4"></i>
                <span>Edit Terms</span>
            </a>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>