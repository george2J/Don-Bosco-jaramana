<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->rows(4),
                DatePicker::make('start_date')
                    ->required(),
                TextInput::make('capacity')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed', 'archived' => 'Archived'])
                    ->default('draft')
                    ->required(),
                Toggle::make('is_registration_open')
                    ->label('Registration Open')
                    ->default(true),
            ]);
    }
}
