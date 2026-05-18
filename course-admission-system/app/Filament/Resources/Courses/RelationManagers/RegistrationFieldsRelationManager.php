<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use App\Enums\RegistrationFieldType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema; // ✅ FIX فقط هون
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class RegistrationFieldsRelationManager extends RelationManager
{
    protected static string $relationship = 'registrationFields';

    protected static ?string $recordTitleAttribute = 'label';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->required()
                    ->maxLength(255),

                TextInput::make('field_name')
                    ->required()
                    ->maxLength(255),

                Select::make('field_type')
                    ->options(
                        collect(RegistrationFieldType::cases())
                            ->mapWithKeys(fn ($type) => [
                                $type->value => $type->label()
                            ])
                    )
                    ->required(),

                Toggle::make('is_required')
                    ->default(false),

                TextInput::make('placeholder')
                    ->maxLength(255)
                    ->nullable(),

                Textarea::make('options')
                    ->label('Options (JSON)')
                    ->helperText('Use JSON array for select options')
                    ->nullable(),

                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),

                Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('field_type'),

                IconColumn::make('is_required')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
