<?php

namespace App\Filament\Resources\InterviewAnswers\Pages;

use App\Models\Interview;
use App\Models\InterviewAnswer;

use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

use App\Filament\Resources\InterviewAnswers\InterviewAnswerResource;

class EditInterviewAnswer extends EditRecord
{
    protected static string $resource =
        InterviewAnswerResource::class;

    public function mount(
        int|string $record
    ): void {

        parent::mount($record);

        /*
         * LOAD ALL ANSWERS
         * FOR SAME INTERVIEW
         */
        $interviewId = $this->record->interview_id;

        $answers = InterviewAnswer::query()

            ->where('interview_id', $interviewId)

            ->with('question')

            ->get();

        $this->form->fill([

            'interview_id' => $interviewId,

            'answers' => $answers->map(
                fn ($answer) => [

                    'id' => $answer->id,

                    'question_id' =>
                        $answer->question_id,

                    'question' =>
                        $answer->question?->question,

                    'type' =>
                        $answer->question?->type,

                    'options' =>
                        $answer->question?->options,

                    'has_score' =>
                        $answer->question?->has_score,

                    'answer' =>
                        $answer->answer,

                    'score' =>
                        $answer->score,
                ]
            )->toArray(),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [

            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(
        $record,
        array $data
    ): InterviewAnswer {

        foreach ($data['answers'] as $answerData) {

            InterviewAnswer::where(
                'id',
                $answerData['id']
            )->update([

                'answer' =>
                    $answerData['answer'],

                'score' =>
                    $answerData['score'] ?? null,
            ]);
        }

        Notification::make()
            ->title('Answers Updated Successfully')
            ->success()
            ->send();

        return $record;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
