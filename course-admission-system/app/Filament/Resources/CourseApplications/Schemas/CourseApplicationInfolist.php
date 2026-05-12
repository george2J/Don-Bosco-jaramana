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
                TextEntry::make('course_id')
                    ->numeric(),
                TextEntry::make('full_name'),
                TextEntry::make('phone'),
                TextEntry::make('age')
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('city'),
                TextEntry::make('education')
                    ->placeholder('-'),
                TextEntry::make('experience')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('reason')
                    ->columnSpanFull(),
                TextEntry::make('availability')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('status')
                    ->badge(),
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
