@extends('layouts.app')

@section('title', 'Gestion des Paiements')

@section('content')

{{--
    paiement/show.blade.php
    Équivalent exact du PaiementComponent Angular
    Dépendances : Alpine.js v3, Bootstrap Icons, layouts.app (inclut sidebar)
--}}

<div x-data="paiementApp()" x-init="init()" class="pmt-page">

    {{-- ══════════════════════════════════════
         HEADER
    ══════════════════════════════════════ --}}
    <div class="pmt-header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Gestion des Paiements</h1>
                <p class="text-teal-100 mt-1">Consultez et payez vos factures en toute simplicité</p>
            </div>
            <button @click="exportFactures()"
                    class="pmt-btn-white flex items-center gap-2">
                <i class="bi bi-download text-lg"></i> Exporter
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════
         CONTENU PRINCIPAL
    ══════════════════════════════════════ --}}
    <div class="p-6 space-y-6">

        {{-- ── Barre recherche / filtre ── --}}
        <div class="glass-card p-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">

                {{-- Recherche --}}
                <div class="relative w-full md:w-1/3">
                    <div class="input-wrapper">
                        <i class="bi bi-search text-gray-500"></i>
                        <input type="text"
                               x-model="searchTerm"
                               @input="applyFilters()"
                               placeholder="Rechercher une facture…"
                               class="flex-1 border-none outline-none bg-transparent">
                    </div>
                </div>

                {{-- Filtre statut --}}
                <div class="w-full md:w-1/4">
                    <div class="input-wrapper">
                        <i class="bi bi-funnel text-gray-500"></i>
                        <select x-model="filterStatus"
                                @change="applyFilters()"
                                class="flex-1 border-none outline-none bg-transparent cursor-pointer appearance-none">
                            <option value="">Tous les statuts</option>
                            <option value="EN_ATTENTE">En attente</option>
                            <option value="SUCCES">Payé</option>
                            <option value="ECHEC">Échec</option>
                            <option value="PARTIEL">Partiel</option>
                        </select>
                        <i class="bi bi-chevron-down text-gray-400 pointer-events-none ml-auto"></i>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Statistiques ── --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

            <div class="glass-card p-6">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-100 p-3 rounded-xl">
                        <i class="bi bi-receipt text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Total facturé</p>
                        <p class="text-2xl font-bold text-gray-800">
                            <span x-text="formatAmount(totalFactures)"></span> XOF
                        </p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6">
                <div class="flex items-center gap-4">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="bi bi-check-circle text-green-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Total payé</p>
                        <p class="text-2xl font-bold text-green-600">
                            <span x-text="formatAmount(totalPaye)"></span> XOF
                        </p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6">
                <div class="flex items-center gap-4">
                    <div class="bg-amber-100 p-3 rounded-xl">
                        <i class="bi bi-clock-history text-amber-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Reste à payer</p>
                        <p class="text-2xl font-bold text-amber-600">
                            <span x-text="formatAmount(totalRestant)"></span> XOF
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── Loader ── --}}
        <div x-show="isLoading" class="glass-card p-12 text-center">
            <div class="flex flex-col items-center gap-4">
                <div class="w-12 h-12 border-4 border-teal-200 border-t-teal-600 rounded-full animate-spin"></div>
                <p class="text-gray-600 text-lg">Chargement de vos factures…</p>
            </div>
        </div>

        {{-- ── Liste des factures ── --}}
        <section x-show="!isLoading">

            {{-- Grille factures --}}
            <div x-show="filteredFactures.length > 0"
                 class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                <template x-for="facture in filteredFactures" :key="facture.id">
                    <article class="glass-card p-6 facture-card transition-all duration-300
                                    border border-gray-200 hover:border-teal-300 hover:shadow-lg"
                             :class="{ 'loading': facture.isLoading }">

                        {{-- En-tête carte --}}
                        <header class="flex justify-between items-start mb-4 pb-4 border-b border-gray-200">
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-800 mb-1" x-text="facture.numero"></h3>
                                <time class="text-sm text-gray-500"
                                      x-text="formatDate(facture.dateEmission)"></time>
                            </div>
                            <span class="status-badge px-3 py-1 rounded-full text-xs font-semibold"
                                  :class="getStatusClass(facture.etatPaiement)"
                                  x-text="getStatusLabel(facture.etatPaiement)">
                            </span>
                        </header>

                        {{-- Informations --}}
                        <div class="space-y-4 mb-4">

                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Patient :</span>
                                    <span class="text-sm font-semibold text-gray-800"
                                          x-text="facture.paiement?.patient?.nom || 'Non spécifié'"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Professionnel :</span>
                                    <span class="text-sm font-semibold text-gray-800"
                                          x-text="'Dr. ' + (facture.paiement?.professionnel?.nom || 'Non spécifié')"></span>
                                </div>
                            </div>

                            {{-- Montants --}}
                            <div class="space-y-3">
                                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-xl">
                                    <span class="text-sm font-semibold text-gray-700">Montant total :</span>
                                    <span class="text-lg font-bold text-gray-900"
                                          x-text="formatAmount(facture.montant) + ' XOF'"></span>
                                </div>

                                <div x-show="facture.montantTotal > 0"
                                     class="flex justify-between items-center bg-green-50 p-3 rounded-xl">
                                    <span class="text-sm font-semibold text-green-700">Déjà payé :</span>
                                    <span class="text-lg font-bold text-green-600"
                                          x-text="formatAmount(facture.montantTotal) + ' XOF'"></span>
                                </div>

                                <div x-show="facture.montantASolder > 0"
                                     class="flex justify-between items-center bg-amber-50 p-3 rounded-xl">
                                    <span class="text-sm font-semibold text-amber-700">Reste à payer :</span>
                                    <span class="text-lg font-bold text-amber-600"
                                          x-text="formatAmount(facture.montantASolder) + ' XOF'"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Footer / actions --}}
                        <footer class="pt-4 border-t border-gray-200">

                            {{-- Facture avec solde → formulaire paiement --}}
                            <div x-show="facture.montantASolder > 0" class="space-y-4">

                                <div class="input-group">
                                    <label class="input-label">
                                        <i class="bi bi-currency-exchange text-teal-500"></i>
                                        Montant à régler
                                    </label>
                                    <div class="input-wrapper">
                                        <i class="bi bi-cash-coin text-gray-500"></i>
                                        <input type="number"
                                               x-model.number="facture.montantASolder"
                                               @blur="validateMontant(facture)"
                                               :max="facture.montant"
                                               min="1"
                                               placeholder="Montant"
                                               class="flex-1 border-none outline-none bg-transparent">
                                    </div>
                                    <small class="text-xs text-gray-500 mt-1">
                                        Maximum : <span x-text="formatAmount(facture.montant)"></span> XOF
                                    </small>
                                </div>

                                <div class="input-group">
                                    <label class="input-label">
                                        <i class="bi bi-credit-card text-teal-500"></i>
                                        Méthode de paiement
                                    </label>
                                    <div class="input-wrapper">
                                        <i class="bi bi-wallet2 text-gray-500"></i>
                                        <select x-model="facture.methode"
                                                class="flex-1 border-none outline-none bg-transparent cursor-pointer appearance-none">
                                            <option value="Wave">Wave</option>
                                            <option value="Orange Money">Orange Money</option>
                                        </select>
                                        <i class="bi bi-chevron-down text-gray-400 pointer-events-none ml-auto"></i>
                                    </div>
                                </div>

                                <button @click="initierPaiement(facture)"
                                        :disabled="!facture.montantASolder || facture.montantASolder <= 0 || facture.isLoading"
                                        class="btn-primary w-full py-3 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <template x-if="!facture.isLoading">
                                        <span class="flex items-center justify-center gap-2">
                                            <i class="bi bi-credit-card text-lg"></i>
                                            <span x-text="'Payer ' + formatAmount(facture.montantASolder) + ' XOF'"></span>
                                        </span>
                                    </template>
                                    <template x-if="facture.isLoading">
                                        <span class="flex items-center justify-center gap-2">
                                            <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                            Traitement…
                                        </span>
                                    </template>
                                </button>

                                <div x-show="currentFactureId === facture.id && paiementStatus"
                                     class="text-center mt-2">
                                    <span class="status-badge px-3 py-1 rounded-full text-xs font-semibold"
                                          :class="getStatusClass(paiementStatus)"
                                          x-text="getStatusLabel(paiementStatus)">
                                    </span>
                                </div>
                            </div>

                            {{-- Facture payée --}}
                            <div x-show="facture.etatPaiement === 'SUCCES'"
                                 class="bg-green-50 border border-green-200 rounded-xl p-4">
                                <div class="flex items-center gap-3">
                                    <div class="bg-green-100 p-2 rounded-lg">
                                        <i class="bi bi-check-circle text-green-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-green-800">Facture payée</p>
                                        <p class="text-sm text-green-600"
                                           x-text="formatDate(facture.paiement?.datePaiement) + ' via ' + (facture.paiement?.methode ?? '')">
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- En attente sans solde --}}
                            <div x-show="!facture.paiement && facture.etatPaiement === 'EN_ATTENTE' && !facture.montantASolder"
                                 class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-center">
                                <p class="text-amber-700 font-medium">En attente de paiement</p>
                            </div>

                            {{-- Télécharger PDF --}}
                            <div x-show="facture.urlPdf" class="mt-4">
                                <button @click="downloadPdf(facture)"
                                        class="btn-secondary w-full py-3">
                                    <i class="bi bi-file-earmark-pdf text-red-500"></i>
                                    Télécharger la facture PDF
                                </button>
                            </div>

                        </footer>
                    </article>
                </template>
            </div>

            {{-- Aucune facture --}}
            <div x-show="filteredFactures.length === 0 && !isLoading"
                 class="glass-card p-12 text-center">
                <div class="flex flex-col items-center gap-4">
                    <div class="text-6xl text-gray-300">📄</div>
                    <h3 class="text-xl font-semibold text-gray-700">Aucune facture disponible</h3>
                    <p class="text-gray-500">Vos factures apparaîtront ici après vos consultations.</p>
                </div>
            </div>

        </section>
    </div>

    {{-- ══════════════════════════════════════
         MODAL QR CODE
    ══════════════════════════════════════ --}}
    <div x-show="showQrModal"
         x-cloak
         class="fixed inset-0 flex items-center justify-center z-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        {{-- Backdrop --}}
        <div @click="closeQrModal()"
             class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>

        {{-- Panneau modal --}}
        <div class="glass-card relative max-w-md w-full mx-4 p-8 rounded-2xl shadow-2xl z-10
                    border border-white/20 bg-white/95 backdrop-blur-xl animate-fadeInUp">

            {{-- Header modal --}}
            <header class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Paiement en cours</h2>
                <button @click="closeQrModal()"
                        class="text-gray-400 hover:text-gray-700 transition text-2xl leading-none"
                        aria-label="Fermer">&times;</button>
            </header>

            {{-- Statut --}}
            <div x-show="paiementStatus" class="space-y-6">

                <div class="text-center">
                    <span class="status-badge px-4 py-2 rounded-full text-sm font-semibold mb-4 inline-block"
                          :class="getStatusClass(paiementStatus)"
                          x-text="getStatusLabel(paiementStatus)">
                    </span>
                </div>

                {{-- EN_ATTENTE — spinner + QR --}}
                <div x-show="paiementStatus === 'EN_ATTENTE'" class="space-y-6">
                    <div class="flex flex-col items-center gap-4">
                        <div class="w-14 h-14 border-4 border-teal-200 border-t-teal-600 rounded-full animate-spin"></div>
                        <p class="text-gray-600">En attente de confirmation…</p>
                    </div>

                    {{-- QR Code (rendu côté serveur via img ou lib JS) --}}
                    <div x-show="qrCodeData" class="bg-white p-6 rounded-2xl shadow-inner border border-gray-200 flex justify-center">
                        <div id="qr-container" class="w-48 h-48 flex items-center justify-center">
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' + encodeURIComponent(qrCodeData ?? '')"
                                 alt="QR Code paiement"
                                 class="rounded-xl w-full h-full object-contain"
                                 x-show="qrCodeData">
                        </div>
                    </div>

                    <div class="bg-teal-50 border border-teal-200 rounded-xl p-4">
                        <h4 class="font-semibold text-teal-800 mb-3 flex items-center gap-2">
                            <i class="bi bi-info-circle text-teal-500"></i> Comment payer :
                        </h4>
                        <ol class="text-sm text-teal-700 space-y-2 list-decimal list-inside">
                            <li>Ouvrez votre application de paiement mobile</li>
                            <li>Scannez le QR code ci-dessus</li>
                            <li>Confirmez le paiement dans votre application</li>
                        </ol>
                    </div>
                </div>

                {{-- SUCCES --}}
                <div x-show="paiementStatus === 'SUCCES'" class="flex flex-col items-center gap-4">
                    <div class="w-20 h-20 bg-green-100 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="bi bi-check-circle-fill text-green-500 text-4xl"></i>
                    </div>
                    <p class="text-green-600 font-semibold text-lg">Paiement confirmé !</p>
                </div>

                {{-- ECHEC --}}
                <div x-show="paiementStatus === 'ECHEC'" class="flex flex-col items-center gap-4">
                    <div class="w-20 h-20 bg-red-100 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="bi bi-x-circle-fill text-red-500 text-4xl"></i>
                    </div>
                    <p class="text-red-600 font-semibold text-lg">Échec du paiement</p>
                </div>

            </div>

            {{-- Footer modal --}}
            <footer class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row gap-3">
                    <button @click="closeQrModal()"
                            class="btn-secondary flex-1 py-3"
                            x-text="(paiementStatus === 'SUCCES' || paiementStatus === 'ECHEC') ? 'Fermer' : 'Annuler'">
                    </button>
                    <a x-show="qrCodeData && paiementStatus === 'EN_ATTENTE'"
                       :href="qrCodeData"
                       target="_blank"
                       class="btn-primary flex-1 py-3 text-center no-underline">
                        <i class="bi bi-arrow-up-right"></i> Ouvrir dans l'application
                    </a>
                </div>
            </footer>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
