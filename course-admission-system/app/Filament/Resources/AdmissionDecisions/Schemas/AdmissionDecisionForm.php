<?php

namespace App\Filament\Resources\AdmissionDecisions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdmissionDecisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Decision Information')
                    ->columns(2)
                    ->schema([

                        Select::make('application_id')
                        ->label('Application')
                            ->relationship(
                                name:'application',
                                titleAttribute: 'full_name',
                                modifyQueryUsing: fn ($query)=>
                                $query->whereDoesntHave('admissionDecision'))
                            ->getOptionLabelFromRecordUsing(fn ($record)=>
                            $record->full_name . '-'.$record->course?->name)
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(fn ($operation) => $operation === 'edit'),

                        Select::make('decision')
                            ->options([
                                'accepted' => 'Accepted',
                                'rejected' => 'Rejected',
                                'waiting_list' => 'Waiting List',
                            ])
                            ->required(),

                        DateTimePicker::make('decided_at')
                            ->default(now())
                            ->disabled()     // يمنع التعديل اليدوي
                            ->dehydrated(true),

                        Textarea::make('reason')
                            ->rows(3)
                            ->columnSpanFull(),

                        Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
