<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use App\Enums\RegistrationFieldType;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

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

    protected static ?string $title =
        'Additional Registration Questions';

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
                                 $type->value => $type->label(),
                            ])
                    )
                    ->live()
                    ->required(),

                Toggle::make('is_required')
                    ->default(false),

                    TextInput::make('placeholder')
                    ->maxLength(255)
                    ->nullable(),
                     Select::make('allowed_file_types')
                    ->label('Allowed File Types')
                    ->multiple()
                    ->options([
                        'image' => 'Image',
                        'pdf' => 'PDF',
                        'docx' => 'DOCX',
                    ])
                    ->visible(fn (Get $get) => $get('field_type') === 'file')
                    ->helperText('Choose the file types allowed for this field')

                    ->nullable(),
            Repeater::make('options')
    ->label('Select Options')
    ->schema([

        TextInput::make('value')
            ->required()
            ->placeholder('Example: Yes'),

    ])

    ->visible(
        fn ($get) =>
            $get('field_type') === RegistrationFieldType::SELECT->value
    )

    ->defaultItems(2)

    ->addActionLabel('Add Option')

    ->columnSpanFull()

    ->dehydrateStateUsing(
        fn ($state) =>

            collect($state)
                ->map(fn ($item) => $item['value'] ?? null)
                ->filter()
                ->values()
                ->toArray()
    )
    ->formatStateUsing(
        fn ($state) =>

            collect($state ?? [])
                ->map(fn ($item) => [
                    'value' => $item,
                ])
                ->toArray()
    ),
                    TextInput::make('sort_order')
                    ->label('Display Order')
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
