<?php

namespace App\Filament\Resources\InterviewAnswers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InterviewAnswersTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                /*
                 * APPLICANT
                 */
                TextColumn::make(
                    'interview.application.full_name'
                )
                    ->label('Applicant')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                /*
                 * COURSE
                 */
                TextColumn::make(
                    'interview.application.course.name'
                )
                    ->label('Course')
                    ->badge()
                    ->sortable(),

                /*
                 * ANSWERS COUNT
                 */
                TextColumn::make('answers_count')
                    ->label('Answers')
                    ->badge()
                    ->color('success'),

                /*
                 * CREATED
                 */
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

                /*
                 * UPDATED
                 */
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),
            ])

            ->filters([
                //
            ])

            ->recordActions([

                EditAction::make(),
            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
