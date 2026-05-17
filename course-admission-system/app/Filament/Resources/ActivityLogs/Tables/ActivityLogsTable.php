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
                    ->label('User')
                    ->default('System')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('action')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'status_changed' => 'warning',
                        'interview_created' => 'info',
                        'decision_created' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('target_type')
                    ->label('Module')
                    ->badge(),

                TextColumn::make('description')
                    ->wrap(),

                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
