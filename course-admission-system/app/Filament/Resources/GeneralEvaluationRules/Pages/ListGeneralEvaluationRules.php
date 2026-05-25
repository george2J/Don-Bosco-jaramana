<?php

namespace App\Filament\Resources\GeneralEvaluationRules\Pages;

use App\Filament\Resources\GeneralEvaluationRules\GeneralEvaluationRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGeneralEvaluationRules extends ListRecords
{
    protected static string $resource = GeneralEvaluationRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
