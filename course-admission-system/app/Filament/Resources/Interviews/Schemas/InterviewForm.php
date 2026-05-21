<?php

namespace App\Filament\Resources\Interviews\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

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

                    Select::make('interviewer_id')
                        ->relationship('interviewer', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    DateTimePicker::make('scheduled_at')
                        ->seconds(false)
                        ->required(),

                    Select::make('status')
                        ->options([
                            'scheduled' => 'Scheduled',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('scheduled')
                        ->required(),

                    Textarea::make('notes')
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
