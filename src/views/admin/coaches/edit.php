<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-3 font-mono">
            <a href="/admin/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <a href="/admin/coaches" class="hover:text-indigo-600 transition-colors">Coaches</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">Edit Coach</span>
        </div>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Edit Coach</h1>
                <p class="text-slate-500 mt-2">Modify the profile and professional details of <?= htmlspecialchars($coach->getName()) ?></p>
            </div>
            <span class="px-4 py-2 bg-indigo-100 text-indigo-700 text-sm font-bold rounded-xl font-mono border border-indigo-200">
                COA-<?= str_pad($coach->getId(), 6, '0', STR_PAD_LEFT) ?>
            </span>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 flex items-center space-x-3">
        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
        <span class="text-red-700 font-medium">Error updating coach. Please check the form and try again.</span>
    </div>
    <?php endif; ?>

    <form action="/admin/coaches/update/<?= $coach->getId() ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="user" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Personal Information</h2>
                    <p class="text-sm text-slate-500">Update identity and contact info</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="firstName" class="block text-sm font-semibold text-slate-700 mb-2">
                        First Name <span class="text-red-500">*</span>
                    </label>
                    <?php 
                        $names = explode(' ', $coach->getName());
                        $firstName = $names[0] ?? '';
                        $lastName = isset($names[1]) ? implode(' ', array_slice($names, 1)) : '';
                    ?>
                    <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($firstName) ?>" required 
                           class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <div>
                    <label for="lastName" class="block text-sm font-semibold text-slate-700 mb-2">
                        Last Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="lastName" name="lastName" value="<?= htmlspecialchars($lastName) ?>" required 
                           class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($coach->getEmail()) ?>" required 
                           class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <div>
                    <label for="nationality" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nationality <span class="text-red-500">*</span>
                    </label>
                    <select id="nationality" name="nationality" required 
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Select country</option>
                        <?php
                        $countries = ['Morocco', 'France', 'USA', 'United Kingdom', 'Germany', 'Spain', 'South Korea', 'China', 'Brazil'];
                        foreach ($countries as $country):
                        ?>
                        <option value="<?= $country ?>" <?= $coach->getNationalite() === $country ? 'selected' : '' ?>>
                            <?= $country ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="briefcase" class="w-5 h-5 text-purple-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Professional Career</h2>
                    <p class="text-sm text-slate-500">Tactical specialization and seniority</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="game" class="block text-sm font-semibold text-slate-700 mb-2">
                        Specialization
                    </label>
                    <select id="game" name="game" 
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Select game</option>
                        <?php
                        $games = ['Valorant', 'League of Legends', 'CS2', 'Dota 2', 'Overwatch 2'];
                        foreach ($games as $game):
                        ?>
                        <option value="<?= $game ?>"><?= $game ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="experience" class="block text-sm font-semibold text-slate-700 mb-2">
                        Experience (Years)
                    </label>
                    <input type="number" id="experience" name="experience" min="0" max="50" 
                           class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <div class="md:col-span-2">
                    <label for="style" class="block text-sm font-semibold text-slate-700 mb-2">
                        Philosophy / Coaching Style <span class="text-red-500">*</span>
                    </label>
                    <select id="style" name="style" required 
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Select coaching style</option>
                        <?php
                        $styles = ['Tactical', 'Aggressive', 'Defensive', 'Analytical', 'Player-Centric', 'Strategic'];
                        foreach ($styles as $style):
                        ?>
                        <option value="<?= $style ?>" <?= $coach->getStyleCoach() === $style ? 'selected' : '' ?>>
                            <?= $style ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <?php 
            $contracts = $coach->getContrats(); 
            $currentContract = !empty($contracts) ? end($contracts) : null;
        ?>
        <?php if ($currentContract): ?>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="file-text" class="w-5 h-5 text-blue-600"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Contract Information</h2>
                            <p class="text-sm text-slate-500">Current contract details</p>
                        </div>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <span class="text-sm font-semibold text-slate-700">Edit Contract</span>
                            <div class="relative">
                                <input type="checkbox" id="editContract" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:bg-indigo-600 transition-colors"></div>
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Vue lecture seule (par défaut) -->
            <div id="contractReadOnly" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="text-xs text-slate-500 mb-1">Start Date</div>
                    <div class="text-sm font-semibold text-slate-900">
                        <?= date('d M Y', strtotime($currentContract->getDateDebut())) ?>
                    </div>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="text-xs text-slate-500 mb-1">End Date</div>
                    <div class="text-sm font-semibold text-slate-900">
                        <?= date('d M Y', strtotime($currentContract->getDateEnd())) ?>
                    </div>
                </div>
                <div class="p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                    <div class="text-xs text-indigo-600 mb-1">Monthly Salary</div>
                    <div class="text-sm font-bold text-indigo-700">
                        <?= number_format($currentContract->getMontant(), 0, ',', ' ') ?>€
                    </div>
                </div>
            </div>

            <!-- Formulaire d'édition (masqué par défaut) -->
            <div id="contractEditFields" class="hidden space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="contractStartDate" class="block text-sm font-semibold text-slate-700 mb-2">
                            Start Date
                        </label>
                        <input type="date" id="contractStartDate" name="contractStartDate" 
                               value="<?= $currentContract->getDateDebut() ?>"
                               class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="contractEndDate" class="block text-sm font-semibold text-slate-700 mb-2">
                            End Date
                        </label>
                        <input type="date" id="contractEndDate" name="contractEndDate" 
                               value="<?= $currentContract->getDateEnd() ?>"
                               class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="salary" class="block text-sm font-semibold text-slate-700 mb-2">
                            Monthly Salary (€)
                        </label>
                        <input type="number" id="salary" name="salary" min="0" step="100" 
                               value="<?= $currentContract->getMontant() ?>"
                               class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-100 rounded-xl p-4">
                    <div class="flex items-start space-x-3">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <h4 class="text-sm font-bold text-amber-900 mb-1">Modifying Contract</h4>
                            <p class="text-xs text-amber-700">Changes to the contract will be saved when you submit the form. The annual cost will be automatically recalculated.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="file-text" class="w-5 h-5 text-blue-600"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Contract Information</h2>
                            <p class="text-sm text-slate-500">No contract assigned yet</p>
                        </div>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <span class="text-sm font-semibold text-slate-700">Add Contract</span>
                            <div class="relative">
                                <input type="checkbox" id="addContract" name="addContract" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:bg-indigo-600 transition-colors"></div>
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div id="newContractFields" class="hidden space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="contractStartDate" class="block text-sm font-semibold text-slate-700 mb-2">
                            Start Date
                        </label>
                        <input type="date" id="contractStartDate" name="contractStartDate" 
                               class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="contractEndDate" class="block text-sm font-semibold text-slate-700 mb-2">
                            End Date
                        </label>
                        <input type="date" id="contractEndDate" name="contractEndDate" 
                               class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="salary" class="block text-sm font-semibold text-slate-700 mb-2">
                            Monthly Salary (€)
                        </label>
                        <input type="number" id="salary" name="salary" min="0" step="100" 
                               class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
                               placeholder="e.g., 5000">
                    </div>
                </div>

                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
                    <div class="flex items-start space-x-3">
                        <i data-lucide="info" class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <h4 class="text-sm font-bold text-indigo-900 mb-1">New Contract</h4>
                            <p class="text-xs text-indigo-700">Adding a contract will establish the employment terms for this coach.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="image" class="w-5 h-5 text-rose-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Profile Image</h2>
                    <p class="text-sm text-slate-500">Manage coach avatar</p>
                </div>
            </div>

            <div class="flex items-center space-x-6">
                <div class="w-32 h-32 bg-slate-100 rounded-2xl flex items-center justify-center border-2 border-slate-200 text-3xl font-bold text-indigo-600">
                    <?php 
                        $names = explode(' ', $coach->getName());
                        echo strtoupper(substr($names[0], 0, 1) . (isset($names[1]) ? substr($names[1], 0, 1) : ''));
                    ?>
                </div>
                <div class="flex-1">
                    <label for="profilePicture" class="block cursor-pointer">
                        <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 hover:border-indigo-500 hover:bg-indigo-50 transition-all text-center">
                            <i data-lucide="upload" class="w-6 h-6 text-slate-400 mx-auto mb-2"></i>
                            <span class="text-sm font-semibold text-slate-700">Replace current photo</span>
                            <p class="text-xs text-slate-500 mt-1">JPG or PNG (max. 2MB)</p>
                        </div>
                        <input type="file" id="profilePicture" name="profilePicture" accept="image/*" class="hidden">
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-6 border-t border-slate-200">
            <a href="/admin/coaches" class="px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>
            <div class="flex items-center space-x-3">
                <button type="button" onclick="if(confirm('Are you sure you want to delete this coach? This action cannot be undone.')) { document.getElementById('deleteForm').submit(); }" class="px-6 py-3 text-sm font-semibold text-red-600 hover:bg-red-50 rounded-xl transition-all flex items-center space-x-2">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Delete Coach</span>
                </button>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-lg flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>
    </form>

    <form id="deleteForm" action="/admin/coach/delete/<?= $coach->getId() ?>" method="POST" class="hidden">
    </form>
