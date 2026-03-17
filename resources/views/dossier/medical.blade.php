{{--
╔══════════════════════════════════════════════════════════════════════════╗
║  VUE : dossier/medical.blade.php  (header redesigné)                   ║
╚══════════════════════════════════════════════════════════════════════════╝
--}}
@extends('layouts.app')

@section('title', 'Dossier Médical — ' . $patient->user->prenom . ' ' . $patient->user->nom)

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=Sora:wght@400;600;700;800&display=swap');

/* ─── Variables CSS ─── */
:root {
    --med-primary:    #0d9488;
    --med-primary-l:  #14b8a6;
    --med-primary-d:  #0f766e;
    --med-surface:    #ffffff;
    --med-border:     rgba(13,148,136,.18);
    --med-shadow:     0 8px 32px rgba(0,0,0,.08);
    --med-radius:     1rem;
    --med-radius-lg:  1.4rem;

    --primary-gradient: linear-gradient(135deg,#667eea 0%,#764ba2 100%);
    --success-gradient: linear-gradient(135deg,#4facfe 0%,#00f2fe 100%);
    --warning-gradient: linear-gradient(135deg,#fa709a 0%,#fee140 100%);
    --error-gradient:   linear-gradient(135deg,#ff6b6b 0%,#ffa8a8 100%);
    --glass-bg:         rgba(255,255,255,.95);
    --glass-border:     rgba(255,255,255,.2);
    --shadow-elevated:  0 25px 50px -12px rgba(0,0,0,.25);

    --btn-radius:     16px;
    --btn-padding:    1rem 2rem;
    --btn-transition: all .4s cubic-bezier(.4,0,.2,1);
    --btn-glow:       0 8px 25px;
    --ease:           cubic-bezier(.4,0,.2,1);

    /* Header redesign tokens */
    --hdr-teal-1:  #064e3b;
    --hdr-teal-2:  #065f46;
    --hdr-teal-3:  #0d9488;
    --hdr-teal-4:  #2dd4bf;
    --hdr-accent:  #34d399;
}

[x-cloak] { display: none !important; }
*, *::before, *::after { box-sizing: border-box; }

/* ── Neutraliser les resets Bootstrap/Tailwind dans le header ── */
.dm-stepper-container,
.dm-stepper-container * {
    box-sizing: border-box;
}
/* Bootstrap reset h1, p margin */
.dm-header h1,
.dm-header p { margin: 0 !important; padding: 0 !important; }
/* Bootstrap resets line-height on headings */
.dm-patient-name { line-height: 1.15 !important; }
/* Tailwind preflight removes list bullets, borders etc */
.dm-step-nav-btn,
.dm-tab-btn { appearance: none; -webkit-appearance: none; }

/* ═══════════════════════════════════════
   PAGE FOND
═══════════════════════════════════════ */
.dm-page {
    background: linear-gradient(160deg,#f0fdfa 0%,#f8fafc 45%,#eff6ff 100%);
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
}

/* ╔══════════════════════════════════════════════════════════╗
   ║  HEADER PATIENT — REDESIGN PREMIUM                      ║
   ╚══════════════════════════════════════════════════════════╝ */
.dm-header {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, var(--hdr-teal-1) 0%, var(--hdr-teal-2) 30%, var(--hdr-teal-3) 70%, #0891b2 100%);
    padding: 0;
}

/* Couches déco — grille et halos */
.dm-header-bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
}
/* Grille fine */
.dm-header-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size: 32px 32px;
}
/* Halo vert bas-droite */
.dm-header-bg::after {
    content: '';
    position: absolute;
    bottom: -60px; right: -60px;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(52,211,153,.18) 0%, transparent 70%);
}
/* Halo bleu haut-gauche */
.dm-header-halo2 {
    position: absolute;
    top: -80px; left: -40px;
    width: 260px; height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(14,165,233,.15) 0%, transparent 65%);
    pointer-events: none;
    z-index: 0;
}

/* Bande lumineuse horizontale au-dessus */
.dm-header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, #2dd4bf, #34d399, #4ade80, #2dd4bf);
    background-size: 200% 100%;
    animation: dm-hdr-shimmer 4s linear infinite;
    z-index: 10;
}

/* ── Contenu interne header ── */
.dm-header-inner {
    position: relative;
    z-index: 2;
    padding: 1.75rem 2rem 1.5rem;
}

/* ── Rangée principale : avatar + infos + actions ── */
.dm-header-row {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 1.25rem !important;
    flex-wrap: wrap !important;
}
/* Côté gauche : avatar + texte */
.dm-header-identity {
    display: flex !important;
    align-items: center !important;
    gap: 1rem !important;
    flex: 1 !important;
    min-width: 0 !important;
}
/* Anneau — visible desktop uniquement */
.dm-ring-desktop {
    display: flex !important;
}
/* Reset button inner span */
.dm-reset-inner {
    display: flex !important;
    align-items: center !important;
    gap: .5rem !important;
}

/* Avatar hexagonal */
.dm-avatar-wrap {
    position: relative;
    flex-shrink: 0;
}
.dm-avatar {
    width: 60px; height: 60px;
    border-radius: 16px;
    background: rgba(255,255,255,.15);
    border: 2px solid rgba(255,255,255,.35);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Sora', sans-serif;
    font-weight: 800; font-size: 1.3rem; color: #fff;
    letter-spacing: -.02em;
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.3),
        0 8px 24px rgba(0,0,0,.18);
    transition: transform .3s var(--ease);
}
.dm-avatar:hover { transform: scale(1.04) rotate(-2deg); }
/* Pastille statut en bas de l'avatar */
.dm-avatar-status {
    position: absolute;
    bottom: -4px; right: -4px;
    width: 16px; height: 16px;
    border-radius: 50%;
    border: 2px solid #064e3b;
    background: #34d399;
    box-shadow: 0 0 0 3px rgba(52,211,153,.3);
    animation: dm-pulse 2.5s ease-in-out infinite;
}

/* Zone texte patient */
.dm-patient-info { flex: 1; min-width: 0; }
.dm-patient-name {
    font-family: 'Sora', sans-serif;
    font-size: 1.45rem; font-weight: 800;
    color: #fff;
    letter-spacing: -.03em; line-height: 1.15;
    text-shadow: 0 2px 12px rgba(0,0,0,.2);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dm-patient-sub {
    font-size: .8rem; font-weight: 500;
    color: rgba(255,255,255,.6);
    margin-top: .15rem;
    letter-spacing: .01em;
}

/* Badges info patient */
.dm-badges-row {
    display: flex;
    flex-wrap: wrap;
    gap: .4rem;
    margin-top: .65rem;
}
.dm-badge {
    display: inline-flex; align-items: center; gap: .35rem;
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,.18);
    color: rgba(255,255,255,.88);
    padding: .28rem .7rem;
    border-radius: 8px;
    font-size: .76rem; font-weight: 500;
    transition: background .2s;
}
.dm-badge:hover { background: rgba(255,255,255,.18); }
.dm-badge i { font-size: .7rem; opacity: .75; }

