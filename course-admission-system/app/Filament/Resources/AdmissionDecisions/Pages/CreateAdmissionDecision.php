<?php

namespace App\Filament\Resources\AdmissionDecisions\Pages;

use App\Enums\ApplicationStatus;

use App\Filament\Resources\AdmissionDecisions\AdmissionDecisionResource;

use App\Models\AdmissionDecision;

use App\Services\CourseCapacityService;

use Filament\Notifications\Notification;

use Filament\Resources\Pages\CreateRecord;

class CreateAdmissionDecision extends CreateRecord
{
    protected static string $resource =
        AdmissionDecisionResource::class;

    protected function handleRecordCreation(
        array $data
    ): AdmissionDecision {

        $data['decided_at'] = now();

        /*
         * GET APPLICATION
         */
        $application = \App\Models\CourseApplication::find(
            $data['application_id']
        );

        /*
         * AUTO WAITING LIST
         */
        if (
            $application
            && $data['decision'] ===
                ApplicationStatus::ACCEPTED
        ) {

            $acceptedCount = $application->course

                ->applications()

                ->where(
                    'status',
                    ApplicationStatus::ACCEPTED
                )

                ->count();

            if (
                $acceptedCount >=
                $application->course->capacity
            ) {

                $data['decision'] =
                    ApplicationStatus::WAITING_LIST;

                Notification::make()

                    ->title(
                        'Course is Full'
                    )

                    ->body(
                        'Applicant moved automatically to waiting list.'
                    )

                    ->warning()

                    ->send();
            }
        }

        /*
         * CREATE DECISION
         */
        $decision = AdmissionDecision::updateOrCreate(

            [
                'application_id' =>
                    $data['application_id'],
            ],

            $data
        );

        /*
         * UPDATE APPLICATION STATUS
         */
        if ($application) {

            $application->update([
                'status' =>
                    $decision->decision,
            ]);

            /*
             * CHECK COURSE CAPACITY
             */
            if (
                $decision->decision ===
                ApplicationStatus::ACCEPTED
            ) {

                app(CourseCapacityService::class)

                    ->handle(
                        $application->course
                    );
            }
        }

        return $decision;
    }
}