</div>

<script>
    lucide.createIcons();
    
    // Toggle contract editing for existing contract
    document.getElementById('editContract')?.addEventListener('change', function(e) {
        const readOnly = document.getElementById('contractReadOnly');
        const editFields = document.getElementById('contractEditFields');
        
        if (e.target.checked) {
            readOnly.classList.add('hidden');
            editFields.classList.remove('hidden');
        } else {
            readOnly.classList.remove('hidden');
            editFields.classList.add('hidden');
        }
    });
    
    // Toggle contract fields for new contract
    document.getElementById('addContract')?.addEventListener('change', function(e) {
        const contractFields = document.getElementById('newContractFields');
        
        if (e.target.checked) {
            contractFields.classList.remove('hidden');
            // Set current date as default start date
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('contractStartDate').value = today;
            // Set end date to 2 years from now
            const twoYearsLater = new Date();
            twoYearsLater.setFullYear(twoYearsLater.getFullYear() + 2);
            document.getElementById('contractEndDate').value = twoYearsLater.toISOString().split('T')[0];
        } else {
            contractFields.classList.add('hidden');
            // Clear all contract inputs
            contractFields.querySelectorAll('input').forEach(input => input.value = '');
        }
    });
    
    // Image preview functionality
    document.getElementById('profilePicture')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('File size must be less than 2MB');
                this.value = '';
                return;
            }
            
            // Optional: Show preview
            const reader = new FileReader();
            reader.onload = (e) => {
                // Could add preview logic here
                console.log('Image loaded successfully');
            };
            reader.readAsDataURL(file);
        }
    });
</script>