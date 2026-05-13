<?php

namespace App\Filament\Resources\AdmissionDecisions\Pages;

use App\Filament\Resources\AdmissionDecisions\AdmissionDecisionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAdmissionDecision extends CreateRecord
{
    protected static string $resource = AdmissionDecisionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['decided_at'] = now();

        return $data;
    }
}
