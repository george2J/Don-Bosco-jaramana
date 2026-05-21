<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\Interview;
use App\Models\AdmissionDecision;
use App\Models\CourseApplication;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make('Total Applications', CourseApplication::count())
                ->description('All submitted applications')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Accepted Students',
                CourseApplication::where('status', 'accepted')->count()
            )
                ->description('Final accepted applications')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Rejected Students',
                CourseApplication::where('status', 'rejected')->count()
            )
                ->description('Rejected applications')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('Today Interviews',
                Interview::whereDate('scheduled_at', today())->count()
            )
                ->description('Scheduled today')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),

            Stat::make('Active Courses', Course::count())
                ->description('Available courses')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),
            Stat::make('New Applications',
           CourseApplication::where('status', 'new')->count()
           )
              ->description('Newly submitted applications')
              ->descriptionIcon('heroicon-m-sparkles')
              ->color('secondary'),
        ];
    }
}
