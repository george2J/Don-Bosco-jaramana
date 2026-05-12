<?php

namespace App\Filament\Resources\CourseApplications\Schemas;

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
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('age')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('city')
                    ->required(),
                TextInput::make('education'),
            ]),
            Section::make('Application Details')
            ->schema([
                Textarea::make('experience'),
                Textarea::make('reason')
                    ->required(),
                Textarea::make('availability')
                    ->label('Availability')
                    ->rows(3),
                Textarea::make('notes'),
                Select::make('status')
                    ->options([
                        'new' => 'New',
                        'under_review' => 'Under Review',
                        'eligible_for_interview' => 'Eligible for Interview',
                        'contacted' => 'Contacted',
                        'interview_scheduled' => 'Interview Scheduled',
                        'interview_completed' => 'Interview Completed',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                        'waiting_list' => 'Waiting List',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('new')
                    ->required(),
            ]),
        ]);
    }
}
