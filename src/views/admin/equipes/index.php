<div class="space-y-6 no-scrollbar">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Team Management</h1>
            <p class="text-slate-500 mt-1 font-medium">
                Manage your organizations, budgets, and team rosters.
            </p>
        </div>
        <div class="flex items-center space-x-3">
            <button class="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                <i data-lucide="download-cloud" class="w-5 h-5"></i>
            </button>
            <a href="/admin/equipe/create"
               class="flex items-center space-x-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 font-bold">
                <i data-lucide="plus" class="w-5 h-5"></i>
                <span>Register Team</span>
            </a>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
        <div class="relative flex-1 max-w-lg">
            <i data-lucide="search"
               class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
            <input type="text"
                   placeholder="Search by Team Name or Manager..."
                   class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
        </div>

        <div class="flex items-center space-x-3">
            <select
                class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 focus:outline-none no-scrollbar">
                <option value="">All Regions</option>
                <option value="NA">North America</option>
                <option value="EU">Europe</option>
                <option value="KR">Korea</option>
                <option value="CN">China</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                    <th class="px-8 py-5">Team Profile</th>
                    <th class="px-6 py-5">Manager</th>
                    <th class="px-6 py-5">Budget Status</th>
                    <th class="px-6 py-5 text-center">Composition</th>
                    <th class="px-8 py-5 text-right">Actions</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                <?php if (empty($equipes)): ?>
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center text-slate-500 font-medium">
                            No teams found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($equipes as $equipe): ?>
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-black text-xs shadow-md shadow-indigo-100">
                                        <?= strtoupper(substr($equipe->getName(), 0, 2)) ?>
                                    </div>
                                    <div>
                                        <div class="font-black text-slate-900 text-base italic">
                                            <?= htmlspecialchars($equipe->getName()) ?>
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono">
                                            ID: TM-<?= $equipe->getId() ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <i data-lucide="user" class="w-3 h-3"></i>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">
                                        <?= htmlspecialchars($equipe->getManager()) ?>
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="text-sm font-black text-emerald-600">
                                    $<?= number_format($equipe->getBudget(), 2) ?>
                                </div>
                                <div class="text-[9px] text-slate-400 uppercase font-bold italic">
                                    Annual Budget
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center space-x-3">
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-[10px] font-black uppercase border border-blue-100 tracking-wider">
                                        <?= count($equipe->getJoueurs()) ?> Players
                                    </span>
                                    <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-lg text-[10px] font-black uppercase border border-purple-100 tracking-wider">
                                        <?= count($equipe->getCoachs()) ?> Staff
                                    </span>
                                </div>
                            </td>

                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    <a href="/admin/equipe/<?= $equipe->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-indigo-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all shadow-none hover:shadow-sm">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>

                                    <a href="/admin/equipe/edit/<?= $equipe->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-slate-900 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>

                                    <form action="/admin/equipe/delete/<?= $equipe->getId() ?>" method="POST" class="inline"
                                          onsubmit="return confirm('Confirm Deletion?');">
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