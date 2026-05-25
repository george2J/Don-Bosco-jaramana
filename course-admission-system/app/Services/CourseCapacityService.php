<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Course;

use Filament\Notifications\Notification;

class CourseCapacityService
{
    public function handle(Course $course): void
    {
        /*
         * COUNT ACCEPTED APPLICATIONS
         */
        $acceptedCount = $course->applications()

            ->where(
                'status',
                ApplicationStatus::ACCEPTED
            )

            ->count();

        /*
         * CLOSE REGISTRATION
         */
        if (
            $acceptedCount >= $course->capacity
            && $course->is_registration_open
        ) {

            $course->update([
                'is_registration_open' => false,
            ]);

            /*
             * NOTIFICATION
             */
            Notification::make()

                ->title('Course Capacity Reached')

                ->body(
                    "{$course->name} is now full. Registration closed automatically."
                )

                ->success()

                ->send();
        }
    }
}
