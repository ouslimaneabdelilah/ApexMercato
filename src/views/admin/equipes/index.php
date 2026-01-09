<?php
// FILE: src/views/admin/equipes/index.php
?>
<div class="space-y-6 no-scrollbar">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">
                Teams Management
            </h1>
            <p class="text-slate-500 mt-1 font-medium">
                Manage and monitor your teams and their performance
            </p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="/admin/equipe/create"
               class="flex items-center space-x-2 px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all shadow-md font-semibold">
                <i data-lucide="plus" class="w-5 h-5"></i>
                <span>Add New Team</span>
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                        <th class="px-6 py-4">Team Profile</th>
                        <th class="px-6 py-4">Manager</th>
                        <th class="px-6 py-4">Budget</th>
                        <th class="px-6 py-4 text-center">Roster</th>
                        <th class="px-6 py-4 text-center">Staff</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                <?php if (!empty($equipes)): ?>
                    <?php foreach ($equipes as $equipe): ?>
                        <tr class="hover:bg-slate-50 transition-colors">

                            <!-- PROFILE -->
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-black text-xs">
                                        <?= strtoupper(substr($equipe->getName(), 0, 2)) ?>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 italic">
                                            <?= htmlspecialchars($equipe->getName()) ?>
                                        </div>
                                        <div class="text-xs text-slate-500 font-mono">
                                            ID: <?= $equipe->getId() ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- MANAGER -->
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                                        <i data-lucide="user" class="w-3 h-3"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700">
                                        <?= htmlspecialchars($equipe->getManager()) ?>
                                    </span>
                                </div>
                            </td>

                            <!-- BUDGET -->
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-emerald-600 font-mono">
                                    $<?= number_format($equipe->getBudget(), 2) ?>
                                </span>
                            </td>

                            <!-- PLAYERS -->
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-[10px] font-black uppercase border border-blue-100 tracking-wider">
                                    <?= count($equipe->getJoueurs()) ?> Players
                                </span>
                            </td>

                            <!-- COACHES -->
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-full text-[10px] font-black uppercase border border-purple-100 tracking-wider">
                                    <?= count($equipe->getCoachs()) ?> Coaches
                                </span>
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1">

                                    <a href="/admin/equipe/<?= $equipe->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-indigo-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all"
                                       title="View Details">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>

                                    <a href="/admin/equipe/edit/<?= $equipe->getId() ?>"
                                       class="p-2.5 text-slate-400 hover:text-slate-900 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all"
                                       title="Edit Team">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>

                                    <form action="/admin/equipe/delete/<?= $equipe->getId() ?>" 
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this team?');">
                                        <button type="submit"
                                                class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all"
                                                title="Delete Team">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-400 text-sm">
                            <i data-lucide="inbox" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
                            <p>No teams found.</p>
                            <p class="text-xs mt-1">Start by adding your first team to the system.</p>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between shrink-0">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">
                Showing <?= count($equipes) ?> Registered Team<?= count($equipes) !== 1 ? 's' : '' ?>
            </span>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>