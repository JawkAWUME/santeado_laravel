<?php

namespace App\Repositories;

use App\Models\DocumentMedical;

class DocumentMedicalRepository
{
    public function findByDossierId(int $dossierId)
    {
        return DocumentMedical::where('dossier_id', $dossierId)->get();
    }
    
    public function findById(int $id): ?DocumentMedical
    {
        return DocumentMedical::find($id);
    }
    
    public function create(array $data): DocumentMedical
    {
        return DocumentMedical::create($data);
    }
    
    public function delete(int $id): bool
    {
        return DocumentMedical::destroy($id);
    }
}