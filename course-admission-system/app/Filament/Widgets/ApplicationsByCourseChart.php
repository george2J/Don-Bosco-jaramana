<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use Filament\Widgets\ChartWidget;

class ApplicationsByCourseChart extends ChartWidget
{
    protected ?string $heading = 'Applications By Course';

    protected function getData(): array
    {
        $courses = Course::query()
            ->withCount('applications')
            ->orderByDesc('applications_count')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Applications',
                    'data' => $courses
                        ->pluck('applications_count')
                        ->toArray(),
                ],
            ],

            'labels' => $courses
                ->pluck('name')
                ->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
