<?php

namespace App\Filament\Resources\InterviewQuestions\Pages;

use App\Models\InterviewQuestion;

use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

use App\Filament\Resources\InterviewQuestions\InterviewQuestionResource;

class CreateInterviewQuestion extends CreateRecord
{
    protected static string $resource = InterviewQuestionResource::class;

    protected function getRedirectUrl(): string
    {
    return static::getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): InterviewQuestion
    {
        $lastQuestion = null;

        foreach ($data['questions'] as $questionData) {

            /*
             * تنظيف الخيارات
             */
            $options = null;

            if (
                $questionData['type'] === 'select'
                && ! empty($questionData['options'])
            ) {

                $options = collect($questionData['options'])
                    ->filter()
                    ->values()
                    ->toArray();
            }

            /*
             * CREATE QUESTION
             */
            $lastQuestion = InterviewQuestion::create([

                'course_id' => $data['course_id'],

                'question' => $questionData['question'],

                'type' => $questionData['type'],

                'options' => $options,

                'has_score' => $questionData['has_score'] ?? false,
            ]);
        }

        Notification::make()
            ->title('Interview Questions Created Successfully')
            ->success()
            ->send();

        return $lastQuestion;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }
}