/* Zone droite : anneau + statut + lien */
.dm-header-actions {
    display: flex;
    align-items: center;
    gap: .9rem;
    flex-shrink: 0;
    flex-wrap: wrap;
}

/* Anneau SVG de progression */
.dm-ring-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .15rem;
}
.dm-ring {
    width: 52px; height: 52px;
    filter: drop-shadow(0 0 6px rgba(52,211,153,.35));
}
.dm-ring circle {
    fill: none; stroke-width: 4; stroke-linecap: round;
    transform: rotate(-90deg); transform-origin: 50% 50%;
    transition: stroke-dashoffset .9s cubic-bezier(.34,1.56,.64,1);
}
.dm-ring .track { stroke: rgba(255,255,255,.15); }
.dm-ring .fill  { stroke: var(--hdr-accent); }
.dm-ring-label {
    font-family: 'Sora', sans-serif;
    font-size: .72rem; font-weight: 700;
    color: rgba(255,255,255,.85);
    letter-spacing: .03em;
}

/* Badge statut */
.dm-statut-badge {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .4rem 1rem;
    border-radius: 10px;
    font-size: .76rem; font-weight: 700;
    letter-spacing: .04em; text-transform: uppercase;
    border: 1.5px solid transparent;
}
.dm-statut-EN_COURS  { background: rgba(254,249,195,.15); color: #fde68a; border-color: rgba(253,230,138,.3); }
.dm-statut-BROUILLON { background: rgba(226,232,240,.12); color: rgba(255,255,255,.75); border-color: rgba(255,255,255,.2); }
.dm-statut-VALIDE    { background: rgba(220,252,231,.15); color: #6ee7b7; border-color: rgba(110,231,183,.3); }
.dm-statut-REFUSE    { background: rgba(254,226,226,.12); color: #fca5a5; border-color: rgba(252,165,165,.25); }

/* Lien voir */
.dm-btn-voir {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.12);
    backdrop-filter: blur(8px);
    border: 1.5px solid rgba(255,255,255,.25);
    color: #fff;
    padding: .45rem 1rem;
    border-radius: 10px;
    font-size: .82rem; font-weight: 600;
    transition: all .25s var(--ease);
    text-decoration: none;
    white-space: nowrap;
}
.dm-btn-voir:hover {
    background: rgba(255,255,255,.22);
    border-color: rgba(255,255,255,.45);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(0,0,0,.15);
}

/* ── Barre de progression linéaire ── */
.dm-header-progress {
    margin-top: 1.2rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(255,255,255,.1);
}
.dm-progress-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: .6rem;
}
.dm-progress-label {
    font-size: .78rem;
    color: rgba(255,255,255,.6);
    font-weight: 500;
    letter-spacing: .02em;
    text-transform: uppercase;
}
.dm-progress-pct-text {
    font-family: 'Sora', sans-serif;
    font-size: .78rem; font-weight: 700;
    color: var(--hdr-accent);
}
.dm-progress-track {
    height: 5px;
    background: rgba(255,255,255,.12);
    border-radius: 999px;
    overflow: hidden;
    position: relative;
}
.dm-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #2dd4bf, #34d399, #a3e635);
    border-radius: 999px;
    transition: width .8s cubic-bezier(.34,1.56,.64,1);
    position: relative;
}
/* Shimmer sur la barre */
.dm-progress-fill::after {
    content: '';
    position: absolute;
    top: 0; left: -60%; width: 60%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.45), transparent);
    animation: dm-shimmer 2.5s ease-in-out infinite;
}

/* ╔══════════════════════════════════════════════════════════╗
   ║  NAVIGATION RAPIDE — dm-step-nav REDESIGN               ║
   ╚══════════════════════════════════════════════════════════╝ */
.dm-step-nav {
    background: rgba(255,255,255,.72);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border-bottom: 1px solid rgba(102,126,234,.1);
    padding: .9rem 1.5rem;
    position: relative;
}
/* Trait coloré en bas */
.dm-step-nav::after {
    content: '';
    position: absolute;
    bottom: 0; left: 1.5rem; right: 1.5rem;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(102,126,234,.2), transparent);
}
.dm-step-nav-inner {
    display: flex;
    justify-content: space-between;
    gap: .5rem;
    flex-wrap: wrap;
}

/* Bouton nav rapide */
.dm-step-nav-btn {
    position: relative;
    flex: 1 1 0;
    min-width: 68px;
    padding: .7rem .5rem .55rem;
    border: 1.5px solid rgba(226,232,240,.8);
    border-radius: 14px;
    background: rgba(255,255,255,.8);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .3rem;
    transition: var(--btn-transition);
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    color: #94a3b8;
    box-shadow: 0 2px 6px rgba(0,0,0,.04), inset 0 1px 0 rgba(255,255,255,.9);
}
.dm-step-nav-btn:hover {
    border-color: rgba(102,126,234,.35);
    background: #fff;
    color: #667eea;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(102,126,234,.18), inset 0 1px 0 rgba(255,255,255,.9);
}
.dm-step-nav-btn.active {
    background: var(--primary-gradient);
    border-color: transparent;
    color: #fff;
    transform: translateY(-4px) scale(1.04);
    box-shadow: 0 10px 24px rgba(102,126,234,.38);
}
.dm-step-nav-btn.filled {
    background: linear-gradient(135deg, #059669, #10b981);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 6px 16px rgba(16,185,129,.28);
}
.dm-step-nav-btn .nav-icon  {
    font-size: 1.3rem;
    transition: transform .3s var(--ease);
}
.dm-step-nav-btn:hover .nav-icon { transform: scale(1.15); }
.dm-step-nav-btn.active .nav-icon { transform: scale(1.2); }

/* Numéro + label combinés */
.dm-step-nav-num {
    font-family: 'Sora', sans-serif;
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: .04em;
    line-height: 1;
    opacity: .8;
}
/* Trait de complétion en bas */
.dm-step-progress {
    position: absolute;
    bottom: 0; left: 0;
    height: 3px; width: 0%;
    background: rgba(255,255,255,.6);
    border-radius: 0 0 14px 14px;
    transition: width .5s var(--ease);
}
.dm-step-nav-btn.filled .dm-step-progress { width: 100%; }
.dm-step-nav-btn.active .dm-step-progress {
    width: 60%;
    background: rgba(255,255,255,.7);
}
/* Icône check pour filled */
.dm-step-nav-check {
    position: absolute;
    top: 5px; right: 6px;
    font-size: .6rem;
    opacity: 0;
    transition: opacity .2s;
}
.dm-step-nav-btn.filled .dm-step-nav-check { opacity: 1; }

/* ╔══════════════════════════════════════════════════════════╗
   ║  BARRE D'ONGLETS — dm-tabs-bar REDESIGN                 ║
   ╚══════════════════════════════════════════════════════════╝ */
.dm-tabs-bar {
    background: #fafafa;
    border-bottom: 2px solid rgba(102,126,234,.1);
    overflow-x: auto;
    scrollbar-width: none;
    position: relative;
}
.dm-tabs-bar::before {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent 0%, rgba(102,126,234,.08) 20%, rgba(102,126,234,.08) 80%, transparent 100%);
}
.dm-tabs-bar::-webkit-scrollbar { display: none; }
.dm-tabs-nav {
    display: flex;
    min-width: max-content;
    padding: .5rem 1rem 0;
    gap: .15rem;
    align-items: flex-end;
}

