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
    if (request()->has('application_id')) {

        return route(
            'filament.admin.resources.course-applications.index'
        );
    }

    return static::getResource()::getUrl('index');
    }
    protected function mutateFormDataBeforeCreate(array $data): array
   {
    if (request()->has('application_id')) {

        $data['application_id'] =
            request('application_id');
    }

    return $data;
   }
}
