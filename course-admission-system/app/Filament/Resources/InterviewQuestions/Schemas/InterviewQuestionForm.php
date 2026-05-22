<?php

namespace App\Filament\Resources\InterviewQuestions\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InterviewQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Question Information')
                    ->description('Create multiple interview questions for the selected course.')
                    ->icon('heroicon-o-question-mark-circle')
                    ->schema([
                        Select::make('course_id')
                            ->relationship('course', 'name',
                            modifyQueryUsing: fn ($query) =>
                            $query->whereDoesntHave('interviewQuestions'))
                            ->searchable()
                            ->preload()
                            ->required(),


                        Repeater::make('questions')
                          ->statePath('questions')
                            ->schema([


                                Textarea::make('question')
                                    ->label('Question')
                                    ->required()
                                    ->rows(3)
                                    ->placeholder('Write the interview question here...')
                                    ->columnSpanFull(),

                                Select::make('type')
                                    ->options([
                                        'text' => 'Text Answer',
                                        'number' => 'Numeric Answer',
                                        'select' => 'Multiple Choice',
                                    ])
                                    ->default('text')
                                    ->live()
                                    ->native(false)
                                    ->required(),

                                Toggle::make('has_score')
                                    ->label('Enable Scoring')
                                    ->helperText('Allow interviewer to give score for this question.')
                                    ->default(false),


                                Repeater::make('options')
                                    ->label('Select Options')

                                    ->simple(
                                        TextInput::make('value')
                                            ->placeholder('Example: Yes')
                                            ->required()
                                    )

                                    ->visible(fn ($get) =>
                                        $get('type') === 'select'
                                    )

                                    ->columnSpanFull()

                                    ->grid(2)

                                    ->defaultItems(2)

                                    ->reorderable(false)

                                    ->collapsible()

                                    ->addActionLabel('Add Option')

                                    ->helperText('Add selectable answers shown to interviewer.'),

                            ])

                            ->columns(2)

                            ->defaultItems(1)

                            ->reorderable()

                            ->collapsible()
                            ->cloneable()

                            ->itemLabel(fn (array $state): ?string =>
                                $state['question'] ?? 'New Question'
                            )

                            ->addActionLabel('Add Another Question')

                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
