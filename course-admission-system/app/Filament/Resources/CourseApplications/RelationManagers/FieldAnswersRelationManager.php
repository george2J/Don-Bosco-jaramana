<?php

namespace App\Filament\Resources\CourseApplications\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class FieldAnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'fieldAnswers';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('registrationField.label')
                    ->label('اسم الحقل'),

                TextColumn::make('answer')
                    ->label('الإجابة')
                    ->wrap(),
            ])
            ->headerActions([]) 
            ->actions([])
            ->bulkActions([]);
    }
}
