<?php

namespace App\Filament\Resources\Interviews\Pages;

use App\Filament\Resources\Interviews\InterviewResource;
use Filament\Resources\Pages\CreateRecord;
use App\Services\InterviewResultService;

class CreateInterview extends CreateRecord
{
    protected static string $resource =
        InterviewResource::class;

    protected function afterCreate(): void
    {
        app(InterviewResultService::class)
            ->onInterviewCreated($this->record);
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
