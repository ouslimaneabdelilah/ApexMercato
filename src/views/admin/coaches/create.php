<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-3 font-mono">
            <a href="/admin/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <a href="/admin/coaches" class="hover:text-indigo-600 transition-colors">Coaches</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">Add New Coach</span>
        </div>
        <h1 class="text-3xl font-bold text-slate-900">Add New Coach</h1>
        <p class="text-slate-500 mt-2">Register a new strategic lead for your teams</p>
    </div>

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

    <?php if (isset($error)): ?>
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 flex items-center space-x-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
            <span class="text-red-700 font-medium"><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <form action="/admin/coaches/store" method="POST" enctype="multipart/form-data" class="space-y-6">

        <!-- PERSONAL INFO -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Personal Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        First Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="firstName" required
                           value="<?= isset($old['firstName']) ? htmlspecialchars($old['firstName']) : '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Alex">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Last Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lastName" required
                           value="<?= isset($old['lastName']) ? htmlspecialchars($old['lastName']) : '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Smith">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" required
                           value="<?= isset($old['email']) ? htmlspecialchars($old['email']) : '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="coach@email.com">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nationality <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nationality" required
                           value="<?= isset($old['nationality']) ? htmlspecialchars($old['nationality']) : '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Morocco">
                </div>
            </div>
        </div>

        <!-- PROFESSIONAL -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Professional Background</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Experience (years)
                    </label>
                    <input type="number" name="experience" min="0" max="50"
                           value="<?= isset($old['experience']) ? htmlspecialchars($old['experience']) : '0' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="0">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Coaching Style <span class="text-red-500">*</span>
                    </label>
                    <select name="style" required class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select style</option>
                        <option value="Tactical" <?= (isset($old['style']) && $old['style'] === 'Tactical') ? 'selected' : '' ?>>Tactical</option>
                        <option value="Aggressive" <?= (isset($old['style']) && $old['style'] === 'Aggressive') ? 'selected' : '' ?>>Aggressive</option>
                        <option value="Defensive" <?= (isset($old['style']) && $old['style'] === 'Defensive') ? 'selected' : '' ?>>Defensive</option>
                        <option value="Strategic" <?= (isset($old['style']) && $old['style'] === 'Strategic') ? 'selected' : '' ?>>Strategic</option>
                        <option value="Analytical" <?= (isset($old['style']) && $old['style'] === 'Analytical') ? 'selected' : '' ?>>Analytical</option>
                        <option value="Player-Centric" <?= (isset($old['style']) && $old['style'] === 'Player-Centric') ? 'selected' : '' ?>>Player-Centric</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- CONTRACT (OPTIONAL) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Contract Information (Optional)</h2>
                <label class="flex items-center space-x-3 cursor-pointer">
                    <span class="text-sm font-semibold text-slate-700">Add Contract</span>
                    <div class="relative">
                        <input type="checkbox" id="hasContractToggle" name="hasContract" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:bg-indigo-600 transition-colors"></div>
                        <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
                    </div>
                </label>
            </div>

            <div id="contractFields" class="hidden space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Start Date</label>
                        <input type="date" name="contractStartDate" id="contractStartDate"
                               class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">End Date</label>
                        <input type="date" name="contractEndDate" id="contractEndDate"
                               class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Monthly Salary (€)</label>
                        <input type="number" name="salary" min="0" step="100" placeholder="5000"
                               class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
                    <div class="flex items-start space-x-3">
                        <i data-lucide="info" class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <h4 class="text-sm font-bold text-indigo-900 mb-1">Contract Terms</h4>
                            <p class="text-xs text-indigo-700">The contract will be automatically created and associated with this coach.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- IMAGE -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Profile Picture</h2>
            <input type="file" name="profilePicture" accept="image/*"
                   class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        <!-- ACTIONS -->
        <div class="flex justify-between pt-4">
            <a href="/admin/coaches" class="px-6 py-3 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 transition-all">
                Cancel
            </a>
            <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-lg">
                Create Coach
            </button>
        </div>
    </form>
</div>

<script>
    lucide.createIcons();
    
    // Toggle contract fields
    document.getElementById('hasContractToggle')?.addEventListener('change', function(e) {
        const contractFields = document.getElementById('contractFields');
        
        if (e.target.checked) {
            contractFields.classList.remove('hidden');
            // Set default dates
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('contractStartDate').value = today;
            
            const twoYearsLater = new Date();
            twoYearsLater.setFullYear(twoYearsLater.getFullYear() + 2);
            document.getElementById('contractEndDate').value = twoYearsLater.toISOString().split('T')[0];
        } else {
            contractFields.classList.add('hidden');
            contractFields.querySelectorAll('input').forEach(input => input.value = '');
        }
    });
</script>
