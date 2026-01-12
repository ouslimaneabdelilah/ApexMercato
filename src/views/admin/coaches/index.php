<div class="space-y-6 no-scrollbar">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Coach Management</h1>
            <p class="text-slate-500 mt-1 font-medium">
                Manage tactical staff and coaching contracts.
            </p>
        </div>
        <div class="flex items-center space-x-3">
            <button class="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                <i data-lucide="download-cloud" class="w-5 h-5"></i>
            </button>
            <a href="/admin/coaches/create"
               class="flex items-center space-x-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 font-bold">
                <i data-lucide="user-plus" class="w-5 h-5"></i>
                <span>Register Coach</span>
            </a>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
        <div class="relative flex-1 max-w-lg">
            <i data-lucide="search"
               class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
            <input type="text"
                   placeholder="Search by Name or Email..."
                   class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
        </div>

        <div class="flex items-center space-x-3">
            <select
                class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 focus:outline-none no-scrollbar">
                <option value="">All Styles</option>
                <option value="Tactical">Tactical</option>
                <option value="Technical">Technical</option>
                <option value="Mental">Mental</option>
                <option value="Physical">Physical</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                    <th class="px-8 py-5">Coach Profile</th>
                    <th class="px-6 py-5">Style & Experience</th>
                    <th class="px-6 py-5">Status</th>
                    <th class="px-6 py-5 italic">Annual Cost</th>
                    <th class="px-8 py-5 text-right">Actions</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                <?php if (empty($coaches)): ?>
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center text-slate-500 font-medium">
                            No coaches found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($coaches as $coach): ?>
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-black text-xs shadow-md shadow-indigo-100">
                                        <?= strtoupper(substr($coach->getName(), 0, 2)) ?>
                                    </div>
                                    <div>
                                        <div class="font-black text-slate-900 text-base italic">
                                            <?= htmlspecialchars($coach->getName()) ?>
                                        </div>
                                        <div class="text-xs text-slate-500 font-semibold">
                                            <?= htmlspecialchars($coach->getEmail()) ?>
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono">
                                            ID: CCH-<?= $coach->getId() ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <span
                                    class="px-3 py-1 bg-purple-50 text-purple-700 rounded-lg text-[10px] font-black uppercase border border-purple-100 tracking-wider">
                                    <?= htmlspecialchars($coach->getStyleCoach()) ?>
                                </span>
                                <div class="text-[10px] text-slate-400 mt-1 font-bold uppercase italic">
                                    <?= $coach->getAnneeExperience() ?> Years Exp.
                                </div>
                                <div class="mt-1 text-xs font-bold text-slate-500">
                                    <?= htmlspecialchars($coach->getNationalite()) ?>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <?php if (count($coach->getContrats()) > 0): ?>
                                    <div class="flex items-center space-x-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span class="text-xs font-bold text-emerald-700">Active</span>
                                    </div>
                                    <div class="text-[9px] text-slate-400 uppercase font-medium mt-1">
                                        <?= count($coach->getContrats()) ?> Contract(s)
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center space-x-2">
                                        <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                        <span class="text-xs font-bold text-slate-500">No Contract</span>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-5">
                                <div class="text-sm font-bold text-slate-900">
                                    $<?= number_format($coach->getAnnualCost(), 0) ?>
                                </div>
                                <div class="text-[9px] text-slate-500 uppercase font-black">
                                    Per Annum
                                </div>
                            </td>

                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    <a href="/admin/coach/<?= $coach->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-indigo-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all shadow-none hover:shadow-sm">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>

                                    <a href="/admin/coaches/edit/<?= $coach->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-slate-900 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>

                                    <form action="/admin/coach/delete/<?= $coach->getId() ?>" method="POST" class="inline"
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
