<?php

namespace App\Filament\Widgets;

use App\Models\Interview;
use Filament\Widgets\Widget;

class InterviewsCalendar extends Widget
{
    protected string $view = 'filament.widgets.interviews-calendar';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $interviews = Interview::query()
            ->with(['application.course', 'interviewer'])
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at') // 👈 ترتيب حسب الوقت
            ->get()
            ->map(function ($interview) {
                return [
                    'id' => $interview->id, // 🔥 مهم للـ click
                    'title' =>
                        ($interview->application?->full_name ?? 'Unknown')
                        . ' - '
                        . ($interview->application?->course?->name ?? ''),

                    'start' => $interview->scheduled_at,
                    'url' => route(
                    'filament.admin.resources.interviews.edit',
                     $interview
                   ),

                    // 👇 نخلي اللون من الـ JS (أفضل)
                    'extendedProps' => [
                        'status' => $interview->status,
                        'interviewer' => $interview->interviewer?->name,
                    ],
                ];
            });

        return [
            'events' => $interviews,
        ];
    }
}
