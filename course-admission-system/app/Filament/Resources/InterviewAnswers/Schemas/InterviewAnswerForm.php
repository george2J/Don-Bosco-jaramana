<?php

namespace App\Filament\Resources\InterviewAnswers\Schemas;

use App\Models\Interview;
use App\Models\InterviewQuestion;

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

                Section::make('Answer Information')
                    ->columns(2)
                    ->schema([

                        /**
                         * INTERVIEW
                         */
                        Select::make('interview_id')
                            ->label('Interview')

                            ->options(
                                Interview::query()
                                    ->with([
                                        'application.course',
                                    ])
                                    ->get()
                                    ->mapWithKeys(fn ($interview) => [
                                        $interview->id =>
                                            $interview->interview_label,
                                    ])
                            )

                            ->searchable()
                            ->preload()
                            ->required(),

                        /**
                         * QUESTION
                         */
                        Select::make('question_id')
                            ->label('Question')

                            ->options(
                                InterviewQuestion::query()
                                    ->whereNotNull('question')
                                    ->where('question', '!=', '')
                                    ->get()
                                    ->mapWithKeys(fn ($question) => [
                                        $question->id =>
                                            $question->question,
                                    ])
                            )

                            ->searchable()
                            ->preload()
                            ->required(),

                        /**
                         * ANSWER
                         */
                        Textarea::make('answer')
                            ->rows(4)
                            ->columnSpanFull(),

                        /**
                         * SCORE
                         */
                        TextInput::make('score')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100),

                    ]),
            ]);
    }
}
