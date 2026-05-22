<?php

namespace App\Filament\Resources\CourseApplications;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Model;
use App\Models\CourseApplication;
use BackedEnum;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use App\Filament\Resources\CourseApplications\Pages\CreateCourseApplication;
use App\Filament\Resources\CourseApplications\Pages\EditCourseApplication;
use App\Filament\Resources\CourseApplications\Pages\ListCourseApplications;

use App\Filament\Resources\CourseApplications\Schemas\CourseApplicationForm;
use App\Filament\Resources\CourseApplications\Schemas\CourseApplicationInfolist;
use App\Filament\Resources\CourseApplications\Tables\CourseApplicationsTable;

class CourseApplicationResource extends Resource
{
    protected static ?string $model = CourseApplication::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'full_name';

    protected static string|\UnitEnum|null $navigationGroup =
        'Course Management';

    protected static ?int $navigationSort = 2;

    private static function user()
    {
        return auth()->user();
    }

    public static function canViewAny(): bool
    {
        return self::user()?->can('view applications') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return self::user()?->can('view applications') ?? false;
    }

    public static function canCreate(): bool
    {
        return self::user()?->can('view applications') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return self::user()?->can('change application status') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return self::user()?->hasRole('Admin') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return self::user()?->hasRole('Admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return CourseApplicationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CourseApplicationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CourseApplicationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\CourseApplications\RelationManagers\FieldAnswersRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->with([
                'course',
                'interviews' => fn ($query) => $query->withTrashed(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCourseApplications::route('/'),
            'create' => CreateCourseApplication::route('/create'),
            'edit' => EditCourseApplication::route('/{record}'),
        ];
    }
}
