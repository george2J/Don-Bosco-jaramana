<?php

namespace App\Filament\Resources\GeneralEvaluationRules;

use App\Filament\Resources\GeneralEvaluationRules\Pages\CreateGeneralEvaluationRule;
use App\Filament\Resources\GeneralEvaluationRules\Pages\EditGeneralEvaluationRule;
use App\Filament\Resources\GeneralEvaluationRules\Pages\ListGeneralEvaluationRules;
use App\Filament\Resources\GeneralEvaluationRules\Schemas\GeneralEvaluationRuleForm;
use App\Filament\Resources\GeneralEvaluationRules\Tables\GeneralEvaluationRulesTable;
use App\Models\GeneralEvaluationRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GeneralEvaluationRuleResource extends Resource
{
    protected static ?string $model = GeneralEvaluationRule::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRectangleStack;

      protected static string|null $navigationLabel =
      'Evaluation Rules';
      protected static string|\UnitEnum|null $navigationGroup =
      'Admission Workflow';
      protected static ?int $navigationSort = 6;

      protected static ?string $recordTitleAttribute =
        'field_name';

    /*
     * ADMIN ONLY
     */
    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole('Admin') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole('Admin') ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasRole('Admin') ?? false;
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->hasRole('Admin') ?? false;
    }

    /*
     * FORM
     */
    public static function form(Schema $schema): Schema
    {
        return GeneralEvaluationRuleForm::configure($schema);
    }

    /*
     * TABLE
     */
    public static function table(Table $table): Table
    {
        return GeneralEvaluationRulesTable::configure($table);
    }

    /*
     * RELATIONS
     */
    public static function getRelations(): array
    {
        return [];
    }

    /*
     * PAGES
     */
    public static function getPages(): array
    {
        return [

            'index' =>
                ListGeneralEvaluationRules::route('/'),

            'create' =>
                CreateGeneralEvaluationRule::route('/create'),

            'edit' =>
                EditGeneralEvaluationRule::route('/{record}/edit'),
        ];
    }
}
