@extends('layouts.app')

@section('title', 'Tableau de bord Administrateur')

@section('content')
<div x-data="adminDashboard()" x-init="init()" class="space-y-6">

    {{-- ── En-tête ── --}}
    <div class="bg-gradient-to-r from-teal-600 to-teal-700 p-6 rounded-xl shadow-lg">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Tableau de bord Administrateur</h1>
                <p class="text-teal-100 mt-1">Gérez les utilisateurs et les statistiques</p>
            </div>
            <button @click="openCreateModal()"
                    class="bg-white text-teal-600 px-6 py-3 rounded-xl shadow hover:bg-teal-50 transition font-semibold flex items-center gap-2">
                <i class="bi bi-person-plus"></i> Nouvel Utilisateur
            </button>
        </div>
    </div>

    {{-- ── Statistiques ── --}}
    <template x-if="stats">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

            <div class="glass-card p-4">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-100 p-3 rounded-xl">
                        <i class="bi bi-people text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total Utilisateurs</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="stats.totalUsers"></p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-4">
                <div class="flex items-center gap-4">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="bi bi-person-heart text-green-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Patients</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="stats.patients"></p>
                        <p class="text-xs text-gray-500" x-text="`${getPercentage(stats.patients, stats.totalUsers)}%`"></p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-4">
                <div class="flex items-center gap-4">
                    <div class="bg-cyan-100 p-3 rounded-xl">
                        <i class="bi bi-person-badge text-cyan-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Professionnels</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="stats.pros"></p>
                        <p class="text-xs text-gray-500" x-text="`${getPercentage(stats.pros, stats.totalUsers)}%`"></p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-4">
                <div class="flex items-center gap-4">
                    <div class="bg-amber-100 p-3 rounded-xl">
                        <i class="bi bi-person-gear text-amber-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Administrateurs</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="stats.admins"></p>
                        <p class="text-xs text-gray-500" x-text="`${getPercentage(stats.admins, stats.totalUsers)}%`"></p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-4">
                <div class="flex items-center gap-4">
                    <div class="bg-emerald-100 p-3 rounded-xl">
                        <i class="bi bi-person-check text-emerald-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Comptes Actifs</p>
                        <p class="text-2xl font-bold text-gray-800" x-text="stats.activeUsers"></p>
                        <p class="text-xs text-gray-500" x-text="`${getPercentage(stats.activeUsers, stats.totalUsers)}%`"></p>
                    </div>
                </div>
            </div>

        </div>
    </template>

    {{-- ── Gestion des utilisateurs ── --}}
    <div class="glass-card p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
            <i class="bi bi-people-fill text-teal-600"></i> Gestion des Utilisateurs
        </h2>

        {{-- Filtres --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="input-group">
                <label class="input-label">
                    <i class="bi bi-search text-teal-500"></i> Recherche
                </label>
                <div class="input-wrapper">
                    <i class="bi bi-search text-gray-500"></i>
                    <input type="text"
                           x-model="searchTerm"
                           @keyup.enter="loadUsers(0)"
                           placeholder="Nom, prénom, email...">
                </div>
            </div>
            <div class="flex items-end gap-4 pb-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox"
                           x-model="showInactive"
                           @change="loadUsers(0)"
                           class="w-4 h-4 text-teal-600 rounded">
                    <span class="text-gray-700 font-medium">Afficher inactifs</span>
                </label>
                <button @click="loadUsers(0)"
                        class="btn-primary px-4 py-2 text-sm">
                    <i class="bi bi-search"></i> Rechercher
                </button>
            </div>
        </div>

        {{-- Tableau --}}
        <div class="overflow-x-auto rounded-xl border border-gray-200">
            <table class="w-full min-w-[800px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Utilisateur</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider hidden md:table-cell">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Rôle</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider hidden md:table-cell">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">

                    <template x-for="user in users" :key="user.id">
                        <tr :class="{'bg-amber-50': !user.enabled}" class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-gray-500" x-text="user.id"></td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="bi bi-person text-teal-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900 text-sm" x-text="`${user.prenom} ${user.nom}`"></div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-600 hidden md:table-cell" x-text="user.email"></td>

                            <td class="px-4 py-3">
                                <span :class="getRoleBadge(user.role)"
                                      class="px-2 py-1 rounded-full text-xs font-semibold"
                                      x-text="getRoleLabel(user.role)">
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                <span :class="user.enabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                      class="px-2 py-1 rounded-full text-xs font-semibold"
                                      x-text="user.enabled ? 'Actif' : 'Inactif'">
                                </span>
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-600 hidden md:table-cell"
                                x-text="formatDate(user.dateCreation)">
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">

                                    {{-- Toggle statut --}}
                                    <button @click="toggleStatus(user)"
                                            :class="user.enabled ? 'btn-secondary' : 'btn-primary'"
                                            class="p-2 rounded-lg"
                                            :title="user.enabled ? 'Désactiver' : 'Activer'">
                                        <i :class="user.enabled ? 'bi bi-person-x' : 'bi bi-person-check'"></i>
                                    </button>

                                    {{-- Dropdown rôle --}}
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open"
                                                class="btn-secondary p-2 rounded-lg"
                                                title="Changer rôle">
                                            <i class="bi bi-person-gear"></i>
                                        </button>
                                        <div x-show="open"
                                             x-cloak
                                             @click.away="open = false"
                                             class="absolute right-0 mt-1 w-44 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                                            <button @click="updateRole(user, 'PATIENT'); open=false"
                                                    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 flex items-center gap-2">
                                                <i class="bi bi-person-heart text-green-500"></i> Patient
                                            </button>
                                            <button @click="updateRole(user, 'PRO_SANTE'); open=false"
                                                    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 flex items-center gap-2">
                                                <i class="bi bi-person-badge text-cyan-500"></i> Professionnel
                                            </button>
                                            <button @click="updateRole(user, 'ADMIN'); open=false"
                                                    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 flex items-center gap-2">
                                                <i class="bi bi-person-gear text-amber-500"></i> Administrateur
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Édition --}}
                                    <button @click="editUser(user)"
                                            class="btn-secondary p-2 rounded-lg"
                                            title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    {{-- Suppression --}}
                                    <button @click="deleteUser(user)"
                                            class="btn-secondary p-2 rounded-lg hover:bg-red-50 hover:text-red-600 hover:border-red-200"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>
                    </template>

                    {{-- Ligne vide --}}
                    <tr x-show="users.length === 0 && !loading">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <i class="bi bi-people text-5xl text-gray-200 block mb-3"></i>
                            <p class="text-gray-400 font-medium">Aucun utilisateur trouvé</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Loader --}}
        <div x-show="loading" class="flex justify-center py-8">
            <div class="w-8 h-8 border-4 border-teal-200 border-t-teal-600 rounded-full animate-spin"></div>
        </div>

        {{-- Pagination --}}
        <div x-show="!loading"
             class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-6 pt-6 border-t border-gray-200">
            <div class="text-sm text-gray-500"
                 x-text="`Affichage de ${users.length} utilisateur(s) sur ${totalElements}`">
            </div>
            <nav x-show="totalPages > 1" class="flex items-center gap-1">
                <button @click="loadUsers(currentPage - 1)"
                        :disabled="currentPage === 0"
                        class="btn-secondary p-2 rounded-lg disabled:opacity-40 disabled:cursor-not-allowed">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <template x-for="page in getPages()" :key="page">
                    <button @click="loadUsers(page)"
                            :class="currentPage === page ? 'btn-primary' : 'btn-secondary'"
                            class="px-3 py-2 rounded-lg text-sm font-medium"
                            x-text="page + 1">
                    </button>
                </template>
                <button @click="loadUsers(currentPage + 1)"
                        :disabled="currentPage >= totalPages - 1"
                        class="btn-secondary p-2 rounded-lg disabled:opacity-40 disabled:cursor-not-allowed">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </nav>
        </div>
    </div>

    {{-- ── Toast notification ── --}}
    <div x-show="toast.show"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         :class="toast.type === 'success' ? 'bg-green-600' : 'bg-red-600'"
         class="fixed bottom-6 right-6 z-50 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 font-medium">
        <i :class="toast.type === 'success' ? 'bi bi-check-circle' : 'bi bi-exclamation-circle'"></i>
        <span x-text="toast.message"></span>
    </div>

    {{-- ── Modal création/édition ── --}}
    @include('admin.partials.user-modal')

