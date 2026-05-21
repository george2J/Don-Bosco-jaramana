<?php
namespace App\Filament\Resources\Interviews\Pages;

use App\Filament\Resources\Interviews\InterviewResource;
use Filament\Resources\Pages\CreateRecord;
use App\Services\InterviewResultService;

class CreateInterview extends CreateRecord
{
    protected static string $resource = InterviewResource::class;

    protected function afterCreate(): void
    {
        app(\App\Services\InterviewResultService::class)
            ->onInterviewCreated($this->record);
    }
}
?>
