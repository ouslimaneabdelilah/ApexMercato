<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="/admin/coaches"
                class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-indigo-600 transition-all">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>

            <div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-bold text-slate-900 italic">
                        <?= htmlspecialchars($coach->getName()) ?>
                    </h1>
                    <span class="px-3 py-1 bg-purple-100 text-purple-700 text-sm font-bold rounded-lg uppercase">
                        <?= htmlspecialchars($coach->getStyleCoach()) ?>
                    </span>
                    <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-mono rounded-lg border border-slate-200">
                        ID: CCH-<?= $coach->getId() ?>
                    </span>
                </div>
                <p class="text-slate-500 text-sm mt-1">
                    <?= $coach->getAnneeExperience() ?> Years Experience • <?= htmlspecialchars($coach->getNationalite()) ?>
                </p>
            </div>
        </div>

        <div class="flex space-x-3">
            <a href="/admin/coaches/edit/<?= $coach->getId() ?>"
                class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-semibold text-sm transition-all shadow-md flex items-center space-x-2">
                <i data-lucide="edit-3" class="w-4 h-4"></i>
                <span>Update Profile</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT SIDEBAR -->
        <div class="space-y-6">
            <!-- COACH CARD -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl mx-auto mb-4 flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-indigo-100 border-4 border-white">
                    <?= strtoupper(substr($coach->getName(), 0, 2)) ?>
                </div>

                <h2 class="text-xl font-bold text-slate-900">
                    <?= htmlspecialchars($coach->getName()) ?>
                </h2>

                <p class="text-indigo-600 font-bold text-base">
                    Head Coach
                </p>

                <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-2 gap-4">
                    <div class="text-left">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold tracking-widest">
                            Experience
                        </span>
                        <span class="text-lg font-black text-slate-900">
                            <?= $coach->getAnneeExperience() ?> Yrs
                        </span>
                    </div>

                    <div class="text-left">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold tracking-widest">
                            Nationality
                        </span>
                        <span class="text-lg font-bold text-slate-900">
                            <?= htmlspecialchars($coach->getNationalite()) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- CONTACT INFO -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="mail" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        Contact
                    </h3>
                </div>

                <div class="space-y-3">
                    <div>
                        <span class="block text-xs text-slate-400 font-bold">Email</span>
                        <a href="mailto:<?= htmlspecialchars($coach->getEmail()) ?>" 
                           class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
                            <?= htmlspecialchars($coach->getEmail()) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- FINANCIAL ENGINE -->
            <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-xl shadow-slate-200">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">
                    Financial Summary
                </h3>

                <div>
                    <span class="block text-xs text-slate-400">
                        Total Annual Cost
                    </span>
                    <span class="text-3xl font-black">
                        $<?= number_format($coach->getAnnualCost(), 0) ?>
                    </span>
                    <p class="text-[10px] text-slate-500 mt-1 italic">
                        Salary per annum
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT CONTENT -->
        <div class="lg:col-span-2 space-y-6">
            <!-- CONTRACTS LIST -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center">
                        <i data-lucide="file-text" class="w-5 h-5 mr-3 text-emerald-600"></i>
                        Contracts
                    </h3>

                    <?php 
                    $contracts = $coach->getContrats();
                    $totalContracts = count($contracts);
                    ?>

                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full uppercase">
                        <?= $totalContracts ?> Active
                    </span>
                </div>

                <div class="p-8">
                    <?php if ($totalContracts > 0): ?>
                        <div class="space-y-4">
                            <?php foreach ($contracts as $index => $contrat): ?>
                                <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h4 class="text-base font-bold text-slate-900">
                                                Contract #<?= $index + 1 ?>
                                            </h4>
                                            <p class="text-xs text-slate-500 font-mono mt-1">
                                                ID: CRT-<?= $contrat->getId() ?>
                                            </p>
                                        </div>
                                        <span class="px-3 py-1 bg-emerald-600 text-white text-sm font-bold rounded-lg">
                                            $<?= number_format($contrat->getMontant(), 0) ?>
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4 font-mono text-sm">
                                        <div>
                                            <span class="block text-xs text-slate-500 mb-1">Start Date</span>
                                            <span class="text-slate-900 font-bold">
                                                <?= htmlspecialchars($contrat->getDateDebut()) ?>
                                            </span>
                                        </div>

                                        <div>
                                            <span class="block text-xs text-slate-500 mb-1">End Date</span>
                                            <span class="text-slate-900 font-bold">
                                                <?= htmlspecialchars($contrat->getDateEnd() ?? 'Ongoing') ?>
                                            </span>
                                        </div>
                                    </div>

                                    <?php if ($contrat->getDateEnd()): ?>
                                        <?php
                                        $endDate = new DateTime($contrat->getDateEnd());
                                        $today = new DateTime();
                                        $diff = $today->diff($endDate);
                                        $daysRemaining = $diff->days * ($endDate > $today ? 1 : -1);
                                        ?>
                                        <div class="mt-4 pt-4 border-t border-slate-200">
                                            <span class="text-xs text-slate-500">Time Remaining:</span>
                                            <span class="text-sm font-bold <?= $daysRemaining > 0 ? 'text-emerald-600' : 'text-rose-600' ?>">
                                                <?= $daysRemaining > 0 
                                                    ? $daysRemaining . ' days' 
                                                    : 'Expired ' . abs($daysRemaining) . ' days ago' ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-slate-100 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                                <i data-lucide="file-x" class="w-8 h-8 text-slate-300"></i>
                            </div>
                            <p class="text-slate-500 font-semibold text-sm">
                                No active contracts found for this coach
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
