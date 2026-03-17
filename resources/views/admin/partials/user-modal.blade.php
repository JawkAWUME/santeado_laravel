<div x-show="showModal" x-cloak class="fixed inset-0 flex items-center justify-center z-50">
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm" @click="showModal = false"></div>
    <div class="glass-card relative max-w-md w-full mx-4 p-8 rounded-2xl shadow-2xl animate-fadeInUp z-10 bg-white/95">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i class="bi bi-person-plus text-teal-600 text-3xl"></i> <span x-text="modalTitle"></span>
        </h2>

        <form @submit.prevent="saveUser" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div class="input-group">
                    <label class="input-label">Prénom</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" x-model="modalData.prenom" required>
                    </div>
                </div>
                <div class="input-group">
                    <label class="input-label">Nom</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" x-model="modalData.nom" required>
                    </div>
                </div>
            </div>

            <div class="input-group">
                <label class="input-label">Email</label>
                <div class="input-wrapper">
                    <i class="bi bi-envelope"></i>
                    <input type="email" x-model="modalData.email" required>
                </div>
            </div>

            <div class="input-group">
                <label class="input-label">Rôle</label>
                <div class="input-wrapper">
                    <i class="bi bi-person-badge"></i>
                    <select x-model="modalData.role" class="w-full bg-transparent outline-none">
                        <option value="PATIENT">Patient</option>
                        <option value="PRO_SANTE">Professionnel de santé</option>
                        <option value="ADMIN">Administrateur</option>
                    </select>
                </div>
            </div>

            <div class="input-group">
                <label class="input-label">Mot de passe <span x-text="modalData.id ? '(laisser vide pour conserver)' : ''"></span></label>
                <div class="input-wrapper">
                    <i class="bi bi-lock"></i>
                    <input type="password" x-model="modalData.password" :required="!modalData.id">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="enabled" x-model="modalData.enabled" class="w-4 h-4 text-teal-600 rounded">
                <label for="enabled" class="text-gray-700">Compte actif</label>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button" @click="showModal = false" class="btn-secondary px-6 py-3">Annuler</button>
                <button type="submit" class="btn-primary px-6 py-3">Enregistrer</button>
            </div>
        </form>
    </div>
</div>