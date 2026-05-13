<?php

namespace App\Filament\Resources\CourseApplications\Tables;

use App\Enums\ApplicationStatus;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;

use Filament\Forms\Components\Select;

use Filament\Notifications\Notification;

use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

use Filament\Tables\Table;

class CourseApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('course.name')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('full_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->searchable(),

                TextColumn::make('age')
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable(),

                TextColumn::make('city')
                    ->searchable(),

                TextColumn::make('education')
                    ->toggleable(),

                TextColumn::make('status')
                    ->badge()

                    ->formatStateUsing(fn ($state) =>
                        str($state->value ?? $state)
                            ->replace('_', ' ')
                            ->title()
                    )

                    ->color(fn ($state): string => match ($state->value ?? $state) {

                        'new' => 'gray',
                        'under_review' => 'warning',
                        'eligible_for_interview' => 'info',
                        'contacted' => 'primary',
                        'interview_scheduled' => 'warning',
                        'interview_completed' => 'success',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        'waiting_list' => 'gray',
                        'cancelled' => 'danger',

                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'under_review' => 'Under Review',
                        'eligible_for_interview' => 'Eligible For Interview',
                        'contacted' => 'Contacted',
                        'interview_scheduled' => 'Interview Scheduled',
                        'interview_completed' => 'Interview Completed',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                        'waiting_list' => 'Waiting List',
                        'cancelled' => 'Cancelled',
                    ]),

                TrashedFilter::make(),

            ])

            ->recordActions([

                Action::make('changeStatus')
                    ->label('Change Status')
                    ->icon('heroicon-m-arrow-path')
                    ->color('primary')

                    ->form([

                        Select::make('status')
                            ->label('New Status')
                            ->options(function ($record) {
                                return collect($record->allowedTransitions())
                                    ->mapWithKeys(fn ($status) => [
                                        $status->value => str($status->value)
                                            ->replace('_', ' ')
                                            ->title(),
                                    ]);

                            })
                            ->required(),

                    ])

                    ->action(function ($record, array $data) {

                        $newStatus = ApplicationStatus::from($data['status']);

                        if (! $record->canTransitionTo($newStatus)) {

                            Notification::make()
                                ->title('Invalid Status Transition')
                                ->danger()
                                ->send();

                            return;
                        }

                        $record->update([
                            'status' => $newStatus,
                        ]);

                        Notification::make()
                            ->title('Status Updated Successfully')
                            ->success()
                            ->send();
                    }),

                ViewAction::make(),

                EditAction::make()
                    ->visible(fn ($record) => ! $record->isFinalState()),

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
