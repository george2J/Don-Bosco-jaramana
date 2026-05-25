<?php

namespace App\Filament\Resources\GeneralEvaluationRules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GeneralEvaluationRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table

            /*
             * DEFAULT SORT
             */
            ->defaultSort('created_at', 'desc')

            /*
             * COLUMNS
             */
            ->columns([

                /*
                 * COURSE
                 */
                TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),

                /*
                 * FIELD NAME
                 */
                TextColumn::make('field_name')
                    ->label('Field')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                /*
                 * CONDITION TYPE
                 */
                TextColumn::make('condition_type')
                    ->label('Condition')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {

                        'equals' => 'success',

                        'contains' => 'warning',

                        'between' => 'info',

                        default => 'gray',
                    }),

                /*
                 * CONDITION VALUE
                 */
                TextColumn::make('condition_value')
                    ->label('Value')
                    ->searchable()
                    ->wrap(),

                /*
                 * POINTS
                 */
                TextColumn::make('points')
                    ->label('Points')
                    ->badge()
                    ->sortable()
                    ->color(fn ($state): string => match (true) {

                        $state >= 20 => 'success',

                        $state >= 10 => 'warning',

                        default => 'gray',
                    }),

                /*
                 * ACTIVE
                 */
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                /*
                 * CREATED AT
                 */
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            /*
             * FILTERS
             */
            ->filters([

                /*
                 * CONDITION FILTER
                 */
                SelectFilter::make('condition_type')
                    ->options([

                        'equals' => 'Equals',

                        'contains' => 'Contains',

                        'between' => 'Between',
                    ]),

                /*
                 * ACTIVE FILTER
                 */
                SelectFilter::make('is_active')
                    ->options([

                        '1' => 'Active',

                        '0' => 'Inactive',
                    ]),
            ])

            /*
             * ROW ACTIONS
             */
            ->recordActions([

                EditAction::make(),

            ])

            /*
             * BULK ACTIONS
             */
            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                ]),

            ]);
    }
}