/* Onglet individuel */
.dm-tab-btn {
    position: relative;
    display: flex;
    align-items: center;
    gap: .55rem;
    padding: .65rem .95rem .75rem;
    font-size: .8rem; font-weight: 500;
    color: #94a3b8;
    border: none;
    border-bottom: 2px solid transparent;
    border-radius: .6rem .6rem 0 0;
    background: transparent;
    cursor: pointer;
    transition: all .25s var(--ease);
    white-space: nowrap;
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
    margin-bottom: -2px;
}
.dm-tab-btn:hover {
    color: #667eea;
    background: rgba(102,126,234,.06);
}
.dm-tab-btn.active {
    color: #667eea;
    background: #fff;
    border-color: #667eea;
    font-weight: 700;
    box-shadow: 0 -2px 12px rgba(102,126,234,.1), 2px 0 0 -1px #fff, -2px 0 0 -1px #fff;
}
/* Trait indigo épais sous onglet actif */
.dm-tab-btn.active::after {
    content: '';
    position: absolute;
    bottom: -2px; left: 0; right: 0; height: 2.5px;
    background: var(--primary-gradient);
    border-radius: 2px 2px 0 0;
}
.dm-tab-btn.filled {
    color: #10b981;
}
.dm-tab-btn.filled:not(.active) {
    background: rgba(16,185,129,.04);
}

/* Icône colorée par section */
.dm-tab-icon {
    width: 26px; height: 26px;
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem;
    flex-shrink: 0;
    transition: transform .25s var(--ease), box-shadow .25s var(--ease);
}
.dm-tab-btn.active .dm-tab-icon {
    transform: scale(1.12);
    box-shadow: 0 3px 10px rgba(0,0,0,.18);
}
.dm-tab-btn:hover:not(.active) .dm-tab-icon { transform: scale(1.08); }

