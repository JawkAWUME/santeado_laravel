<?php

namespace App\Repositories;

use App\Models\RendezVous;
use App\Models\ProSante;
use Illuminate\Support\Carbon;

class RendezVousRepository
{
    public function findByPatientId(int $patientId)
    {
        return RendezVous::where('patient_id', $patientId)->get();
    }

    public function findByProSanteId(int $proSanteId)
    {
        return RendezVous::where('pro_sante_id', $proSanteId)->get();
    }

    public function findByProSanteIdAndDateHeureAfterOrderByDateHeureAsc(int $professionnelId, Carbon $dateHeure)
    {
        return RendezVous::where('pro_sante_id', $professionnelId)
            ->where('date_heure', '>', $dateHeure)
            ->orderBy('date_heure', 'asc')
            ->get();
    }

    public function findByDateHeureBetween(Carbon $start, Carbon $end)
    {
        return RendezVous::whereBetween('date_heure', [$start, $end])->get();
    }

    public function findByDateHeureBefore(Carbon $dateTime)
    {
        return RendezVous::where('date_heure', '<', $dateTime)->get();
    }

    public function findByProsanteAndDateHeure(ProSante $prosante, Carbon $dateHeure)
    {
        return RendezVous::where('pro_sante_id', $prosante->id)
            ->where('date_heure', $dateHeure)
            ->get();
    }

    public function findByProsanteAndDate(ProSante $prosante, Carbon $dateHeure)
    {
        return RendezVous::where('pro_sante_id', $prosante->id)
            ->whereDate('date_heure', $dateHeure->toDateString())
            ->get();
    }
    
    public function findById(int $id): ?RendezVous
    {
        return RendezVous::find($id);
    }
    
    public function create(array $data): RendezVous
    {
        return RendezVous::create($data);
    }
    
    public function update(int $id, array $data): bool
    {
        return RendezVous::where('id', $id)->update($data);
    }
    
    public function delete(int $id): bool
    {
        return RendezVous::destroy($id);
    }
}