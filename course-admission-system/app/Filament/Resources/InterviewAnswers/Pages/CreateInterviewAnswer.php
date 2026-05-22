<?php

namespace App\Filament\Resources\InterviewAnswers\Pages;

use App\Models\InterviewAnswer;

use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

use App\Filament\Resources\InterviewAnswers\InterviewAnswerResource;

class CreateInterviewAnswer extends CreateRecord
{
    protected static string $resource =
        InterviewAnswerResource::class;

    protected function handleRecordCreation(
        array $data
    ): InterviewAnswer {

        $lastAnswer = null;

        foreach ($data['answers'] as $answerData) {

            $lastAnswer = InterviewAnswer::create([

                'interview_id' => $data['interview_id'],

                'question_id' => $answerData['question_id'],

                'answer' => $answerData['answer'],

                'score' => $answerData['score'] ?? null,
            ]);
        }

        Notification::make()
            ->title('Interview Answers Saved Successfully')
            ->success()
            ->send();

        return $lastAnswer;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
