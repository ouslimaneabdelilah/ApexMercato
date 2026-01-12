<div class="max-w-4xl mx-auto space-y-8">
    
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Edit Team</h1>
            <p class="text-slate-500 mt-1">
                Update organization details for <span class="text-indigo-600 font-bold"><?= htmlspecialchars($equipe->getName()) ?></span>.
            </p>
        </div>
        
        <a href="/admin/equipes"
        class="px-5 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 transition-all font-semibold">
        Back to list
    </a>
</div>

<!-- FORM -->
<form action="/admin/equipe/update/<?= $equipe->getId() ?>" method="POST" class="space-y-6" id="teamForm">

    <!-- TEAM INFO -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Team Information</h2>
                    <p class="text-sm text-slate-500">Organization details</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Team Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required
                    value="<?= htmlspecialchars($equipe->getName()) ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Manager Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="manager" required
                    value="<?= htmlspecialchars($equipe->getManager()) ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Annual Budget ($) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="budget" required min="0" step="1000"
                    value="<?= $equipe->getBudget() ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-emerald-600 font-bold">
                </div>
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
        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="/admin/equipes"
               class="px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>

            <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-lg flex items-center space-x-2 transition-all">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Update Team</span>
            </button>
        </div>
    </form>
</div>

<script>
    lucide.createIcons();
</script>