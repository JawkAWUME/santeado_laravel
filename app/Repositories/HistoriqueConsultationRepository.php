<?php

namespace App\Repositories;

use App\Models\HistoriqueConsultation;
use Illuminate\Support\Carbon;

class HistoriqueConsultationRepository
{
    public function findById(int $id): ?HistoriqueConsultation
    {
        return HistoriqueConsultation::find($id);
    }
    
    public function findByDossierId(int $dossierId)
    {
        return HistoriqueConsultation::where('dossier_id', $dossierId)
            ->orderBy('date', 'desc')
            ->get();
    }
    
    public function findByDateRange(Carbon $startDate, Carbon $endDate)
    {
        return HistoriqueConsultation::whereBetween('date', [$startDate, $endDate])
            ->get();
    }
    
    public function create(array $data): HistoriqueConsultation
    {
        return HistoriqueConsultation::create($data);
    }
    
    public function update(int $id, array $data): bool
    {
        return HistoriqueConsultation::where('id', $id)->update($data);
    }
}