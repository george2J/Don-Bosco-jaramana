<?php

namespace App\Filament\Resources\InterviewAnswers\Schemas;

use App\Models\Interview;
use App\Models\InterviewQuestion;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InterviewAnswerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Interview Information')
                    ->description('Select the interview to load all related questions.')
                    ->schema([

                        Select::make('interview_id')
                            ->label('Interview')

                            ->options(
                                Interview::query()
                                   ->whereDoesntHave('answers')
                                    ->with('application.course')
                                    ->get()
                                    ->mapWithKeys(fn ($interview) => [
                                        $interview->id => $interview->interview_label,
                                    ])
                            )

                            ->searchable()
                            ->preload()
                            ->live()
                            ->required()

                            ->afterStateUpdated(function ($state, callable $set) {

                                if (! $state) {
                                    $set('answers', []);

                                    return;
                                }

                                $interview = Interview::with(
                                    'application.course'
                                )->find($state);

                                if (! $interview) {
                                    $set('answers', []);

                                    return;
                                }

                                $questions = InterviewQuestion::query()

                                    ->where(
                                        'course_id',
                                        $interview->application->course_id
                                    )

                                    ->get();

                                $set(
                                    'answers',

                                    $questions->map(fn ($question) => [

                                        'question_id' => $question->id,

                                        'question' => $question->question,

                                        'type' => $question->type,

                                        'options' => $question->options,

                                        'has_score' => $question->has_score,

                                        'answer' => null,

                                        'score' => null,

                                    ])->toArray()
                                );
                            })

                            ->required(),
                    ]),


                Repeater::make('answers')

                    ->label('Interview Questions')

                    ->schema([


                        Textarea::make('question')
                        ->label('Question')
                            ->disabled()
                            ->dehydrated(false)
                            ->rows(2)
                            ->columnSpanFull(),


                        Hidden::make('question_id'),


                        Hidden::make('type'),

                        Hidden::make('options')
                        ->formatStateUsing(fn ($state) =>
                         is_array ($state)
                         ? json_encode($state)
                         : $state
                        ),
                        Hidden::make('has_score'),

                        Textarea::make('answer')

                            ->label('Answer')

                            ->rows(3)

                            ->visible(fn ($get) =>
                                $get('type') === 'text'
                            )

                            ->columnSpanFull(),


                        TextInput::make('answer')

                            ->label('Answer')
                            ->integer()
                            ->numeric()
                            ->step(1)
                            ->minValue(0)
                            ->visible(fn ($get) =>
                                $get('type') === 'number'
                            ),
                   Select::make('answer')
                     ->label('Answer')
                     ->options(function ($get) {
                      $options = $get('options');
                 if (is_string($options)) {
                      $options = json_decode($options, true);
             }
        return collect($options ?? [])
            ->mapWithKeys(fn ($item) => [
                $item => $item,
            ])
            ->toArray();
    })
    ->searchable()
    ->visible(fn ($get) =>
        $get('type') === 'select'
    ),
                        TextInput::make('score')

                            ->numeric()

                            ->minValue(0)

                            ->maxValue(100)

                            ->visible(fn ($get) =>
                                $get('has_score') == true
                            ),

                    ])

                    ->columns(2)

                    ->addable(false)

                    ->deletable(false)

                    ->reorderable(false)

                    ->columnSpanFull(),
            ]);
    }
}
