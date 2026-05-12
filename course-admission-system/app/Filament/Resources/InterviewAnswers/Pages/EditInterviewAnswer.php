<?php

namespace App\Filament\Resources\InterviewAnswers\Pages;

use App\Filament\Resources\InterviewAnswers\InterviewAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditInterviewAnswer extends EditRecord
{
    protected static string $resource = InterviewAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
