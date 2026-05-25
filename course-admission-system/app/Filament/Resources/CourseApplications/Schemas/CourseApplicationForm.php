<?php

namespace App\Filament\Resources\CourseApplications\Schemas;

use App\Enums\ApplicationStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Personal Information')
                ->columns(2)
                ->schema([

                    Select::make('course_id')
                        ->relationship('course', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('full_name')->required(),
                    TextInput::make('phone')->tel()->required(),
                    TextInput::make('age')->numeric()->minValue(1),
                    TextInput::make('email')->email(),
                    TextInput::make('city')->required(),
                    TextInput::make('education'),
                     Textarea::make('reason')->required(),
                ]),

            Section::make('Application Details')
                ->schema([

                    Textarea::make('experience'),
                    Textarea::make('availability')->rows(3),
                    Textarea::make('notes'),

                    Select::make('status')
                        ->options(
                            collect(ApplicationStatus::cases())
                                ->mapWithKeys(fn ($status) => [
                                    $status->value => str($status->value)->replace('_', ' ')->title(),
                                ])
                        )
                        ->default(ApplicationStatus::NEW->value)
                        ->required()

                        ->disabled(fn ($record) =>
                            $record?->admissionDecision !== null
                        )

                        ->helperText(fn ($record) =>
                            $record?->admissionDecision
                                ? 'Status locked due to final admission decision.'
                                : null
                        )

                        ->disableOptionWhen(fn ($value) =>
                            in_array($value, [
                                ApplicationStatus::INTERVIEW_SCHEDULED->value,
                                ApplicationStatus::INTERVIEW_COMPLETED->value,
                            ])
                        ),
                ]),
        ]);
    }
}
