<?php

namespace App\Filament\Resources\InterviewQuestions;

use App\Models\InterviewQuestion;
use BackedEnum;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

use App\Filament\Resources\InterviewQuestions\Pages\CreateInterviewQuestion;
use App\Filament\Resources\InterviewQuestions\Pages\EditInterviewQuestion;
use App\Filament\Resources\InterviewQuestions\Pages\ListInterviewQuestions;
use App\Filament\Resources\InterviewQuestions\Pages\ViewInterviewQuestion;

use App\Filament\Resources\InterviewQuestions\Schemas\InterviewQuestionForm;
use App\Filament\Resources\InterviewQuestions\Schemas\InterviewQuestionInfolist;
use App\Filament\Resources\InterviewQuestions\Tables\InterviewQuestionsTable;

class InterviewQuestionResource extends Resource
{
    protected static ?string $model = InterviewQuestion::class;

    protected static string|BackedEnum|null $navigationIcon =
        'heroicon-o-question-mark-circle';

    protected static ?string $recordTitleAttribute = 'question';

    protected static string|\UnitEnum|null $navigationGroup =
        'Interview Management';

    protected static ?int $navigationSort = 4;


    /* ---------------- Permissions ---------------- */

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('create interviews');
    }

    public static function canView($record): bool
    {
        return auth()->user()?->can('create interviews');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('create interviews');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('create interviews');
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
        return InterviewQuestionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InterviewQuestionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InterviewQuestionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInterviewQuestions::route('/'),
            'create' => CreateInterviewQuestion::route('/create'),
            'view' => ViewInterviewQuestion::route('/{record}'),
            'edit' => EditInterviewQuestion::route('/{record}/edit'),
        ];
    }
}
