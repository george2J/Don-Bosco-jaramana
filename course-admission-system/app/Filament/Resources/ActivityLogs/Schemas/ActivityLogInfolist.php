<?php

namespace App\Filament\Resources\ActivityLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ActivityLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('user.name')
                ->label('User'),

            TextEntry::make('action')
                ->badge(),

            TextEntry::make('target_type')
                ->label('Module'),

            TextEntry::make('target_id')
                ->label('Record ID'),

            TextEntry::make('description')
                ->columnSpanFull(),

            TextEntry::make('created_at')
                ->dateTime(),
        ]);
    }
}