function paiementApp() {
    return {
        // ── État ──
        factures:         [],
        filteredFactures: [],
        isLoading:        false,
        searchTerm:       '',
        filterStatus:     '',

        // ── Stats ──
        totalFactures: 0,
        totalPaye:     0,
        totalRestant:  0,

        // ── Paiement / modal ──
        showQrModal:      false,
        qrCodeData:       null,
        paiementStatus:   null,
        currentFactureId: null,
        pollingInterval:  null,

        // ── Init ──
        init() {
            this.loadFactures();
        },

        // ════════════════════════════════════
        // CHARGEMENT
        // ════════════════════════════════════
        loadFactures() {
            this.isLoading = true;

            // Récupère le token Sanctum depuis la meta ou la session
            const token = document.querySelector('meta[name="sanctum-token"]')?.getAttribute('content') ?? '';

            fetch('/api/paiements/factures/{{ auth()->id() }}', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(r => {
                if (!r.ok) throw new Error(`HTTP ${r.status}`);
                return r.json();
            })
            .then(data => {
                const raw = Array.isArray(data) ? data : (data.data ?? []);
                this.factures = this.processFactures(raw);
                this.applyFilters();
                this.calculateTotals();
                this.isLoading = false;
            })
            .catch(err => {
                console.error('Erreur factures:', err);
                this.factures = [];
                this.filteredFactures = [];
                this.isLoading = false;
            });
        },

        processFactures(raw) {
            return raw.map(f => {
                const montantPaye   = f.paiement?.statut === 'SUCCES' ? (f.paiement.montant || 0) : 0;
                const montantTotal  = f.montant || 0;
                const montantASolder = Math.max(montantTotal - montantPaye, 0);
                const etatPaiement  = f.etatPaiement || this.computeStatut(montantPaye, montantASolder);
                return {
                    ...f,
                    montantASolder,
                    montantTotal: montantPaye,
                    etatPaiement,
                    methode: f.paiement?.methode || 'Wave',
                    isLoading: false,
                };
            });
        },

        computeStatut(paye, aSOlder) {
            if (aSOlder === 0)       return 'SUCCES';
            if (paye > 0)            return 'PARTIEL';
            return 'EN_ATTENTE';
        },

        // ════════════════════════════════════
        // FILTRES
        // ════════════════════════════════════
        applyFilters() {
            let list = [...this.factures];

            if (this.searchTerm.trim()) {
                const t = this.searchTerm.toLowerCase();
                list = list.filter(f =>
                    (f.numero ?? '').toLowerCase().includes(t) ||
                    (f.paiement?.patient?.nom ?? '').toLowerCase().includes(t) ||
                    (f.paiement?.professionnel?.nom ?? '').toLowerCase().includes(t)
                );
            }

            if (this.filterStatus) {
                list = list.filter(f => f.etatPaiement === this.filterStatus);
            }

            this.filteredFactures = list;
        },

        // ════════════════════════════════════
        // TOTAUX
        // ════════════════════════════════════
        calculateTotals() {
            this.totalFactures = this.factures.reduce((s, f) => s + (f.montant        || 0), 0);
            this.totalPaye     = this.factures.reduce((s, f) => s + (f.montantTotal   || 0), 0);
            this.totalRestant  = this.factures.reduce((s, f) => s + (f.montantASolder || 0), 0);
        },

        // ════════════════════════════════════
        // PAIEMENT — équivalent initierPaiement()
        // ════════════════════════════════════
        initierPaiement(facture) {
            if (!facture.montantASolder || facture.montantASolder <= 0) return;
            const montantAPayer = Math.min(facture.montantASolder, facture.montant || 0);
            if (montantAPayer <= 0) return;

            facture.isLoading = true;
            const token = document.querySelector('meta[name="sanctum-token"]')?.getAttribute('content') ?? '';

            const dto = {
                montant:       montantAPayer,
                methode:       facture.methode || 'Wave',
                datePaiement:  new Date().toISOString(),
                patient:       { id: facture.paiement?.patient?.id },
                professionnel: { id: facture.paiement?.professionnel?.id },
                statut:        'EN_ATTENTE',
            };

            fetch(`/api/paiements/initier/${facture.id}`, {
                method: 'POST',
                headers: {
                    'Content-Type':     'application/json',
                    'X-CSRF-TOKEN':     document.querySelector('meta[name="csrf-token"]').content,
                    'Authorization':    `Bearer ${token}`,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(dto)
            })
            .then(r => r.json())
            .then(res => {
                this.qrCodeData       = res.paiementUrl;
                this.showQrModal      = true;
                this.currentFactureId = facture.id;
                this.paiementStatus   = 'EN_ATTENTE';
                this.startPolling(res.paiementId, facture.id);
                facture.isLoading     = false;
            })
            .catch(err => {
                console.error('Erreur initiation paiement:', err);
                facture.isLoading = false;
            });
        },

        // ════════════════════════════════════
        // POLLING — équivalent startPolling()
        // ════════════════════════════════════
        startPolling(paiementId, factureId) {
            this.stopPolling();
            const token = document.querySelector('meta[name="sanctum-token"]')?.getAttribute('content') ?? '';
            const deadline = Date.now() + 120_000; // 2 min

            this.pollingInterval = setInterval(async () => {
                if (Date.now() > deadline || !this.showQrModal) {
                    this.stopPolling();
                    return;
                }
                try {
                    const r    = await fetch(`/api/paiements/details/${paiementId}`, {
                        headers: { 'Authorization': `Bearer ${token}`, 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await r.json();
                    const paiement = data.data ?? data;

                    this.paiementStatus = paiement.statut;
                    this.updateFactureAfterPayment(factureId, paiement);

                    if (['SUCCES', 'ECHEC'].includes(paiement.statut)) {
                        this.stopPolling();
                    }
                } catch (e) {
                    console.error('Erreur polling:', e);
                    this.stopPolling();
                }
            }, 3000);
        },

        stopPolling() {
            if (this.pollingInterval) {
                clearInterval(this.pollingInterval);
                this.pollingInterval = null;
            }
        },

        updateFactureAfterPayment(factureId, paiement) {
            const idx = this.factures.findIndex(f => f.id === factureId);
            if (idx === -1) return;
            const f           = this.factures[idx];
            const montantPaye = paiement.statut === 'SUCCES' ? paiement.montant : (f.montantTotal || 0);
            const aSolder     = Math.max((f.montant || 0) - montantPaye, 0);
            const statut      = paiement.statut === 'SUCCES' ? 'SUCCES'
                              : montantPaye > 0             ? 'PARTIEL'
                              :                               'EN_ATTENTE';

            // Mise à jour réactive Alpine
            this.factures[idx] = { ...f, paiement, montantTotal: montantPaye, montantASolder: aSolder, etatPaiement: statut };
            this.factures = [...this.factures]; // force reactivity
            this.applyFilters();
            this.calculateTotals();
        },

        closeQrModal() {
            this.showQrModal      = false;
            this.qrCodeData       = null;
            this.currentFactureId = null;
            this.paiementStatus   = null;
            this.stopPolling();
        },

        // ════════════════════════════════════
        // UTILITAIRES
        // ════════════════════════════════════
        validateMontant(facture) {
            if (!facture.montantASolder || facture.montantASolder <= 0) {
                facture.montantASolder = 1;
            }
            if (facture.montantASolder > (facture.montant || 0)) {
                facture.montantASolder = facture.montant;
            }
        },

        downloadPdf(facture) {
            if (facture.urlPdf) window.open(facture.urlPdf, '_blank');
        },

        exportFactures() {
            // Simple export CSV côté client
            const rows = [['Numéro', 'Date', 'Statut', 'Montant', 'Payé', 'Reste']];
            this.filteredFactures.forEach(f => {
                rows.push([
                    f.numero,
                    this.formatDate(f.dateEmission),
                    this.getStatusLabel(f.etatPaiement),
                    f.montant,
                    f.montantTotal,
                    f.montantASolder,
                ]);
            });
            const csv  = rows.map(r => r.join(';')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url  = URL.createObjectURL(blob);
            const a    = Object.assign(document.createElement('a'), { href: url, download: 'factures.csv' });
            a.click();
            URL.revokeObjectURL(url);
        },

        getStatusClass(statut) {
            return {
                SUCCES:     'status-success',
                ECHEC:      'status-error',
                EN_ATTENTE: 'status-pending',
                PARTIEL:    'status-partial',
            }[statut] ?? '';
        },

        getStatusLabel(statut) {
            return {
                SUCCES:     'Payé',
                ECHEC:      'Échec',
                EN_ATTENTE: 'En attente',
                PARTIEL:    'Partiel',
            }[statut] ?? statut;
        },

        formatAmount(n) {
            return new Intl.NumberFormat('fr-FR').format(n ?? 0);
        },

        formatDate(d) {
            if (!d) return '—';
            return new Date(d).toLocaleDateString('fr-FR', {
                day: '2-digit', month: '2-digit', year: 'numeric',
                hour: '2-digit', minute: '2-digit'
            });
        },
    };
}
</script>
@endpush

@section('styles')
<style>
/* ══════════════════════════════════════════
   Variables
══════════════════════════════════════════ */
:root {
    --primary-color:  #0d9488;
    --primary-dark:   #059669;
    --primary-light:  #99f6e4;
    --success-color:  #166534;
    --success-bg:     #dcfce7;
    --error-color:    #991b1b;
    --error-bg:       #fee2e2;
    --warning-color:  #92400e;
    --warning-bg:     #fef9c3;
    --info-color:     #1e40af;
    --info-bg:        #dbeafe;
}

[x-cloak] { display: none !important; }

/* ── Page background ── */
.pmt-page {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: 100vh;
}

/* ── Header ── */
.pmt-header {
    background: linear-gradient(90deg, #0d9488, #14b8a6);
    padding: 1.5rem;
    box-shadow: 0 4px 18px rgba(13,148,136,.35);
}
.pmt-btn-white {
    background: #fff;
    color: #0d9488;
    padding: .75rem 1.5rem;
    border-radius: .75rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    transition: all .25s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,.1);
}
.pmt-btn-white:hover {
    background: #f0fdfa;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(0,0,0,.12);
}

/* ── Glass cards ── */
.glass-card {
    background: rgba(255, 255, 255, 0.78);
    backdrop-filter: blur(18px);
    border-radius: 1.2rem;
    box-shadow: 0 8px 28px rgba(0,0,0,.08);
    border: 1px solid rgba(255,255,255,.25);
}

/* ── Input groups ── */
.input-group { display: flex; flex-direction: column; gap: .5rem; }
.input-label {
    font-weight: 600;
    color: #374151;
    font-size: .9rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}
.input-wrapper {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: .75rem;
    background: #fff;
    transition: all .3s ease;
}
.input-wrapper:focus-within {
    border-color: rgba(20,184,166,.4);
    box-shadow: 0 0 0 3px rgba(20,184,166,.12);
    transform: translateY(-1px);
}
.input-wrapper input,
.input-wrapper select {
    flex: 1;
    border: none;
    outline: none;
    font-size: .95rem;
    background: transparent;
    color: #1f2937;
}
.input-wrapper input::placeholder { color: #9ca3af; }

/* ── Buttons ── */
.btn-primary {
    background: linear-gradient(90deg, #14b8a6, #0d9488);
    color: #fff;
    padding: .75rem 1.5rem;
    font-weight: 600;
    border-radius: .75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    transition: all .3s ease;
    border: none;
    cursor: pointer;
    text-decoration: none;
}
.btn-primary:hover:not(:disabled) {
    background: linear-gradient(90deg, #0d9488, #0f766e);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(20,184,166,.4);
}
.btn-secondary {
    background: #f8fafc;
    color: #374151;
    padding: .75rem 1.5rem;
    font-weight: 600;
    border-radius: .75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    transition: all .3s ease;
    border: 2px solid #e2e8f0;
    cursor: pointer;
}
.btn-secondary:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
}

/* ── Status badges ── */
.status-badge { display: inline-block; }
.status-success { background: var(--success-bg); color: var(--success-color); border: 1px solid #86efac; }
.status-error   { background: var(--error-bg);   color: var(--error-color);   border: 1px solid #fca5a5; }
.status-pending { background: var(--warning-bg);  color: var(--warning-color); border: 1px solid #fde68a; }
.status-partial { background: var(--info-bg);     color: var(--info-color);    border: 1px solid #93c5fd; }

/* ── Facture card loading ── */
.facture-card { position: relative; overflow: hidden; }
.facture-card.loading { opacity: .7; pointer-events: none; }
.facture-card.loading::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.6), transparent);
    animation: shimmer 1.5s infinite;
}
@keyframes shimmer {
    0%   { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* ── Modal animation ── */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
.animate-fadeInUp { animation: fadeInUp .4s cubic-bezier(.4,0,.2,1); }

/* ── Focus accessibility ── */
input:focus, select:focus, button:focus {
    outline: 2px solid #14b8a6;
    outline-offset: 2px;
}

/* ── Responsive ── */
@media (max-width: 768px) {
    .glass-card   { padding: 1rem; }
    .input-wrapper { padding: .65rem .75rem; }
    .btn-primary, .btn-secondary { padding: .65rem 1rem; font-size: .9rem; }
}
</style>
@endsection