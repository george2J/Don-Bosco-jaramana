<?php

namespace App\Filament\Resources\CourseApplications\Tables;

use App\Enums\ApplicationStatus;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;

use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class CourseApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('score', 'desc')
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
                    TextColumn::make('score')
                     ->label('Score')
                      ->sortable()
                      ->badge()
                      ->toggleable(isToggledHiddenByDefault: true)
                      ->color(fn ($state): string => match (true) {
                        $state >= 30 => 'success',
                        $state >= 15 => 'warning',
                        default => 'danger',
                }),
                    TextColumn::make('latestInterview.scheduled_at')
                     ->label('Interview Time')
                      ->dateTime('Y-m-d H:i')
                     ->sortable()
                    ->placeholder('Not Scheduled')
                    ->badge()
              ])
            ->filters([

                SelectFilter::make('status')
                    ->options(
                        collect(ApplicationStatus::cases())
                            ->mapWithKeys(fn ($status) => [

                                $status->value =>
                                    str($status->value)
                                        ->replace('_', ' ')
                                        ->title(),
                            ])
                    ),

                SelectFilter::make('course')
                    ->relationship('course', 'name'),

                Filter::make('created_at')
                  ->form([
                   DatePicker::make('from'),
                   DatePicker::make('until'),
                   ])
                  ->query(function ($query, array $data) {
                    return $query
               ->when(
                    $data['from'],
                     fn ($query, $date) =>
                    $query->whereDate('created_at', '>=', $date)
            )
               ->when(
                   $data['until'],
                   fn ($query, $date) =>
                    $query->whereDate('created_at', '<=', $date)
            );
    }),
                TrashedFilter::make(),
            ])

            ->recordActions([

                /*
                 * CHANGE STATUS
                 */
                Action::make('change_status')

                    ->label('Change Status')

                    ->icon('heroicon-o-arrows-right-left')

                    ->visible(fn ($record) =>

                        ! $record->admissionDecision

                        && $record->status
                            !== ApplicationStatus::INTERVIEW_SCHEDULED

                        && $record->status
                            !== ApplicationStatus::INTERVIEW_COMPLETED
                    )

                    ->form([

                        Select::make('status')

                            ->options(fn ($record) =>

                                collect($record->allowedTransitions())

                                    ->mapWithKeys(fn ($status) => [

                                        $status->value =>

                                            str($status->value)
                                                ->replace('_', ' ')
                                                ->title(),
                                    ])
                            )

                            ->required(),
                    ])

                    ->action(function ($record, array $data) {
                        if ($record->admissionDecision) {

                            Notification::make()

                                ->title(
                                    'Application is locked by final decision'
                                )

                                ->danger()

                                ->send();

                            return;
                        }

                        $newStatus = ApplicationStatus::from(
                            $data['status']
                        );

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

                /*
                 * WHATSAPP ACTION
                 */
                Action::make('openWhatsApp')

                    ->label('مراسلة عبر واتساب')

                    ->icon('heroicon-o-chat-bubble-left-right')

                    ->color('success')

                    ->visible(function ($record) {
                        $statusValue = $record->status->value ?? $record->status;

                        return in_array($statusValue, [
                            ApplicationStatus::ELIGIBLE_FOR_INTERVIEW->value,
                            ApplicationStatus::INTERVIEW_SCHEDULED->value,
                        ], true)
                            && ! empty($record->whatsapp_number);
                    })

                    ->form(fn ($record) => [

                        Textarea::make('custom_message')

                            ->label('نص الرسالة')

                            ->default($record->interview_message)

                            ->rows(4)

                            ->required(),
                    ])

                    ->modalHeading('معاينة رسالة الواتساب')

                    ->modalSubmitActionLabel(
                        'فتح واتساب وإرسال'
                    )

                    ->modalIcon(
                        'heroicon-o-paper-airplane'
                    )

                   ->action(function ($record, array $data, Action $action) {
        $encodedMessage = rawurlencode($data['custom_message']);

        $url = "https://wa.me/{$record->whatsapp_number}?text={$encodedMessage}";

        // استخدم واجهة الـ Action لبناء استجابة تفتح الرابط في تاب جديد
        $action->url($url)->openUrlInNewTab();
                    }),
        Action::make('scheduleInterview')
                    ->label('Schedule Interview')
                   ->icon('heroicon-o-calendar-days')
                   ->color('info')
                 ->visible(fn ($record) =>
                $record->status === ApplicationStatus::CONTACTED
                 )
                ->url(fn ($record) =>
               route(
                    'filament.admin.resources.interviews.create',
                [
                'application_id' => $record->id,
               ]
             )
          ),
                /*
                 * VIEW
                 */
                ViewAction::make(),

                /*
                 * EDIT
                 */
                EditAction::make()

                    ->visible(fn ($record) =>

                        ! $record->admissionDecision

                        && $record->status
                            !== ApplicationStatus::INTERVIEW_SCHEDULED

                        && $record->status
                            !== ApplicationStatus::INTERVIEW_COMPLETED
                    ),
            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
