<?php

namespace App\Filament\Resources\Interviews\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InterviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('application.full_name')
                    ->label('Applicant')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('application.course.name')
                    ->label('Course')
                    ->sortable(),

                TextColumn::make('interviewer.name')
                    ->label('Interviewer')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('scheduled_at')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                        str($state)->replace('_', ' ')->title()
                    )
                    ->color(fn ($state) => match ($state) {
                        'scheduled' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])

            ->filters([

                SelectFilter::make('status')
                    ->label('Interview Status')
                    ->options([
                        'scheduled' => 'Scheduled',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->indicateUsing(function ($state) {

                        if (! $state) {
                            return null;
                        }

                        $value = is_array($state)
                            ? ($state['value'] ?? null)
                            : $state;

                        return $value
                            ? 'Status: ' . str($value)->replace('_', ' ')->title()
                            : null;
                    }),

                SelectFilter::make('application.course_id')
                    ->label('Course')
                    ->relationship('application.course', 'name'),

                TrashedFilter::make(),
            ])

            ->recordActions([

                ViewAction::make(),

                EditAction::make(),

                RestoreAction::make(),

                ForceDeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
