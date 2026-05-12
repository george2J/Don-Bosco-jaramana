<?php

namespace App\Filament\Resources\InterviewAnswers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InterviewAnswerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('interview_id')
                    ->numeric(),
                TextEntry::make('question_id')
                    ->numeric(),
                TextEntry::make('answer')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('score')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
