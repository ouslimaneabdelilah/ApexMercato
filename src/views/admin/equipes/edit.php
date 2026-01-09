<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-3 font-mono">
            <a href="/admin/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <a href="/admin/equipes" class="hover:text-indigo-600 transition-colors">Teams</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">Edit Team</span>
        </div>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Edit Team</h1>
                <p class="text-slate-500 mt-2">Update information for <?= htmlspecialchars($equipe->getName()) ?></p>
            </div>
            <span class="px-4 py-2 bg-indigo-100 text-indigo-700 text-sm font-bold rounded-xl font-mono border border-indigo-200">
                TEAM-<?= str_pad($equipe->getId(), 6, '0', STR_PAD_LEFT) ?>
            </span>
        </div>
    </div>

    <!-- Error Handling -->
    <?php if (isset($errors) && !empty($errors)): ?>
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-center space-x-3 mb-2">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                <span class="text-red-700 font-semibold">Please correct the following errors:</span>
            </div>
            <ul class="list-disc list-inside text-red-600 text-sm space-y-1 ml-8">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/equipe/update/<?= $equipe->getId() ?>" method="POST" class="space-y-6">
        <!-- Basic Information -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="shield" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Team Information</h2>
                    <p class="text-sm text-slate-500">Basic details about the team</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Team Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                        Team Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" 
                           value="<?= htmlspecialchars($equipe->getName()) ?>" required 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <!-- Manager -->
                <div>
                    <label for="manager" class="block text-sm font-semibold text-slate-700 mb-2">
                        Manager Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="manager" name="manager" 
                           value="<?= htmlspecialchars($equipe->getManager()) ?>" required 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <!-- Budget -->
                <div>
                    <label for="budget" class="block text-sm font-semibold text-slate-700 mb-2">
                        Annual Budget ($) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="budget" name="budget" 
                           value="<?= $equipe->getBudget() ?>" required min="0" step="1000" 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center justify-between pt-6 border-t border-slate-200">
            <a href="/admin/equipes" class="px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>
            <div class="flex items-center space-x-3">
                <button type="button" 
                        onclick="if(confirm('Are you sure you want to delete this team?')) { document.getElementById('delete-form').submit(); }"
                        class="px-6 py-3 text-sm font-semibold text-red-600 hover:bg-red-50 rounded-xl transition-all flex items-center space-x-2">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Delete Team</span>
                </button>
                <button type="submit" 
                        class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-lg flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>
    </form>

    <form id="delete-form" action="/admin/equipe/delete/<?= $equipe->getId() ?>" method="POST" class="hidden"></form>
</div>

<script>
    lucide.createIcons();
</script>