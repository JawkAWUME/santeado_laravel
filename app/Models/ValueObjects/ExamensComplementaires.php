<?php

namespace App\ValueObjects;

class ExamensComplementaires
{
    public function __construct(
        public ?array $analysesSanguines = [],
        public ?array $analysesUrines = [],
        public ?array $radiographies = [],
        public ?array $echographies = [],
        public ?array $scanners = [],
        public ?array $irm = [],
        public ?array $testsSpeciaux = [],
    ) {}
}