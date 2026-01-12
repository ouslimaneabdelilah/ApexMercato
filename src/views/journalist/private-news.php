<?php if(!isset($isDashboard)): ?>
<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Intel Feed</h1>
            <p class="text-slate-500 mt-1 font-medium">Real-time chronological logs from the Apex Financial Engine.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="flex h-3 w-3 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
            </span>
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Live Monitoring Active</span>
        </div>
    </div>
<?php else: ?>
<div class="space-y-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Private Intel Feed</h2>
            <p class="text-sm text-slate-500">Real-time chronological transfer logs</p>
        </div>
        <span class="flex h-3 w-3 relative">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
        </span>
    </div>
<?php endif; ?>

    <div class="relative space-y-6 before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-200 before:to-transparent">
        
        <?php if(empty($recentTransfers)): ?>
            <div class="text-center py-12">
                <p class="text-slate-400 italic">No recent market activity detected.</p>
            </div>
        <?php else: ?>
            <?php foreach($recentTransfers as $index => $t): ?>
                <?php 
                    $isOdd = $index % 2 !== 0; 
                    $entityName = "Unknown Asset";
                    $icon = "help-circle";
                    $colorClass = "bg-slate-900";
                    
                    if($t->getJoueur()) {
                        $entityName = $t->getJoueur()->getName();
                        $icon = "user";
                        $colorClass = "bg-indigo-600";
                    } elseif($t->getCoach()) {
                        $entityName = $t->getCoach()->getName();
                        $icon = "clipboard-signature";
                        $colorClass = "bg-amber-600";
                    }

                    $sourceName = $t->getSourceTeam() ? $t->getSourceTeam()->getName() : 'Free Agency';
                    $destName = $t->getDestinationTeam() ? $t->getDestinationTeam()->getName() : 'Unknown Team';
                ?>
                <div class="relative flex items-center justify-between md:justify-normal <?= $isOdd ? 'md:flex-row-reverse' : '' ?> group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-2xl border border-white <?= $colorClass ?> text-white shadow shadow-slate-300 shrink-0 md:order-1 <?= $isOdd ? 'md:-translate-x-1/2' : 'md:translate-x-1/2' ?> z-10 transition-transform group-hover:scale-110">
                        <i data-lucide="<?= $icon ?>" class="w-4 h-4"></i>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <time class="text-[10px] font-black text-indigo-600 uppercase">
                                <?= date('d M Y • H:i', strtotime($t->getDateTransfert())) ?>
                            </time>
                            <span class="text-[10px] font-mono font-bold text-slate-400 tracking-tighter">REF: TR-<?= str_pad($t->getId(), 4, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <h3 class="text-sm font-black text-slate-900 mb-2 italic">Transfer Execution</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            <span class="text-slate-900 font-bold"><?= htmlspecialchars($entityName) ?></span> was transferred from 
                            <span class="font-semibold"><?= htmlspecialchars($sourceName) ?></span> to 
                            <span class="font-semibold"><?= htmlspecialchars($destName) ?></span>. 
                            Value: <span class="text-emerald-600 font-bold">$<?= number_format($t->getMontant(), 2) ?>M</span>.
                        </p>
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Source: FinancialEngine</span>
                            <button class="text-xs font-black text-indigo-600 hover:text-indigo-700">View Audit</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>

    <?php if(!isset($isDashboard)): ?>
    <div class="text-center py-8">
        <button class="px-8 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-slate-50 transition-all shadow-sm">
            Load Historical Intel
        </button>
    </div>
    <?php endif; ?>
</div>

