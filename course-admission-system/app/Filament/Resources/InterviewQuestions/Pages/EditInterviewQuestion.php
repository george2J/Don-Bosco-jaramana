<?php

namespace App\Filament\Resources\InterviewQuestions\Pages;

use App\Models\InterviewQuestion;

use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

use App\Filament\Resources\InterviewQuestions\InterviewQuestionResource;

class EditInterviewQuestion extends EditRecord
{
    protected static string $resource =
        InterviewQuestionResource::class;

    public ?array $data = [];

    public function mount(int|string $record): void
    {
        parent::mount($record);

        /*
         * LOAD ALL QUESTIONS
         * FOR SAME COURSE
         */
        $courseId = $this->record->course_id;

        $questions = InterviewQuestion::query()

            ->where('course_id', $courseId)

            ->get();

        /*
         * FILL FORM
         */
        $this->form->fill([

            'course_id' => $courseId,

            'questions' => $questions->map(
                fn ($question) => [

                    'id' => $question->id,

                    'question' => $question->question,

                    'type' => $question->type,

                    'options' => collect(
                        $question->options ?? []
                    )
                        ->map(fn ($item) => [
                            'value' => $item,
                        ])
                        ->toArray(),

                    'has_score' => $question->has_score,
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
    ): InterviewQuestion {

        foreach ($data['questions'] as $questionData) {

            InterviewQuestion::where(
                'id',
                $questionData['id']
            )->update([

                'question' => $questionData['question'],

                'type' => $questionData['type'],

                'options' => collect(
                    $questionData['options'] ?? []
                )
                    ->pluck('value')
                    ->filter()
                    ->values()
                    ->toArray(),

                'has_score' =>
                    $questionData['has_score'] ?? false,
            ]);
        }

        Notification::make()
            ->title('Questions Updated Successfully')
            ->success()
            ->send();

        return $record;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
