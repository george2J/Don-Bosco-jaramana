<?php

namespace App\Filament\Resources\Courses;

use App\Models\Course;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Courses\Schemas\CourseForm;
use App\Filament\Resources\Courses\Schemas\CourseInfolist;
use App\Filament\Resources\Courses\Tables\CoursesTable;
use App\Filament\Resources\Courses\Pages\ListCourses;
use App\Filament\Resources\Courses\Pages\CreateCourse;
use App\Filament\Resources\Courses\Pages\EditCourse;
use App\Filament\Resources\Courses\Pages\ViewCourse;
class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|\UnitEnum|null $navigationGroup =
        'Course Management';

    protected static ?int $navigationSort = 1;

    /* ---------------- Permissions ---------------- */

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(['Admin', 'Admission Officer']);
    }

    public static function canView($record): bool
    {
        return auth()->user()?->hasAnyRole(['Admin', 'Admission Officer']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole('Admin');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasRole('Admin');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->hasRole('Admin');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->hasRole('Admin');
    }

    /* ---------------- Core ---------------- */

    public static function form(Schema $schema): Schema
    {
        return CourseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CourseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoursesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\Courses\RelationManagers\RegistrationFieldsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCourses::route('/'),
            'create' => CreateCourse::route('/create'),
            'view' => ViewCourse::route('/{record}'),
            'edit' => EditCourse::route('/{record}/edit'),
        ];
    }
}
