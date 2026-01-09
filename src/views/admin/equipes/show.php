<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div class="flex items-center space-x-2 text-sm text-slate-500 font-mono">
            <a href="/admin/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <a href="/admin/equipes" class="hover:text-indigo-600 transition-colors">Teams</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">Team Profile</span>
        </div>
        <div class="flex items-center space-x-3">
            <a href="/admin/equipe/edit/<?= $equipe->getId() ?>" class="flex items-center space-x-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 transition-all font-semibold shadow-sm">
                <i data-lucide="edit-3" class="w-4 h-4 text-indigo-600"></i>
                <span>Edit Team</span>
            </a>
            <form action="/admin/equipe/delete/<?= $equipe->getId() ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this team? This action cannot be undone.');">
                <button type="submit" class="flex items-center space-x-2 px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all font-semibold shadow-md shadow-red-100">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Delete</span>
                </button>
            </form>
        </div>
    </div>

    <!-- TEAM COVER & HEADER -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-blue-700 to-indigo-800"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row md:items-end -mt-12 md:space-x-6">
                <!-- Logo -->
                <div class="w-32 h-32 bg-white p-2 rounded-3xl shadow-lg">
                    <div class="w-full h-full bg-slate-100 rounded-2xl flex items-center justify-center text-4xl font-bold text-indigo-700 border border-slate-100">
                        <?= strtoupper(substr($equipe->getName(), 0, 2)) ?>
                    </div>
                </div>
                
                <!-- Info -->
                <div class="mt-6 md:mt-0 flex-1 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900 leading-none italic"><?= htmlspecialchars($equipe->getName()) ?></h1>
                        <p class="text-slate-500 mt-2 flex items-center">
                            <i data-lucide="shield" class="w-4 h-4 mr-2"></i>
                            Professional E-Sports Team
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-center px-4 py-2 bg-emerald-50 rounded-2xl border border-emerald-100">
                            <span class="block text-xl font-bold text-emerald-600">
                                $<?= number_format($equipe->getBudget(), 2) ?>
                            </span>
                            <span class="text-xs text-emerald-500 uppercase font-bold tracking-wider">Budget</span>
                        </div>
                        <div class="text-center px-4 py-2 bg-slate-50 rounded-2xl border border-slate-100">
                            <span class="block text-xl font-bold text-slate-900"><?= count($equipe->getJoueurs()) ?></span>
                            <span class="text-xs text-slate-500 uppercase font-bold tracking-wider">Players</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- LEFT SIDEBAR -->
        <div class="md:col-span-1 space-y-6">
            <!-- DETAILS -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Team Details</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 text-sm">Team ID</span>
                        <span class="text-slate-900 font-mono text-xs bg-slate-100 px-2 py-1 rounded">
                            TEAM-<?= str_pad($equipe->getId(), 6, '0', STR_PAD_LEFT) ?>
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 text-sm block mb-1">Manager</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                                <i data-lucide="user" class="w-4 h-4 text-slate-500"></i>
                            </div>
                            <span class="text-slate-900 font-semibold text-sm">
                                <?= htmlspecialchars($equipe->getManager()) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STAFF SUMMARY -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Coaching Staff</h3>
                <?php if (!empty($equipe->getCoachs())): ?>
                    <div class="space-y-3">
                        <?php foreach ($equipe->getCoachs() as $coach): ?>
                        <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-xs font-bold text-indigo-600">
                                <?= strtoupper(substr($coach->getName(), 0, 1)) ?>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-sm font-bold text-slate-900 truncate"><?= htmlspecialchars($coach->getName()) ?></p>
                                <p class="text-[10px] text-slate-500 font-bold uppercase truncate"><?= htmlspecialchars($coach->getStyleCoach()) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-6">
                        <i data-lucide="users" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                        <p class="text-slate-400 text-sm">No coaches assigned</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- MAIN CONTENT (ROSTER) -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-indigo-50 rounded-xl">
                            <i data-lucide="users" class="w-5 h-5 text-indigo-600"></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900">Active Roster</h2>
                    </div>
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100">
                        <?= count($equipe->getJoueurs()) ?> Players
                    </span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <tr>
                                <th class="px-6 py-4">Player</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Nationality</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (!empty($equipe->getJoueurs())): ?>
                                <?php foreach ($equipe->getJoueurs() as $joueur): ?>
                                <tr class="hover:bg-slate-50/80 transition-all">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-[10px]">
                                                <?= strtoupper(substr($joueur->getName(), 0, 2)) ?>
                                            </div>
                                            <div class="text-sm font-bold text-slate-900"><?= htmlspecialchars($joueur->getName()) ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold uppercase rounded-lg border border-slate-200">
                                            <?= htmlspecialchars($joueur->getRole()) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-xs font-bold text-slate-500 uppercase flex items-center">
                                            <i data-lucide="map-pin" class="w-3 h-3 mr-1.5 opacity-50"></i>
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
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                        <i data-lucide="user-plus" class="w-10 h-10 text-slate-200 mx-auto mb-3"></i>
                                        <p class="text-sm">No players assigned to this team.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- STATS / ADDITIONAL INFO -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 flex flex-col items-center text-center">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Team Size</p>
                    <div class="text-2xl font-black text-slate-900">
                        <?= count($equipe->getJoueurs()) + count($equipe->getCoachs()) ?>
                    </div>
                    <p class="text-xs text-slate-400">Total Members</p>
                </div>
                <div class="bg-indigo-600 rounded-3xl shadow-lg shadow-indigo-200 p-6 flex flex-col items-center text-center text-white relative overflow-hidden">
                    <i data-lucide="trending-up" class="absolute -right-4 -bottom-4 w-20 h-20 text-white/10 rotate-12"></i>
                    <p class="text-xs font-bold text-indigo-200 uppercase tracking-widest mb-2">Efficiency</p>
                    <div class="text-2xl font-black">100%</div>
                    <p class="text-xs text-indigo-200">System Rating</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>