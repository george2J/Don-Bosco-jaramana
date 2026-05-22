<?php

namespace App\Filament\Resources\Interviews\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
class InterviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Interview Information')
                ->columns(2)
                ->schema([

                    Select::make('application_id')
                       ->label("Applicant")
                        ->relationship(
                            name:'application',
                            titleAttribute:'full_name')
                        ->getOptionLabelFromRecordUsing(fn($record)=>
                        $record->full_name . '-' . $record->course?->name
                          )
                        ->searchable()
                        ->preload()
                        ->required(),

                    Hidden::make('interviewer_id')
                        ->default(auth()->id()),

                    DateTimePicker::make('scheduled_at')
                        ->seconds(false)
                        ->required(),
                    Textarea::make('notes')
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
