<?php

namespace App\Filament\Resources\Interviews\Schemas;

use App\Models\Interview;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InterviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('scheduled_at')
                 ->label('Date & Time')
                 ->dateTime(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('notes')
                    ->placeholder('No notes')
                    ->columnSpanFull(),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Interview $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
