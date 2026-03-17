<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\DossierMedical;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PDFGeneratorService
{
    /**
     * Générer une facture PDF
     */
    public function genererFacturePDF(Paiement $paiement, string $numeroFacture): string
    {
        $data = [
            'paiement' => $paiement,
            'numeroFacture' => $numeroFacture,
            'date' => now()->format('d/m/Y H:i'),
        ];

        $pdf = Pdf::loadView('pdf.facture', $data);
        $filename = 'facture-' . $numeroFacture . '.pdf';
        $path = 'factures/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());
        return Storage::disk('public')->url($path);
    }

    /**
     * Générer une fiche médicale PDF
     */
    public function generateFicheMedicalePDF(DossierMedical $dossier): string
    {
        $data = [
            'dossier' => $dossier,
            'date' => now()->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('pdf.fiche_medicale', $data);
        $filename = 'fiche-medicale-' . $dossier->id . '.pdf';
        $path = 'fiches-medicales/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());
        return Storage::disk('public')->url($path);
    }
}