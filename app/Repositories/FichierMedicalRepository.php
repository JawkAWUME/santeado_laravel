<?php

namespace App\Repositories;

use App\Models\FichierMedical;
use App\Enums\TypeDocumentAnnexe;

class FichierMedicalRepository
{
    public function findById(int $id): ?FichierMedical
    {
        return FichierMedical::find($id);
    }
    
    public function findByDossierId(int $dossierId)
    {
        return FichierMedical::where('dossier_id', $dossierId)->get();
    }
    
    public function findByTypeDocument(TypeDocumentAnnexe $type)
    {
        return FichierMedical::where('type_document', $type)->get();
    }
    
    public function create(array $data): FichierMedical
    {
        return FichierMedical::create($data);
    }
    
    public function delete(int $id): bool
    {
        return FichierMedical::destroy($id);
    }
}