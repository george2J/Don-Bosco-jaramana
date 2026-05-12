<?php

namespace App\Filament\Resources\Interviews\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InterviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Interview Information')
                  ->columns(2)
                    ->schema([
                Select::make('application_id')
                    ->relationship('application', 'full_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('interviewer_id')
                    ->relationship('interviewer', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('time')
                    ->required(),
                Select::make('status')
                    ->options(['scheduled' => 'Scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])
                    ->default('scheduled')
                    ->required(),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]),
        ]);
    }
}
