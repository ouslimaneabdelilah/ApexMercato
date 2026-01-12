<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="/admin/equipes"
                class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-indigo-600 transition-all">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>

            <div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-bold text-slate-900 italic">
                        <?= htmlspecialchars($equipe->getName()) ?>
                    </h1>
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-sm font-bold rounded-lg uppercase">
                        Active
                    </span>
                    <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-mono rounded-lg border border-slate-200">
                        ID: TM-<?= $equipe->getId() ?>
                    </span>
                </div>
                <p class="text-slate-500 text-sm mt-1">
                    Managed by <?= htmlspecialchars($equipe->getManager()) ?>
                </p>
            </div>
        </div>

        <div class="flex space-x-3">
            <a href="/admin/equipe/edit/<?= $equipe->getId() ?>"
                class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-semibold text-sm transition-all shadow-md flex items-center space-x-2">
                <i data-lucide="edit-3" class="w-4 h-4"></i>
                <span>Update Team</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT SIDEBAR -->
        <div class="space-y-6">
            <!-- TEAM CARD -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 text-center">
                <div class="w-24 h-24 bg-indigo-600 rounded-3xl mx-auto mb-4 flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-indigo-100 border-4 border-white">
                    <?= strtoupper(substr($equipe->getName(), 0, 2)) ?>
                </div>

                <h2 class="text-xl font-bold text-slate-900">
                    <?= htmlspecialchars($equipe->getName()) ?>
                </h2>

                <p class="text-indigo-600 font-bold text-base">
                    Professional Team
                </p>

                <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-2 gap-4">
                    <div class="text-left">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold tracking-widest">
                            Roster Size
                        </span>
                        <span class="text-lg font-black text-slate-900">
                            <?= count($equipe->getJoueurs()) ?> Players
                        </span>
                    </div>

                    <div class="text-left">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold tracking-widest">
                            Staff
                        </span>
                        <span class="text-lg font-bold text-slate-900">
                            <?= count($equipe->getCoachs()) ?> Coaches
                        </span>
                    </div>
                </div>
            </div>

            <!-- MANAGER INFO -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="user-check" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        Management
                    </h3>
                </div>

                <div class="space-y-3">
                    <div>
                        <span class="block text-xs text-slate-400 font-bold">General Manager</span>
                        <span class="text-sm text-indigo-600 font-medium">
                            <?= htmlspecialchars($equipe->getManager()) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- FINANCIAL ENGINE -->
            <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-xl shadow-slate-200">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">
                    Budget Allocation
                </h3>

                <div>
                    <span class="block text-xs text-slate-400">
                        Total Annual Budget
                    </span>
                    <span class="text-3xl font-black text-emerald-400">
                        $<?= number_format($equipe->getBudget(), 0) ?>
                    </span>
                    <p class="text-[10px] text-slate-500 mt-1 italic">
                        Available for transfers and salaries
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT CONTENT -->
        <div class="lg:col-span-2 space-y-6">
            <!-- ROSTER LIST -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center">
                        <i data-lucide="users" class="w-5 h-5 mr-3 text-indigo-600"></i>
                        Active Roster
                    </h3>
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase">
                        <?= count($equipe->getJoueurs()) ?> Players
                    </span>
                </div>

                <div class="p-0">
                    <?php if (count($equipe->getJoueurs()) > 0): ?>
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <tr>
                                <th class="px-6 py-4">Player</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Nationality</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                            <?php foreach ($equipe->getJoueurs() as $joueur): ?>
                                <tr class="hover:bg-slate-50/80 transition-all">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-[10px]">
                                                <?= strtoupper(substr($joueur->getPseudo(), 0, 2)) ?>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-slate-900"><?= htmlspecialchars($joueur->getPseudo()) ?></div>
                                                <div class="text-[10px] text-slate-500 font-mono"><?= htmlspecialchars($joueur->getName()) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold uppercase rounded-lg border border-slate-200">
                                                <?= htmlspecialchars($joueur->getRole()) ?>
                                            </span>
                                    </td>
                                    <td class="px-6 py-4">
                                            <span class="text-xs font-bold text-slate-500 uppercase flex items-center">
                                                <?= htmlspecialchars($joueur->getNationalite()) ?>
                                            </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="/admin/joueur/<?= $joueur->getId() ?>" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-white rounded-lg transition-all border border-transparent hover:border-slate-200">
                                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-slate-100 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                                <i data-lucide="user-x" class="w-8 h-8 text-slate-300"></i>
                            </div>
                            <p class="text-slate-500 font-semibold text-sm">
                                No players found in roster
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- COACHING STAFF -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center">
                        <i data-lucide="whistle" class="w-5 h-5 mr-3 text-purple-600"></i>
                        Coaching Staff
                    </h3>
                    <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-bold rounded-full uppercase">
                        <?= count($equipe->getCoachs()) ?> Coaches
                    </span>
                </div>

                <div class="p-6">
                    <?php if (count($equipe->getCoachs()) > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php foreach ($equipe->getCoachs() as $coach): ?>
                                <div class="flex items-center space-x-3 p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-purple-200 transition-colors">
                                    <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center text-purple-700 font-black text-sm">
                                        <?= strtoupper(substr($coach->getName(), 0, 2)) ?>
                                    </div>
                                    <div class="overflow-hidden">
                                        <p class="text-sm font-bold text-slate-900 truncate"><?= htmlspecialchars($coach->getName()) ?></p>
                                        <p class="text-[10px] text-slate-500 font-bold uppercase truncate"><?= htmlspecialchars($coach->getStyleCoach()) ?> Coach</p>
                                    </div>
                                    <a href="/admin/coach/<?= $coach->getId() ?>" class="ml-auto p-2 text-slate-300 hover:text-purple-600 transition-colors">
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-slate-400 text-sm italic">No coaching staff assigned</p>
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