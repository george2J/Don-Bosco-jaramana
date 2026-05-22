<?php

namespace App\Filament\Resources\AdmissionDecisions\Schemas;

use App\Models\AdmissionDecision;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AdmissionDecisionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('application.full_name')
                    ->label('Aplicant'),
                TextEntry::make('decision')
                    ->badge(),
                TextEntry::make('reason')
                    ->columnSpanFull()
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('notes')
                    ->columnSpanFull()
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('decided_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (AdmissionDecision $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
