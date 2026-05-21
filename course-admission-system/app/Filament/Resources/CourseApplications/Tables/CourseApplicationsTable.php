<?php

namespace App\Filament\Resources\CourseApplications\Tables;

use App\Enums\ApplicationStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;

use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CourseApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('full_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('course.name')
                    ->label('Course')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state) =>
                            str($state->value)->replace('_', ' ')->title()
                    )
                    ->color(fn ($state) => match ($state) {
                        ApplicationStatus::NEW => 'gray',
                        ApplicationStatus::UNDER_REVIEW => 'warning',
                        ApplicationStatus::ELIGIBLE_FOR_INTERVIEW => 'info',
                        ApplicationStatus::CONTACTED => 'primary',
                        ApplicationStatus::INTERVIEW_SCHEDULED => 'info',
                        ApplicationStatus::INTERVIEW_COMPLETED => 'success',
                        ApplicationStatus::ACCEPTED => 'success',
                        ApplicationStatus::REJECTED => 'danger',
                        ApplicationStatus::WAITING_LIST => 'warning',
                        ApplicationStatus::CANCELLED => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])

            ->filters([

                SelectFilter::make('status')
                    ->options(
                        collect(ApplicationStatus::cases())
                            ->mapWithKeys(fn ($status) => [
                                $status->value =>
                                    str($status->value)->replace('_', ' ')->title(),
                            ])
                    ),

                SelectFilter::make('course')
                    ->relationship('course', 'name'),
                    TrashedFilter::make(),
            ])

            ->recordActions([

                \Filament\Actions\Action::make('change_status')
                    ->label('Change Status')
                    ->icon('heroicon-o-arrows-right-left')

                    ->visible(fn ($record) => ! $record->admissionDecision
                    && $record->status !== ApplicationStatus::CONTACTED)

                    ->form([

                        Select::make('status')
                            ->options(fn ($record) =>
                                collect($record->allowedTransitions())
                                    ->mapWithKeys(fn ($status) => [
                                        $status->value =>
                                            str($status->value)->replace('_', ' ')->title(),
                                    ])
                            )
                            ->required(),
                    ])

                    ->action(function ($record, array $data) {

                        if ($record->admissionDecision) {
                            Notification::make()
                                ->title('Application is locked by final decision')
                                ->danger()
                                ->send();
                            return;
                        }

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
                    ->visible(fn ($record) => ! $record->admissionDecision
                    && $record->status !== ApplicationStatus::CONTACTED),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