.dm-tab-icon-infos           { background: linear-gradient(135deg,#667eea,#764ba2); color:#fff; }
.dm-tab-icon-antecedents     { background: linear-gradient(135deg,#10b981,#34d399); color:#fff; }
.dm-tab-icon-examen          { background: linear-gradient(135deg,#f59e0b,#fbbf24); color:#fff; }
.dm-tab-icon-examens-compl   { background: linear-gradient(135deg,#8b5cf6,#a78bfa); color:#fff; }
.dm-tab-icon-traitements     { background: linear-gradient(135deg,#ec4899,#f472b6); color:#fff; }
.dm-tab-icon-diagnostic      { background: linear-gradient(135deg,#06b6d4,#22d3ee); color:#fff; }
.dm-tab-icon-evolution       { background: linear-gradient(135deg,#84cc16,#a3e635); color:#fff; }
.dm-tab-icon-correspondances { background: linear-gradient(135deg,#f97316,#fb923c); color:#fff; }

/* Pastille statut */
.dm-status-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #e2e8f0;
    transition: all .3s var(--ease);
    flex-shrink: 0;
    margin-left: .15rem;
}
.dm-tab-btn.filled .dm-status-dot {
    background: #10b981;
    box-shadow: 0 0 0 2px rgba(16,185,129,.2);
    animation: dm-pulse 2.2s infinite;
}
.dm-tab-btn.active:not(.filled) .dm-status-dot {
    background: #667eea;
    animation: dm-pulse 2.2s infinite;
}

/* Barre fill en bas */
.dm-tab-completion {
    position: absolute;
    bottom: 0; left: 0; right: 0; height: 2px;
    overflow: hidden;
    border-radius: 0;
}
.dm-tab-completion-fill {
    height: 100%;
    background: linear-gradient(90deg, #10b981, #34d399);
    border-radius: 2px;
    transition: width .6s var(--ease);
}

/* Halo hover */
.dm-tab-halo {
    position: absolute;
    inset: -50%;
    background: radial-gradient(circle at center, rgba(102,126,234,.07) 0%, transparent 65%);
    pointer-events: none;
    opacity: 0;
    transition: opacity .3s;
}
.dm-tab-btn.active .dm-tab-halo { opacity: 1; }

/* ═══════════════════════════════════════
   STEPPER CONTAINER
═══════════════════════════════════════ */
.dm-stepper-container {
    position: relative;
    display: flex;
    flex-direction: column;
    border-radius: var(--med-radius-lg);
    border: 1px solid rgba(102,126,234,.13);
    box-shadow: 0 4px 20px rgba(0,0,0,.07), 0 1px 4px rgba(102,126,234,.08);
    overflow: hidden;
    isolation: isolate;
    background: var(--glass-bg);
}
.dm-stepper-header-block {
    position: relative;
    border-bottom: 2px solid rgba(102,126,234,.1);
}
.dm-stepper-header-block .dm-header {
    border-radius: 0;
}
.dm-stepper-content {
    position: relative;
    background: #fff;
    min-height: 320px;
}

/* ═══════════════════════════════════════
   PANNEAUX ONGLETS
═══════════════════════════════════════ */
.dm-tab-content-panel { background: #fff; }
.dm-tab-pane {
    padding: 1.75rem;
    animation: dm-fade-in-x .35s var(--ease);
    border-bottom: 1px solid rgba(226,232,240,.5);
}

/* ═══════════════════════════════════════
   BARRE D'ACTIONS (identique original)
═══════════════════════════════════════ */
.dm-actions-wrapper { position: relative; }
.dm-actions-wrapper::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 2px;
    background: rgba(226,232,240,.5);
}
.dm-actions-wrapper::after {
    content: ''; position: absolute;
    top: 0; left: 0; height: 2px;
    width: var(--tab-progress, 0%);
    background: var(--primary-gradient);
    transition: width .6s var(--ease);
}
.dm-actions {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.75rem;
    background: linear-gradient(180deg,rgba(249,250,251,0) 0%,rgba(249,250,251,.9) 100%);
    border-top: 1.5px solid rgba(102,126,234,.13);
    box-shadow: inset 0 5px 16px rgba(102,126,234,.05);
}
.dm-actions.is-last {
    background: linear-gradient(180deg,rgba(79,172,254,0) 0%,rgba(79,172,254,.06) 100%);
    border-top-color: rgba(16,185,129,.2);
    box-shadow: inset 0 5px 16px rgba(16,185,129,.05);
}
.dm-actions.is-first .dm-actions-left { opacity: .45; pointer-events: none; }
.dm-actions-left, .dm-actions-right {
    display: flex; flex-direction: row; align-items: center; gap: .75rem; flex-shrink: 0;
}
.dm-actions-center { display: flex; align-items: center; justify-content: center; flex: 1; }

/* ═══════════════════════════════════════
   BOUTONS NAVIGATION
═══════════════════════════════════════ */
.dm-btn {
    position: relative;
    border-radius: var(--btn-radius);
    padding: .85rem 1.5rem;
    font-weight: 600; font-size: .9rem;
    letter-spacing: -.01em;
    transition: var(--btn-transition);
    overflow: hidden; border: none;
    min-width: 130px; height: 50px;
    display: inline-flex;
    align-items: center; justify-content: center; gap: .6rem;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer; white-space: nowrap; flex-shrink: 0;
    line-height: 1; vertical-align: middle; text-decoration: none;
}
.dm-btn::before {
    content: ''; position: absolute;
    top: 0; left: -100%; width: 100%; height: 100%;
    background: linear-gradient(90deg,transparent,rgba(255,255,255,.3),transparent);
    transition: left .5s ease; z-index: 1;
}
.dm-btn:hover::before { left: 100%; }
.dm-btn > * { position: relative; z-index: 2; }
.dm-btn:active:not(:disabled) { transform: scale(.97); transition-duration: .1s; }
.dm-btn-prev {
    background: rgba(248,250,252,.8); border: 2px solid #cbd5e1;
    color: #64748b; box-shadow: 0 2px 8px rgba(0,0,0,.05);
}
.dm-btn-prev:not(:disabled):hover {
    border-color: #667eea; color: #667eea;
    background: rgba(102,126,234,.05); transform: translateX(-4px);
    box-shadow: 0 8px 20px rgba(102,126,234,.15);
}
.dm-btn-prev:not(:disabled):hover i { transform: translateX(-3px); }
.dm-btn-prev:disabled { opacity: .45; cursor: not-allowed; }
.dm-btn-save {
    background: transparent; border: 2px solid #10b981;
    color: #10b981; box-shadow: 0 4px 12px rgba(16,185,129,.1);
}
.dm-btn-save:not(:disabled):hover {
    background: rgba(16,185,129,.06); transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16,185,129,.2);
}
.dm-btn-save:disabled { opacity: .45; cursor: not-allowed; }
.dm-btn-save.save-pulse { animation: dm-save-pulse 2s ease-in-out infinite; }
.dm-btn-next {
    background: var(--primary-gradient); color: #fff;
    min-width: 140px; box-shadow: var(--btn-glow) rgba(102,126,234,.3);
}
.dm-btn-next:not(:disabled):hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: var(--btn-glow) rgba(102,126,234,.5);
}
.dm-btn-next:not(:disabled):hover i { transform: translateX(3px); }
.dm-btn-next:disabled { background: linear-gradient(135deg,#cbd5e1,#94a3b8); cursor: not-allowed; }
.dm-btn-next.finish {
    background: var(--success-gradient);
    box-shadow: var(--btn-glow) rgba(16,185,129,.4);
}
.dm-btn-next.finish:not(:disabled):hover { box-shadow: var(--btn-glow) rgba(16,185,129,.6); }
.dm-btn-next.finish:not(:disabled):hover i { transform: scale(1.25); }
.dm-btn i { transition: transform .3s var(--ease); display: inline-flex; }
.dm-actions-step-indicator {
    display: flex; flex-direction: column; align-items: center;
    padding: .3rem .8rem;
    background: rgba(102,126,234,.07); border: 1px solid rgba(102,126,234,.15);
    border-radius: 10px; line-height: 1.1; gap: .05rem;
}
.dm-actions-step-indicator .dm-step-num  { font-size: 1rem; font-weight: 800; color: #667eea; }
.dm-actions-step-indicator .dm-step-total{ font-size: .65rem; color: #94a3b8; font-weight: 600; }

/* ═══════════════════════════════════════
   RESET + PROGRESSION GLOBALE
═══════════════════════════════════════ */
.dm-reset-section {
    display: flex; justify-content: space-between; align-items: center;
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg,rgba(248,250,252,.95) 0%,rgba(241,245,249,.9) 100%);
    border-radius: 16px; border: 1px solid rgba(226,232,240,.8);
    gap: 1.25rem; flex-wrap: wrap;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.dm-btn-reset {
    position: relative; border-radius: var(--btn-radius);
    padding: .75rem 1.25rem; border: 2px solid #ef4444;
    color: #ef4444; background: transparent;
    font-weight: 600; font-size: .85rem;
    transition: var(--btn-transition);
    overflow: hidden; min-width: 200px;
    font-family: 'DM Sans', sans-serif; cursor: pointer;
    display: flex; align-items: center; gap: .5rem;
}
.dm-btn-reset:hover {
    background: rgba(239,68,68,.05); transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(239,68,68,.15);
}
.dm-btn-reset:hover .dm-reset-icon { animation: dm-spin .6s ease; }
.dm-reset-confirm {
    position: absolute; inset: 0;
    background: var(--error-gradient);
    display: flex; align-items: center; justify-content: center;
    border-radius: var(--btn-radius);
    font-weight: 600; font-size: .85rem; color: #fff;
    animation: dm-slide-up .3s var(--ease);
}
.dm-global-progress { flex: 1; min-width: 180px; max-width: 300px; }
.dm-global-progress-info {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: .4rem;
}
.dm-global-progress-label { font-size: .8rem; color: #64748b; font-weight: 500; }
.dm-global-progress-pct   { font-size: .8rem; font-weight: 700; color: #059669; }
.dm-global-progress-bar   { height: 6px; background: rgba(226,232,240,.6); border-radius: 3px; overflow: hidden; }
.dm-global-progress-fill {
    height: 100%; background: linear-gradient(90deg,#10b981,#34d399);
    border-radius: 3px; transition: width .6s var(--ease); position: relative;
}
.dm-global-progress-fill::after {
    content: ''; position: absolute;
    top: 0; left: -100%; width: 100%; height: 100%;
    background: linear-gradient(90deg,transparent,rgba(255,255,255,.4),transparent);
    animation: dm-shimmer 2s infinite;
}

/* ═══════════════════════════════════════
   FAB + TOASTS
═══════════════════════════════════════ */
.dm-save-fab {
    position: fixed; bottom: 2rem; right: 2rem; z-index: 999;
    display: flex; align-items: center; gap: .6rem;
    padding: .85rem 1.5rem;
    background: var(--primary-gradient); color: #fff;
    border: none; border-radius: 9999px;
    font-weight: 700; font-size: .9rem;
    font-family: 'DM Sans', sans-serif; cursor: pointer;
    box-shadow: 0 8px 28px rgba(102,126,234,.5);
    transition: var(--btn-transition); letter-spacing: .01em;
}
.dm-save-fab:hover { transform: translateY(-3px); box-shadow: 0 14px 36px rgba(102,126,234,.6); }
.dm-save-fab.saving {
    background: linear-gradient(135deg,#64748b,#475569);
    cursor: not-allowed; animation: dm-pulse-glow-grey 2s ease-in-out infinite;
}
.dm-toast-container {
    position: fixed; top: 1.25rem; right: 1.25rem; z-index: 9000;
    display: flex; flex-direction: column; gap: .6rem; pointer-events: none;
}
.dm-toast {
    display: flex; align-items: center; gap: .75rem;
    padding: .85rem 1.25rem; border-radius: .85rem;
    font-weight: 600; font-size: .88rem;
    box-shadow: 0 8px 24px rgba(0,0,0,.12);
    pointer-events: all; animation: dm-toast-in .35s var(--ease);
    font-family: 'DM Sans', sans-serif; max-width: 320px; backdrop-filter: blur(10px);
}
.dm-toast-success { background: #10b981; color: #fff; }
.dm-toast-error   { background: #ef4444; color: #fff; }
.dm-toast-info    { background: #3b82f6; color: #fff; }
.dm-toast-warning { background: #f59e0b; color: #fff; }

/* ═══════════════════════════════════════
   ANIMATIONS
═══════════════════════════════════════ */
@keyframes dm-fade-in-x {
    from { opacity: 0; transform: translateX(14px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes dm-toast-in {
    from { opacity: 0; transform: translateX(18px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes dm-bounce {
    0%,20%,50%,80%,100% { transform: translateY(0); }
    40% { transform: translateY(-4px); }
    60% { transform: translateY(-2px); }
}
@keyframes dm-pulse {
    0%,100% { opacity:1; transform: scale(1); }
    50%      { opacity:.7; transform: scale(1.15); }
}
@keyframes dm-shimmer {
    0%   { transform: translateX(-100%); }
    100% { transform: translateX(200%); }
}
@keyframes dm-hdr-shimmer {
    0%   { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}
@keyframes dm-spin {
    0%   { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
@keyframes dm-save-pulse {
    0%,100% { box-shadow: 0 4px 12px rgba(16,185,129,.1); }
    50%      { box-shadow: 0 4px 20px rgba(16,185,129,.3); }
}
@keyframes dm-pulse-glow {
    0%,100% { box-shadow: var(--btn-glow) rgba(102,126,234,.3); }
    50%      { box-shadow: var(--btn-glow) rgba(102,126,234,.55); }
}
@keyframes dm-pulse-glow-grey {
    0%,100% { box-shadow: 0 8px 25px rgba(100,116,139,.3); }
    50%      { box-shadow: 0 8px 25px rgba(100,116,139,.5); }
}
@keyframes dm-slide-up {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
}

.dm-pulse-glow { animation: dm-pulse-glow 2s ease-in-out infinite; }
.dm-save-pulse { animation: dm-save-pulse 2s ease-in-out infinite; }
.dm-bounce     { animation: dm-bounce 2s infinite; }
.dm-shake      { animation: dm-shake .5s ease-in-out; }
.dm-spin       { animation: dm-spin 1s linear infinite; }

@keyframes dm-shake {
    0%,100% { transform: translateX(0); }
    25%      { transform: translateX(-4px); }
    75%      { transform: translateX(4px); }
}

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 1024px) {
    .dm-actions-step-indicator { display: none; }
}
@media (max-width: 768px) {
    .dm-header-inner { padding: 1.25rem 1.25rem 1rem; }
    .dm-patient-name { font-size: 1.15rem; }
    .dm-tab-pane { padding: 1.25rem; }
    .dm-save-fab { bottom: 1rem; right: 1rem; padding: .75rem 1.2rem; font-size: .85rem; }
    .dm-actions { flex-wrap: wrap; padding: 1rem 1.25rem; }
    .dm-actions-left  { order: 1; }
    .dm-actions-center{ order: 2; flex: 0 0 auto; }
    .dm-actions-right { order: 3; gap: .5rem; }
    .dm-btn { min-width: 100px; height: 44px; padding: .7rem 1rem; font-size: .85rem; }
    .dm-reset-section { flex-direction: column; }
    .dm-global-progress { max-width: 100%; width: 100%; }
    .dm-step-nav-inner { gap: .4rem; }
    .dm-step-nav-btn { min-width: 48px; padding: .6rem .35rem .5rem; }
    .dm-ring-desktop { display: none !important; }
}
@media (max-width: 480px) {
    .dm-actions { flex-direction: column; align-items: stretch; gap: .75rem; }
    .dm-actions-left, .dm-actions-center, .dm-actions-right { width: 100%; justify-content: center; }
    .dm-actions-right { flex-direction: row; justify-content: center; }
    .dm-btn { min-width: 0; flex: 1; max-width: 160px; }
    .dm-header-actions { flex-wrap: wrap; gap: .6rem; }
}
@media (prefers-reduced-motion: reduce) {
    .dm-tab-pane,.dm-toast,.dm-save-fab,
    .dm-tab-btn,.dm-btn,.dm-step-nav-btn { animation: none !important; transition: none !important; }
    .dm-progress-fill::after { display: none; }
}
@media (prefers-contrast: high) {
    .dm-btn { border-width: 3px; }
    .dm-step-nav-btn { border: 2px solid currentColor; }
    .dm-status-dot { border: 1px solid currentColor; }
}
.dm-btn:focus-visible,
.dm-step-nav-btn:focus-visible,
.dm-btn-reset:focus-visible { outline: 3px solid #3b82f6; outline-offset: 2px; }
.dm-sep { border: none; border-top: 1.5px dashed rgba(13,148,136,.15); margin: 1.5rem 0; }
</style>
@endpush

@section('content')

{{-- ── Toasts flash session Blade ── --}}
@if(session('toast') || session('success'))
<div class="dm-toast dm-toast-success" id="blade-toast"
     style="position:fixed;top:1.25rem;right:1.25rem;z-index:9000;pointer-events:all;">
    <i class="bi bi-check-circle-fill"></i>
    <span>{{ session('toast') ?? session('success') }}</span>
</div>
<script>setTimeout(() => document.getElementById('blade-toast')?.remove(), 3500);</script>
@endif
@if(session('error'))
<div class="dm-toast dm-toast-error" id="blade-toast-err"
     style="position:fixed;top:1.25rem;right:1.25rem;z-index:9000;pointer-events:all;">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span>{{ session('error') }}</span>
</div>
<script>setTimeout(() => document.getElementById('blade-toast-err')?.remove(), 4500);</script>
@endif

{{-- ══════════════════════════════════════════════════════════════════════
     COMPOSANT PRINCIPAL — Alpine dossierMedicalApp()
══════════════════════════════════════════════════════════════════════ --}}
<div class="dm-page p-4 md:p-6 lg:p-8"
     x-data="dossierMedicalApp()"
     x-init="init()">

    {{-- Toasts Alpine --}}
    <div class="dm-toast-container">
        <template x-for="(t, idx) in toasts" :key="idx">
            <div class="dm-toast"
                 :class="{
                     'dm-toast-success': t.type==='success',
                     'dm-toast-error':   t.type==='error',
                     'dm-toast-info':    t.type==='info',
                     'dm-toast-warning': t.type==='warning',
                 }">
                <i class="bi text-lg" :class="{
                    'bi-check-circle-fill':         t.type==='success',
                    'bi-x-circle-fill':             t.type==='error',
                    'bi-info-circle-fill':          t.type==='info',
                    'bi-exclamation-triangle-fill': t.type==='warning',
                }"></i>
                <span x-text="t.message" class="flex-1"></span>
                <button @click="toasts.splice(idx,1)"
                        style="background:transparent;border:none;cursor:pointer;color:inherit;opacity:.8;line-height:1;">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </template>
    </div>

    {{-- ════════════════════════════════════════════════════════════════
         STEPPER CONTAINER
    ════════════════════════════════════════════════════════════════ --}}
    <div class="dm-stepper-container mb-4">

        {{-- ─── ZONE HEADER ─── --}}
        <div class="dm-stepper-header-block">

            {{-- ══ Header patient redesigné ══ --}}
            <div class="dm-header">
                {{-- Calques décoratifs --}}
                <div class="dm-header-bg"></div>
                <div class="dm-header-halo2"></div>

                <div class="dm-header-inner">
                    {{-- Rangée principale --}}
                    <div class="dm-header-row">

                        {{-- Avatar + infos --}}
                        <div class="dm-header-identity">
                            <div class="dm-avatar-wrap">
                                <div class="dm-avatar">
                                    {{ mb_strtoupper(mb_substr($patient->user->prenom,0,1)) }}{{ mb_strtoupper(mb_substr($patient->user->nom,0,1)) }}
                                </div>
                                <span class="dm-avatar-status"></span>
                            </div>

                            <div class="dm-patient-info">
                                <h1 class="dm-patient-name">
                                    {{ $patient->user->prenom }} {{ $patient->user->nom }}
                                </h1>
                                <p class="dm-patient-sub">Dossier médical · {{ $dossier->date->format('d/m/Y') }}</p>
                                <div class="dm-badges-row">
                                    @if($patient->user->date_naissance ?? null)
                                    <span class="dm-badge">
                                        <i class="bi bi-calendar3"></i>
                                        {{ \Carbon\Carbon::parse($patient->user->date_naissance)->format('d/m/Y') }}
                                    </span>
                                    @endif
                                    @if($patient->user->sexe ?? null)
                                    <span class="dm-badge">
                                        <i class="bi bi-person"></i> {{ $patient->user->sexe }}
                                    </span>
                                    @endif
                                    <span class="dm-badge">
                                        <i class="bi bi-hospital"></i>
                                        Dr {{ $proSante->user->nom }}@if($proSante->specialite ?? null) · {{ $proSante->specialite }}@endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Actions droite --}}
                        <div class="dm-header-actions">
                            {{-- Anneau SVG --}}
                            <div class="dm-ring-wrap dm-ring-desktop">
                                <svg class="dm-ring" viewBox="0 0 52 52">
                                    <circle class="track" cx="26" cy="26" r="22"
                                            stroke-dasharray="138.2" stroke-dashoffset="0"></circle>
                                    <circle class="fill"  cx="26" cy="26" r="22"
                                            stroke-dasharray="138.2"
                                            :stroke-dashoffset="138.2 - (138.2 * completionPct / 100)"></circle>
                                </svg>
                                <span class="dm-ring-label" x-text="completionPct + '%'"></span>
                            </div>

                            {{-- Badge statut --}}
                            <span class="dm-statut-badge dm-statut-{{ $dossier->statut ?? 'BROUILLON' }}">
                                <i class="bi {{ \App\Http\Controllers\Web\DossierMedicalWebController::statutIcon($dossier->statut ?? 'BROUILLON') }}"></i>
                                {{ \App\Http\Controllers\Web\DossierMedicalWebController::statutLabel($dossier->statut ?? 'BROUILLON') }}
                            </span>

                            {{-- Lien voir --}}
                            <a href="{{ route('pro.dossier.show', $dossier->id) }}" class="dm-btn-voir">
                                <i class="bi bi-eye"></i> Voir
                            </a>
                        </div>
                    </div>

                    {{-- Barre de progression --}}
                    <div class="dm-header-progress">
                        <div class="dm-progress-meta">
                            <span class="dm-progress-label">Complétion du dossier</span>
                            <span class="dm-progress-pct-text" x-text="completionPct + '%'"></span>
                        </div>
                        <div class="dm-progress-track">
                            <div class="dm-progress-fill" :style="`width:${completionPct}%`"></div>
                        </div>
                    </div>
                </div>{{-- /.dm-header-inner --}}
            </div>{{-- /.dm-header --}}

            {{-- ══ Navigation rapide ══ --}}
            <div class="dm-step-nav">
                <div class="dm-step-nav-inner">
                    @php
                    $quickNav = [
                        ['id'=>'infos-urgence',          'icon'=>'bi-person-exclamation', 'field'=>'infosUrgence',    'num'=>1, 'title'=>'Infos urgence'],
                        ['id'=>'antecedents',             'icon'=>'bi-clipboard-heart',    'field'=>'antecedents',     'num'=>2, 'title'=>'Antécédents'],
                        ['id'=>'examen-clinique',         'icon'=>'bi-heart-pulse',        'field'=>'examenClinique',  'num'=>3, 'title'=>'Examen clinique'],
                        ['id'=>'examens-complementaires', 'icon'=>'bi-clipboard2-pulse',   'field'=>'examensCompl',    'num'=>4, 'title'=>'Examens complémentaires'],
                        ['id'=>'traitements',             'icon'=>'bi-capsule',            'field'=>'traitements',     'num'=>5, 'title'=>'Traitements'],
                        ['id'=>'diagnostic',              'icon'=>'bi-virus',              'field'=>'diagnostic',      'num'=>6, 'title'=>'Diagnostic'],
                        ['id'=>'evolution-suivi',         'icon'=>'bi-graph-up',           'field'=>'evolutionSuivi',  'num'=>7, 'title'=>'Évolution & Suivi'],
                        ['id'=>'correspondances',         'icon'=>'bi-envelope-paper',     'field'=>'correspondances', 'num'=>8, 'title'=>'Correspondances'],
                    ];
                    @endphp
                    @foreach($quickNav as $nav)
                    <button @click="goTo('{{ $nav['id'] }}')"
                            :class="{
                                'active': activeTab === '{{ $nav['id'] }}',
                                'filled': filledTabs['{{ $nav['field'] }}'],
                            }"
                            class="dm-step-nav-btn"
                            title="{{ $nav['title'] }}">
                        <i class="bi {{ $nav['icon'] }} nav-icon"></i>
                        <span class="dm-step-nav-num">{{ $nav['num'] }}</span>
                        <span class="dm-step-nav-check"><i class="bi bi-check2"></i></span>
                        <span class="dm-step-progress"></span>
                    </button>
                    @endforeach
                </div>
            </div>{{-- /.dm-step-nav --}}

            {{-- ══ Barre d'onglets ══ --}}
            <div class="dm-tabs-bar">
                <nav class="dm-tabs-nav">
                    @php
                    $tabsList = [
                        ['id'=>'infos-urgence',          'label'=>'Infos urgence',           'icon'=>'bi-person-exclamation', 'iconClass'=>'dm-tab-icon-infos',         'field'=>'infosUrgence'],
                        ['id'=>'antecedents',             'label'=>'Antécédents',             'icon'=>'bi-clipboard-heart',    'iconClass'=>'dm-tab-icon-antecedents',   'field'=>'antecedents'],
                        ['id'=>'examen-clinique',         'label'=>'Examen clinique',         'icon'=>'bi-heart-pulse',        'iconClass'=>'dm-tab-icon-examen',        'field'=>'examenClinique'],
                        ['id'=>'examens-complementaires', 'label'=>'Examens complémentaires', 'icon'=>'bi-clipboard2-pulse',   'iconClass'=>'dm-tab-icon-examens-compl', 'field'=>'examensCompl'],
                        ['id'=>'traitements',             'label'=>'Traitements',             'icon'=>'bi-capsule',            'iconClass'=>'dm-tab-icon-traitements',   'field'=>'traitements'],
                        ['id'=>'diagnostic',              'label'=>'Diagnostic',              'icon'=>'bi-virus',              'iconClass'=>'dm-tab-icon-diagnostic',    'field'=>'diagnostic'],
                        ['id'=>'evolution-suivi',         'label'=>'Évolution & Suivi',       'icon'=>'bi-graph-up',           'iconClass'=>'dm-tab-icon-evolution',     'field'=>'evolutionSuivi'],
                        ['id'=>'correspondances',         'label'=>'Correspondances',         'icon'=>'bi-envelope-paper',     'iconClass'=>'dm-tab-icon-correspondances','field'=>'correspondances'],
                    ];
                    @endphp
                    @foreach($tabsList as $tab)
                    <button @click="goTo('{{ $tab['id'] }}')"
                            :class="{
                                'active': activeTab === '{{ $tab['id'] }}',
                                'filled': filledTabs['{{ $tab['field'] }}'],
                            }"
                            class="dm-tab-btn">
                        <span class="dm-tab-halo"></span>
                        <span class="dm-tab-icon {{ $tab['iconClass'] }}"
                              :class="{ 'dm-bounce': activeTab === '{{ $tab['id'] }}' }">
                            <i class="bi {{ $tab['icon'] }}"></i>
                        </span>
                        <span>{{ $tab['label'] }}</span>
                        <span class="dm-status-dot"></span>
                        <span class="dm-tab-completion">
                            <span class="dm-tab-completion-fill"
                                  :style="filledTabs['{{ $tab['field'] }}'] ? 'width:100%' : 'width:0%'">
                            </span>
                        </span>
                    </button>
                    @endforeach
                </nav>
            </div>{{-- /.dm-tabs-bar --}}

        </div>{{-- /.dm-stepper-header-block --}}

        {{-- ─── CONTENU — 8 panneaux ─── --}}
        <div class="dm-stepper-content">

            <div x-show="activeTab === 'infos-urgence'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.infos-urgence', [
                        'countryCallingCodes' => $countryCallingCodes,
                        'dossierId'           => $dossier->id,
                        'initialData'         => [
                            'personneUrgence'    => $dossier->personne_urgence     ?? '',
                            'couvertureSociale'  => $dossier->couverture_sociale   ?? '',
                            'indicatifUrgence'   => $dossier->indicatif_urgence    ?? '+221',
                            'telPersonneUrgence' => $dossier->tel_personne_urgence ?? '',
                        ],
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'infos-urgence', 'prevTab'=>null, 'nextTab'=>'antecedents', 'field'=>'infosUrgence', 'isLast'=>false, 'stepNum'=>1])
            </div>

            <div x-show="activeTab === 'antecedents'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.antecedents', [
                        'antecedentsFields' => $antecedentsFields,
                        'antecedents'       => $antecedents,
                        'dossierId'         => $dossier->id,
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'antecedents', 'prevTab'=>'infos-urgence', 'nextTab'=>'examen-clinique', 'field'=>'antecedents', 'isLast'=>false, 'stepNum'=>2])
            </div>

            <div x-show="activeTab === 'examen-clinique'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.examen-clinique', [
                        'signesVitaux'   => $signesVitaux,
                        'examenClinique' => $examenClinique,
                        'dossierId'      => $dossier->id,
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'examen-clinique', 'prevTab'=>'antecedents', 'nextTab'=>'examens-complementaires', 'field'=>'examenClinique', 'isLast'=>false, 'stepNum'=>3])
            </div>

            <div x-show="activeTab === 'examens-complementaires'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.examens-complementaires', [
                        'examensComplementaires' => $examensComplementaires,
                        'dossierId'              => $dossier->id,
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'examens-complementaires', 'prevTab'=>'examen-clinique', 'nextTab'=>'traitements', 'field'=>'examensCompl', 'isLast'=>false, 'stepNum'=>4])
            </div>

            <div x-show="activeTab === 'traitements'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.traitements', [
                        'traitements' => $traitements,
                        'dossierId'   => $dossier->id,
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'traitements', 'prevTab'=>'examens-complementaires', 'nextTab'=>'diagnostic', 'field'=>'traitements', 'isLast'=>false, 'stepNum'=>5])
            </div>

            <div x-show="activeTab === 'diagnostic'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.diagnostic-medical', [
                        'diagnosticMedical' => $diagnosticMedical,
                        'dossierId'         => $dossier->id,
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'diagnostic', 'prevTab'=>'traitements', 'nextTab'=>'evolution-suivi', 'field'=>'diagnostic', 'isLast'=>false, 'stepNum'=>6])
            </div>

            <div x-show="activeTab === 'evolution-suivi'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.evolution-suivi', [
                        'evolutionSuivi' => $evolutionSuivi,
                        'dossierId'      => $dossier->id,
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'evolution-suivi', 'prevTab'=>'diagnostic', 'nextTab'=>'correspondances', 'field'=>'evolutionSuivi', 'isLast'=>false, 'stepNum'=>7])
            </div>

            <div x-show="activeTab === 'correspondances'" x-cloak class="dm-tab-content-panel">
                <div class="dm-tab-pane">
                    @include('components.correspondances', [
                        'correspondances' => $correspondances,
                        'dossier'         => $dossier,
                        'dossierId'       => $dossier->id,
                    ])
                </div>
                @include('dossier._actions', ['tab'=>'correspondances', 'prevTab'=>'evolution-suivi', 'nextTab'=>null, 'field'=>'correspondances', 'isLast'=>true, 'stepNum'=>8])
            </div>

        </div>{{-- /.dm-stepper-content --}}
    </div>{{-- /.dm-stepper-container --}}

    {{-- ════════════════════════════════════════════════════════════════
         RESET + PROGRESSION GLOBALE
    ════════════════════════════════════════════════════════════════ --}}
    <div class="dm-reset-section mt-4">
        <button @click="toggleReset()"
                class="dm-btn-reset"
                :class="{ 'dm-shake': resetShake }">
            <span x-show="!resetConfirm" class="dm-reset-inner">
                <i class="bi bi-arrow-clockwise dm-reset-icon"></i>
                Réinitialiser le dossier
            </span>
            <span x-show="resetConfirm" class="dm-reset-confirm" x-cloak>
                Confirmer la réinitialisation ?
            </span>
        </button>

        <div class="dm-global-progress" x-show="completionPct > 0">
            <div class="dm-global-progress-info">
                <span class="dm-global-progress-label">Progression globale</span>
                <span class="dm-global-progress-pct" x-text="completionPct + '%'"></span>
            </div>
            <div class="dm-global-progress-bar">
                <div class="dm-global-progress-fill" :style="`width:${completionPct}%`"></div>
            </div>
        </div>
    </div>

    {{-- FAB --}}
    <button @click="finaliserDossier()"
            :disabled="finalising"
            class="dm-save-fab"
            :class="{ 'saving': finalising, 'dm-pulse-glow': !finalising }"
            title="Finaliser et retourner à la tournée">
        <i class="bi text-lg"
           :class="finalising ? 'bi-arrow-repeat dm-spin' : 'bi-check2-circle'"></i>
        <span x-text="finalising ? 'Finalisation…' : 'Finaliser'"></span>
    </button>

</div>{{-- /.dm-page --}}
@endsection

@push('scripts')
<script>
function dossierMedicalApp() {
    return {
        activeTab:     'infos-urgence',
        toasts:        [],
        finalising:    false,
        completionPct: 0,
        savingTab:     null,
        resetConfirm:  false,
        resetShake:    false,

        filledTabs: {
            infosUrgence:    {{ !empty($dossier->personne_urgence)     ? 'true' : 'false' }},
            antecedents:     {{ !empty($antecedents)                   ? 'true' : 'false' }},
            examenClinique:  {{ !empty($examenClinique)                ? 'true' : 'false' }},
            examensCompl:    {{ !empty($examensComplementaires)        ? 'true' : 'false' }},
            traitements:     {{ !empty($traitements)                   ? 'true' : 'false' }},
            diagnostic:      {{ !empty($diagnosticMedical)             ? 'true' : 'false' }},
            evolutionSuivi:  {{ !empty($evolutionSuivi)                ? 'true' : 'false' }},
            correspondances: {{ !empty($correspondances)               ? 'true' : 'false' }},
        },

        tabOrder: [
            'infos-urgence', 'antecedents', 'examen-clinique',
            'examens-complementaires', 'traitements', 'diagnostic',
            'evolution-suivi', 'correspondances',
        ],

        tabFieldMap: {
            'infos-urgence':           'infosUrgence',
            'antecedents':             'antecedents',
            'examen-clinique':         'examenClinique',
            'examens-complementaires': 'examensCompl',
            'traitements':             'traitements',
            'diagnostic':              'diagnostic',
            'evolution-suivi':         'evolutionSuivi',
            'correspondances':         'correspondances',
        },

        init() {
            this.calcCompletion();
            window.addEventListener('dm:section-saved', (e) => {
                const field = e.detail?.field;
                if (field) { this.filledTabs[field] = true; this.calcCompletion(); }
            });
            window.dmToast = (message, type = 'success', duration = 4000) => {
                const t = { message, type };
                this.toasts.push(t);
                setTimeout(() => {
                    const idx = this.toasts.indexOf(t);
                    if (idx >= 0) this.toasts.splice(idx, 1);
                }, duration);
            };
        },

        calcCompletion() {
            const vals = Object.values(this.filledTabs);
            this.completionPct = Math.round(vals.filter(Boolean).length / vals.length * 100);
        },

        goTo(tabId) {
            this.activeTab = tabId;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        prevTab() {
            const idx = this.tabOrder.indexOf(this.activeTab);
            if (idx > 0) this.goTo(this.tabOrder[idx - 1]);
        },

        nextTab() {
            const idx = this.tabOrder.indexOf(this.activeTab);
            if (idx < this.tabOrder.length - 1) this.goTo(this.tabOrder[idx + 1]);
        },

        isFirst() { return this.tabOrder.indexOf(this.activeTab) === 0; },
        isLast()  { return this.tabOrder.indexOf(this.activeTab) === this.tabOrder.length - 1; },

        async saveCurrentTab() {
            const field = this.tabFieldMap[this.activeTab];
            this.savingTab = this.activeTab;
            try {
                window.dispatchEvent(new CustomEvent('dm:save-tab', {
                    detail: { tab: this.activeTab, field }
                }));
                setTimeout(() => {
                    this.filledTabs[field] = true;
                    this.calcCompletion();
                    this.savingTab = null;
                    window.dmToast('Section sauvegardée', 'success', 2500);
                }, 300);
            } catch (err) {
                this.savingTab = null;
                window.dmToast('Erreur de sauvegarde', 'error');
            }
        },

        toggleReset() {
            if (!this.resetConfirm) {
                this.resetConfirm = true;
                setTimeout(() => { this.resetConfirm = false; }, 3500);
                return;
            }
            this.activeTab    = 'infos-urgence';
            this.resetConfirm = false;
            this.resetShake   = true;
            setTimeout(() => { this.resetShake = false; }, 600);
            window.dmToast('Navigation réinitialisée', 'info');
        },

        async finaliserDossier() {
            if (this.finalising) return;
            if (!confirm(
                'Finaliser le dossier médical ?\n\n' +
                'Un résumé sera généré et vous serez redirigé vers la tournée.'
            )) return;

            this.finalising = true;
            try {
                const res = await fetch('{{ route("dossier.finaliser", $dossier->id) }}', {
                    method:  'POST',
                    headers: {
                        'Content-Type':     'application/json',
                        'Accept':           'application/json',
                        'X-CSRF-TOKEN':     document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ dossierId: {{ $dossier->id }} }),
                });
                const data = await res.json();
                if (data.success) {
                    window.dmToast('Dossier finalisé avec succès', 'success');
                    setTimeout(() => { window.location.href = data.redirect ?? '/tournee'; }, 1200);
                } else {
                    window.dmToast(data.message ?? 'Erreur lors de la finalisation', 'error');
                    this.finalising = false;
                }
            } catch (err) {
                console.error('[DossierMedical] finaliser:', err);
                window.dmToast('Erreur réseau — veuillez réessayer', 'error');
                this.finalising = false;
            }
        },
    };
}
</script>
@endpush