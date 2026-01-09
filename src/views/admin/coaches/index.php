<div class="space-y-6 no-scrollbar">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">
                Coaches Management
            </h1>
            <p class="text-slate-500 mt-1 font-medium">
                Manage and monitor your professional coaching staff
            </p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="/admin/coaches/create"
               class="flex items-center space-x-2 px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all shadow-md font-semibold">
                <i data-lucide="plus" class="w-5 h-5"></i>
                <span>Add New Coach</span>
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                        <th class="px-6 py-4">Coach Profile</th>
                        <th class="px-6 py-4">Experience</th>
                        <th class="px-6 py-4">Tactical Style</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                <?php if (!empty($coaches)): ?>
                    <?php foreach($coaches as $coach): ?>
                        <tr class="hover:bg-slate-50 transition-colors">

                            <!-- PROFILE -->
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-black text-xs">
                                        <?php 
                                            $names = explode(' ', $coach->getName());
                                            echo strtoupper(substr($names[0],0,1) . (isset($names[1]) ? substr($names[1],0,1) : ''));
                                        ?>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 italic">
                                            <?= htmlspecialchars($coach->getName()) ?>
                                        </div>
                                        <div class="text-xs text-slate-500 font-mono">
                                            <?= htmlspecialchars($coach->getEmail()) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- EXPERIENCE -->
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-slate-700">
                                    <?= $coach->getAnneeExperience() ?> years
                                </span>
                            </td>

                            <!-- STYLE -->
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-full text-[10px] font-black uppercase border border-purple-100 tracking-wider">
                                    <?= htmlspecialchars($coach->getStyleCoach()) ?>
                                </span>
                            </td>

                            <!-- STATUS -->
                            <td class="px-6 py-4">
                                <?php
                                $contracts = $coach->getContrats();
                                $hasContract = !empty($contracts);
                                ?>
                                <?php if ($hasContract): ?>
                                <span class="flex items-center space-x-1.5 text-emerald-600 font-bold text-xs italic">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                    <span>Active</span>
                                </span>
                                <?php else: ?>
                                <span class="flex items-center space-x-1.5 text-slate-400 font-bold text-xs italic">
                                    <span class="w-1.5 h-1.5 bg-slate-300 rounded-full"></span>
                                    <span>No Contract</span>
                                </span>
                                <?php endif; ?>
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1">

                                    <a href="/admin/coach/<?= $coach->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-indigo-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all"
                                       title="View Details">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>

                                    <a href="/admin/coaches/edit/<?= $coach->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-slate-900 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all"
                                       title="Edit Coach">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>

                                    <form action="/admin/coach/delete/<?= $coach->getId() ?>" 
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this coach? This action cannot be undone.');">
                                        <button type="submit"
                                                class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all"
                                                title="Delete Coach">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-400 text-sm">
                            <i data-lucide="inbox" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
                            <p>No coaches found.</p>
                            <p class="text-xs mt-1">Start by adding your first coach to the system.</p>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between shrink-0">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">
                Showing <?= count($coaches) ?> Registered Coach<?= count($coaches) !== 1 ? 'es' : '' ?>
            </span>
            <?php if (!empty($coaches)): ?>
            <span class="text-xs text-slate-500">
                Total: <?= isset($totalCoaches) ? $totalCoaches : count($coaches) ?> coach<?= (isset($totalCoaches) ? $totalCoaches : count($coaches)) !== 1 ? 'es' : '' ?>
            </span>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>