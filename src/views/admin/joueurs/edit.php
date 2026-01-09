<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-3 font-mono">
            <a href="/admin/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <a href="/admin/joueurs" class="hover:text-indigo-600 transition-colors">Players</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">Edit Player Profile</span>
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Edit Profile</h1>
                <p class="text-slate-500 mt-1">Update player information</p>
            </div>

            <div class="flex flex-col items-end">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                    Internal Reference
                </span>
                <span class="px-4 py-2 bg-slate-900 text-white text-sm font-mono rounded-xl">
                    PLY-<?= $joueur->getId() ?>
                </span>
            </div>
        </div>
    </div>

    <form action="/admin/joueur/update/<?= $joueur->getId() ?>" method="POST" class="space-y-6">

        <!-- GAMING IDENTITY -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="swords" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Player Identity</h2>
                    <p class="text-sm text-slate-500">Name, pseudo, role and market value</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Player Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           value="<?= htmlspecialchars($joueur->getName()) ?>"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Pseudo / Gamertag <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="pseudo"
                           value="<?= htmlspecialchars($joueur->getPseudo()) ?>"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Role <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="role"
                           value="<?= htmlspecialchars($joueur->getRole()) ?>"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Market Value ($)
                    </label>
                    <input type="number"
                           name="valeur_marchande"
                           step="0.01"
                           value="<?= $joueur->getValeurMarchande() ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-emerald-600 font-bold">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nationality
                    </label>
                    <input type="text"
                           name="nationalite"
                           value="<?= htmlspecialchars($joueur->getNationalite()) ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email"
                           name="email"
                           value="<?= htmlspecialchars($joueur->getEmail()) ?>"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>
        </div>

        <!-- TEAM ASSIGNMENT -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield" class="w-5 h-5 text-purple-600"></i>
                </div>
                <div class="flex-1">
                    <h2 class="text-lg font-bold text-slate-900">Team Assignment</h2>
                    <p class="text-sm text-slate-500">Current team affiliation</p>
                </div>
                
                <?php if ($joueur->getEquipe()): ?>
                <a href="/admin/equipe/<?= $joueur->getEquipe()->getId() ?>" 
                   class="px-4 py-2 bg-purple-100 text-purple-700 text-sm font-semibold rounded-lg hover:bg-purple-200 transition-all flex items-center space-x-2">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    <span>View Team</span>
                </a>
                <?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Team
                </label>
                <select name="equipe_id" id="equipe_id"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">Free Agent</option>
                    <?php foreach ($equipes as $equipe): ?>
                        <option value="<?= $equipe->getId() ?>" 
                                <?= ($joueur->getEquipe() && $joueur->getEquipe()->getId() === $equipe->getId()) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($equipe->getName()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <?php if ($joueur->getEquipe()): ?>
                <div class="mt-3 p-3 bg-purple-50 border border-purple-200 rounded-lg">
                    <div class="flex items-start space-x-2">
                        <i data-lucide="info" class="w-4 h-4 text-purple-600 flex-shrink-0 mt-0.5"></i>
                        <p class="text-xs text-purple-800">
                            Currently assigned to <strong><?= htmlspecialchars($joueur->getEquipe()->getName()) ?></strong>. 
                            Click "View Team" to see full team details and roster.
                        </p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ERROR DISPLAY -->
        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-red-900 mb-2">Validation Errors</h3>
                        <ul class="space-y-1">
                            <?php foreach ($errors as $error): ?>
                                <li class="text-sm text-red-700">• <?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ACTIONS -->
        <div class="flex items-center justify-between pt-6 border-t border-slate-200">
            <a href="/admin/joueurs"
               class="px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>

            <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-lg flex items-center space-x-2 transition-all">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Save Changes</span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
    });
</script>
