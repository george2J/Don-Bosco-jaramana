<?php

namespace App\Filament\Resources\AdmissionDecisions;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Models\AdmissionDecision;
use BackedEnum;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use App\Filament\Resources\AdmissionDecisions\Pages\CreateAdmissionDecision;
use App\Filament\Resources\AdmissionDecisions\Pages\EditAdmissionDecision;
use App\Filament\Resources\AdmissionDecisions\Pages\ListAdmissionDecisions;
use App\Filament\Resources\AdmissionDecisions\Pages\ViewAdmissionDecision;

use App\Filament\Resources\AdmissionDecisions\Schemas\AdmissionDecisionForm;
use App\Filament\Resources\AdmissionDecisions\Schemas\AdmissionDecisionInfolist;
use App\Filament\Resources\AdmissionDecisions\Tables\AdmissionDecisionsTable;

class AdmissionDecisionResource extends Resource
{
    protected static ?string $model = AdmissionDecision::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'decision';

    protected static string|\UnitEnum|null $navigationGroup =
        'Admission Workflow';

    protected static ?int $navigationSort = 6;

    private static function user()
    {
        return auth()->user();
    }

    public static function canViewAny(): bool
    {
        return self::user()?->can('make final decision')
            || self::user()?->hasRole('Admin')
            || false;
    }

    public static function canView($record): bool
    {
        return self::canViewAny();
    }

    public static function canCreate(): bool
    {
        return self::canViewAny();
    }

    public static function canEdit($record): bool
    {
        return self::canViewAny();
    }

    public static function canDelete($record): bool
    {
        return self::user()?->hasRole('Admin') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return self::user()?->hasRole('Admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return AdmissionDecisionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AdmissionDecisionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdmissionDecisionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdmissionDecisions::route('/'),
            'create' => CreateAdmissionDecision::route('/create'),
            'view' => ViewAdmissionDecision::route('/{record}'),
            'edit' => EditAdmissionDecision::route('/{record}/edit'),
        ];
    }
}
