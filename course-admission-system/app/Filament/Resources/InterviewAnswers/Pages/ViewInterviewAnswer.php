<?php

namespace App\Filament\Resources\InterviewAnswers\Pages;

use App\Filament\Resources\InterviewAnswers\InterviewAnswerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInterviewAnswer extends ViewRecord
{
    protected static string $resource = InterviewAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
