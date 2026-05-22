<?php

namespace App\Filament\Resources\CourseApplications\Schemas;

use App\Models\CourseApplication;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CourseApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('full_name'),
                TextEntry::make('phone'),
                TextEntry::make('age')
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('email')
                    ->label('Email address')
                   ->visible(fn ($state) => filled($state)),
                TextEntry::make('city'),
                TextEntry::make('education')
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('experience')
                    ->columnSpanFull()
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('reason')
                    ->columnSpanFull(),
                TextEntry::make('availability')
                    ->visible(fn ($state) => filled($state))
                    ->columnSpanFull()
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('notes')
                    ->visible(fn ($state) => filled($state))
                    ->columnSpanFull()
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('status')
                    ->badge()
                    ->visible(fn ($state) => filled($state)),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (CourseApplication $record): bool => $record->trashed()),
            ]);
    }
}
