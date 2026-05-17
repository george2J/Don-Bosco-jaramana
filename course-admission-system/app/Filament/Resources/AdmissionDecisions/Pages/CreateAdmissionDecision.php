<?php

namespace App\Filament\Resources\AdmissionDecisions\Pages;

use App\Filament\Resources\AdmissionDecisions\AdmissionDecisionResource;
use App\Models\AdmissionDecision;
use Filament\Resources\Pages\CreateRecord;

class CreateAdmissionDecision extends CreateRecord
{
    protected static string $resource = AdmissionDecisionResource::class;

    protected function handleRecordCreation(array $data): AdmissionDecision
    {
        $data['decided_at'] = now();

        return AdmissionDecision::updateOrCreate(
            [
                'application_id' => $data['application_id'],
            ],
            $data
        );
    }
}
