<?php

namespace App\Filament\Resources\Interviews;

use App\Models\Interview;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Model;

use App\Filament\Resources\Interviews\Pages\CreateInterview;
use App\Filament\Resources\Interviews\Pages\EditInterview;
use App\Filament\Resources\Interviews\Pages\ListInterviews;

use App\Filament\Resources\Interviews\Schemas\InterviewForm;
use App\Filament\Resources\Interviews\Schemas\InterviewInfolist;
use App\Filament\Resources\Interviews\Tables\InterviewsTable;

class InterviewResource extends Resource
{
    protected static ?string $model = Interview::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $recordTitleAttribute = 'interview_label';

    protected static string|\UnitEnum|null $navigationGroup = 'Interview Management';

    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('view interviews') ?? false;
    }

    public static function canView(Model $record): bool
    {
        $user = auth()->user();

        return $user?->hasRole('Admin')
            || $user?->hasRole('Admission Officer')
            || $record->interviewer_id === $user?->id;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('create interviews') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        return $user?->hasRole('Admin')
            || $user?->hasRole('Admission Officer')
            || $record->interviewer_id === $user?->id;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasRole('Admin') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->hasRole('Admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return InterviewForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InterviewInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InterviewsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\Interviews\RelationManagers\AnswersRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['application', 'interviewer', 'answers.question'])
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
            $user = auth()->user();
            if ($user?->hasRole('interviewer')){
                $query->where('interviewer_id', $user->id);
            }
            return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInterviews::route('/'),
            'create' => CreateInterview::route('/create'),
            'edit' => EditInterview::route('/{record}'),
        ];
    }
}
