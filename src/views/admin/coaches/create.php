<div class="max-w-4xl mx-auto space-y-8">
    
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Register New Coach</h1>
            <p class="text-slate-500 mt-1">
                Onboard a new coach to the staff.
            </p>
        </div>
        
        <a href="/admin/coaches"
        class="px-5 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 transition-all font-semibold">
        Back to list
    </a>
</div>

<!-- FORM -->
<form action="/admin/coaches/store" method="POST" class="space-y-6" id="coachForm">

    <!-- COACH INFO -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="whistle" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Coach Information</h2>
                    <p class="text-sm text-slate-500">Professional profile details</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        First Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="firstName" required
                    value="<?= $old['firstName'] ?? '' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Last Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lastName" required
                    value="<?= $old['lastName'] ?? '' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" required
                    value="<?= $old['email'] ?? '' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Coaching Style <span class="text-red-500">*</span>
                    </label>
                    <select name="style" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                        <option value="">Select Style...</option>
                        <option value="Tactical" <?= ($old['style'] ?? '') == 'Tactical' ? 'selected' : '' ?>>Tactical</option>
                        <option value="Technical" <?= ($old['style'] ?? '') == 'Technical' ? 'selected' : '' ?>>Technical</option>
                        <option value="Mental" <?= ($old['style'] ?? '') == 'Mental' ? 'selected' : '' ?>>Mental</option>
                        <option value="Physical" <?= ($old['style'] ?? '') == 'Physical' ? 'selected' : '' ?>>Physical</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Years of Experience <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="experience" required min="0" max="50"
                    value="<?= $old['experience'] ?? '0' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nationality
                    </label>
                    <input type="text" name="nationality"
                    value="<?= $old['nationality'] ?? '' ?>"
                    placeholder="e.g., France, USA"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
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

        <!-- CONTRACT TOGGLE BUTTON -->
        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl border border-emerald-200 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="file-text" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Add Contract?</h2>
                        <p class="text-sm text-slate-600">Assign a contract to this coach immediately</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="hasContract" id="hasContractToggle" class="sr-only peer">
                        <div class="relative w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        <span class="ms-3 text-sm font-medium text-slate-700">Add Contract</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- CONTRACT SECTION (HIDDEN BY DEFAULT) -->
        <div id="contractSection" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hidden">
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="file-signature" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Contract Agreement</h2>
                        <p class="text-sm text-slate-500">Terms of employment</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Start Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="contractStartDate"
                           id="contractStartDate"
                           value="<?= $old['contractStartDate'] ?? '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        End Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="contractEndDate"
                           id="contractEndDate"
                           value="<?= $old['contractEndDate'] ?? '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Annual Salary ($) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="salary" 
                           id="salary"
                           step="0.01"
                           value="<?= $old['salary'] ?? '' ?>"
                           placeholder="Annual salary amount"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-emerald-600 font-bold">
                </div>
            </div>

            <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <div class="flex items-start space-x-2">
                    <i data-lucide="info" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
                    <p class="text-xs text-amber-800">
                        <strong>Important:</strong> Ensure all contract fields are filled correctly. The contract will be created and linked to the coach.
                    </p>
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="/admin/coaches"
               class="px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>

            <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-lg flex items-center space-x-2 transition-all">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Create Coach</span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        
        const hasContractToggle = document.getElementById('hasContractToggle');
        const contractSection = document.getElementById('contractSection');
        const contractInputs = contractSection.querySelectorAll('input');
        
        function toggleContractSection() {
            if (hasContractToggle.checked) {
                contractSection.classList.remove('hidden');
                contractInputs.forEach(input => input.required = true);
            } else {
                contractSection.classList.add('hidden');
                contractInputs.forEach(input => {
                    input.required = false;
                    input.value = '';
                });
            }
        }
        
        hasContractToggle.addEventListener('change', toggleContractSection);
        
        if (hasContractToggle.checked) {
            toggleContractSection();
        }
    });
</script>
