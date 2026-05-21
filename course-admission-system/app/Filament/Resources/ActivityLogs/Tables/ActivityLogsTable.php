<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('By')
                    ->default('System')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('application.full_name')
                    ->label('Applicant')
                    ->formatStateUsing(fn ($state, $record) =>
                    $record->application
                    ? ($record->application->full_name . ' - ' . $record->application->course?->name)
                    : 'Deleted Application')
                    ->searchable(),
                TextColumn::make('action')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                    str($state)->replace('_', ' ')->title())
                    ->color(fn ($state) => match ($state) {
                        'status_changed' => 'warning',
                        'interview_created' => 'info',
                        'decision_created' => 'success',
                        default => 'gray',
                    }),

                    TextColumn::make('target_type')
                    ->label('Module')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        CourseApplication::class => 'Application',
                        Interview::class => 'Interview',
                        AdmissionDecision::class => 'Decision',
                        default => class_basename ($state),
                    })
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'CourseApplication' => 'primary',
                        'Interview' => 'info',
                        'AdmissionDecision' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('description')
                    ->label('Change')
                    ->color(fn () => 'gray')
                    ->wrap()
                    ->limit(50),

                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
