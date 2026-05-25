<?php

namespace App\Filament\Resources\GeneralEvaluationRules\Pages;

use App\Filament\Resources\GeneralEvaluationRules\GeneralEvaluationRuleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGeneralEvaluationRule extends EditRecord
{
    protected static string $resource = GeneralEvaluationRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
