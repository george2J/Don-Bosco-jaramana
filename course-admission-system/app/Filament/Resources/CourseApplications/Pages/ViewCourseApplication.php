<?php

namespace App\Filament\Resources\CourseApplications\Pages;

use App\Filament\Resources\CourseApplications\CourseApplicationResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCourseApplication extends ViewRecord
{
    protected static string $resource = CourseApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
