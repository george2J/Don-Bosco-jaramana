<?php

namespace App\Filament\Resources\InterviewAnswers\Pages;

use App\Filament\Resources\InterviewAnswers\InterviewAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInterviewAnswers extends ListRecords
{
    protected static string $resource = InterviewAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
