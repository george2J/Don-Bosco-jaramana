<?php

namespace App\Filament\Resources\AdmissionDecisions\Pages;

use App\Filament\Resources\AdmissionDecisions\AdmissionDecisionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAdmissionDecision extends ViewRecord
{
    protected static string $resource = AdmissionDecisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