</div>

@push('scripts')
<script>
function adminDashboard() {
    return {
        // ── État ──
        users: [],
        stats: null,
        loading: false,
        searchTerm: '',
        showInactive: false,
        currentPage: 0,
        pageSize: 10,
        totalElements: 0,
        totalPages: 0,

        // ── Modal ──
        showModal: false,
        modalTitle: '',
        modalMode: 'create', // 'create' | 'edit'
        modalData: {
            id: null, nom: '', prenom: '', email: '',
            role: 'PATIENT', sexe: 'M', enabled: true, password: ''
        },

        // ── Toast ──
        toast: { show: false, message: '', type: 'success' },

        // ── Headers communs (session web, pas de Bearer token) ──
        // FIX FINAL : on utilise les routes /admin/api/* dans web.php
        // protégées par auth session → plus besoin de Bearer token
        get apiHeaders() {
            return {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            };
        },

        // ════════════════════════════════════════
        // INIT
        // ════════════════════════════════════════
        init() {
            this.loadStats();
            this.loadUsers(0);
        },

        // ════════════════════════════════════════
        // STATS
        // FIX : getUserStats() retourne les stats directement (pas de wrapper success/data)
        // ════════════════════════════════════════
        loadStats() {
            fetch('/admin/api/stats', {
                headers: this.apiHeaders
            })
            .then(res => {
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return res.json();
            })
            .then(data => {
                this.stats = data; // FIX : pas de data.data, les stats sont à la racine
            })
            .catch(err => console.error('Erreur stats:', err));
        },

        // ════════════════════════════════════════
        // UTILISATEURS
        // FIX : structure de réponse getAllUsers() = { content, totalItems, totalPages, currentPage }
        // ════════════════════════════════════════
        loadUsers(page = 0) {
            if (page < 0 || (this.totalPages > 0 && page >= this.totalPages)) return;
            this.loading = true;

            const params = new URLSearchParams({
                page:         page,
                size:         this.pageSize,
                search:       this.searchTerm,
                showInactive: this.showInactive
            });

            fetch(`/admin/api/users?${params}`, {
                headers: this.apiHeaders
            })
            .then(res => {
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return res.json();
            })
            .then(data => {
                // FIX : getAllUsers() retourne { content, totalItems, totalPages, currentPage }
                // PAS de wrapper { success, data: { content... } }
                this.users        = data.content       ?? [];
                this.totalElements = data.totalItems   ?? 0;
                this.totalPages   = data.totalPages    ?? 0;
                this.currentPage  = data.currentPage   ?? 0;
                this.loading      = false;
            })
            .catch(err => {
                console.error('Erreur users:', err);
                this.loading = false;
            });
        },

        // ════════════════════════════════════════
        // ACTIONS
        // ════════════════════════════════════════
        toggleStatus(user) {
            if (!confirm(`${user.enabled ? 'Désactiver' : 'Activer'} le compte de ${user.prenom} ${user.nom} ?`)) return;

            // FIX : la route API est PUT /users/{id}/status (pas PATCH /toggle-status)
            fetch(`/admin/api/users/${user.id}/status`, {
                method: 'PUT',
                headers: this.apiHeaders,
                body: JSON.stringify({ enabled: !user.enabled })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    user.enabled = !user.enabled;
                    this.showToast('Statut modifié avec succès', 'success');
                    this.loadStats();
                } else {
                    this.showToast(data.message || 'Erreur', 'error');
                }
            })
            .catch(() => this.showToast('Erreur réseau', 'error'));
        },

        updateRole(user, newRole) {
            if (!confirm(`Changer le rôle de ${user.prenom} ${user.nom} vers ${this.getRoleLabel(newRole)} ?`)) return;

            fetch(`/admin/api/users/${user.id}/role`, {
                method: 'PUT',
                headers: this.apiHeaders,
                body: JSON.stringify({ role: newRole })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    user.role = newRole;
                    this.showToast('Rôle modifié avec succès', 'success');
                    this.loadStats();
                } else {
                    this.showToast(data.message || 'Erreur', 'error');
                }
            })
            .catch(() => this.showToast('Erreur réseau', 'error'));
        },

        deleteUser(user) {
            if (!confirm(`Supprimer définitivement ${user.prenom} ${user.nom} ? Cette action est irréversible.`)) return;

            fetch(`/admin/api/users/${user.id}`, {
                method: 'DELETE',
                headers: this.apiHeaders
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.users = this.users.filter(u => u.id !== user.id);
                    this.totalElements--;
                    this.showToast('Utilisateur supprimé', 'success');
                    this.loadStats();
                    if (this.users.length === 0 && this.currentPage > 0) {
                        this.loadUsers(this.currentPage - 1);
                    }
                } else {
                    this.showToast(data.message || 'Erreur', 'error');
                }
            })
            .catch(() => this.showToast('Erreur réseau', 'error'));
        },

        // ════════════════════════════════════════
        // MODAL
        // ════════════════════════════════════════
        openCreateModal() {
            this.modalMode  = 'create';
            this.modalTitle = 'Créer un utilisateur';
            this.modalData  = {
                id: null, nom: '', prenom: '', email: '',
                role: 'PATIENT', sexe: 'M', enabled: true, password: ''
            };
            this.showModal = true;
        },

        editUser(user) {
            this.modalMode  = 'edit';
            this.modalTitle = `Modifier — ${user.prenom} ${user.nom}`;
            this.modalData  = { ...user, password: '' };
            this.showModal  = true;
        },

        saveUser() {
            const isEdit = !!this.modalData.id;
            const url    = isEdit ? `/admin/api/users/${this.modalData.id}` : '/admin/api/users';
            const method = isEdit ? 'PUT' : 'POST';

            fetch(url, {
                method,
                headers: this.apiHeaders,
                body: JSON.stringify(this.modalData)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.showToast(isEdit ? 'Utilisateur modifié' : 'Utilisateur créé', 'success');
                    this.showModal = false;
                    this.loadUsers(this.currentPage);
                    this.loadStats();
                } else {
                    this.showToast(data.message || 'Erreur de validation', 'error');
                }
            })
            .catch(() => this.showToast('Erreur réseau', 'error'));
        },

        // ════════════════════════════════════════
        // PAGINATION
        // ════════════════════════════════════════
        getPages() {
            const pages = [];
            const start = Math.max(0, this.currentPage - 2);
            const end   = Math.min(this.totalPages - 1, start + 4);
            for (let i = start; i <= end; i++) pages.push(i);
            return pages;
        },

        // ════════════════════════════════════════
        // HELPERS
        // ════════════════════════════════════════
        getPercentage(part, total) {
            if (!total) return '0.0';
            return ((part / total) * 100).toFixed(1);
        },

        getRoleBadge(role) {
            const map = {
                'ADMIN':     'bg-red-100 text-red-800',
                'PRO_SANTE': 'bg-cyan-100 text-cyan-800',
                'PATIENT':   'bg-green-100 text-green-800',
            };
            // FIX : le rôle peut être un objet Enum sérialisé { value: 'PATIENT' }
            const key = (typeof role === 'object' && role?.value) ? role.value : role;
            return map[key] ?? 'bg-gray-100 text-gray-800';
        },

        getRoleLabel(role) {
            const map = {
                'ADMIN':     'Administrateur',
                'PRO_SANTE': 'Professionnel',
                'PATIENT':   'Patient',
            };
            const key = (typeof role === 'object' && role?.value) ? role.value : role;
            return map[key] ?? key;
        },

        formatDate(date) {
            if (!date) return '—';
            return new Date(date).toLocaleDateString('fr-FR', {
                day: '2-digit', month: '2-digit', year: 'numeric'
            });
        },

        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3500);
        }
    };
}
</script>
@endpush

@section('styles')
<style>
    [x-cloak] { display: none !important; }

    .glass-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .input-label {
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .input-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.65rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 0.75rem;
        background: #fff;
        transition: all 0.25s ease;
    }

    .input-wrapper:focus-within {
        border-color: #14b8a6;
        box-shadow: 0 0 0 3px rgba(20,184,166,0.1);
    }

    .input-wrapper input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 0.9rem;
        color: #1e293b;
    }

    .btn-primary {
        background: linear-gradient(90deg, #14b8a6, #0d9488);
        color: #fff;
        padding: 0.5rem 1rem;
        font-weight: 600;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.25s ease;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .btn-primary:hover:not(:disabled) {
        background: linear-gradient(90deg, #0d9488, #0f766e);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(20,184,166,0.35);
    }

    .btn-primary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .btn-secondary {
        background: #f8fafc;
        color: #374151;
        padding: 0.5rem 1rem;
        font-weight: 500;
        border-radius: 0.75rem;
        border: 1.5px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-secondary:hover:not(:disabled) {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .btn-secondary:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>
@endsection
@endsection