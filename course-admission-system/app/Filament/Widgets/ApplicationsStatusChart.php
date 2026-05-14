<?php

namespace App\Filament\Widgets;

use App\Models\CourseApplication;
use App\Enums\ApplicationStatus;
use Filament\Widgets\ChartWidget;

class ApplicationsStatusChart extends ChartWidget
{
    protected ?string $heading = 'Applications Status Overview';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Applications',
                    'data' => [
                        CourseApplication::where('status', ApplicationStatus::NEW)->count(),
                        CourseApplication::where('status', ApplicationStatus::UNDER_REVIEW)->count(),
                        CourseApplication::where('status', ApplicationStatus::ACCEPTED)->count(),
                        CourseApplication::where('status', ApplicationStatus::REJECTED)->count(),
                        CourseApplication::where('status', ApplicationStatus::WAITING_LIST)->count(),
                    ],
                ],
            ],

            'labels' => [
                'New',
                'Under Review',
                'Accepted',
                'Rejected',
                'Waiting List',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
