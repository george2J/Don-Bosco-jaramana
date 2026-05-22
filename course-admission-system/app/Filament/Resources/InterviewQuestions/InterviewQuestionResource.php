<?php

namespace App\Filament\Resources\InterviewQuestions;

use App\Models\InterviewQuestion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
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
        return auth()->user()?->can('view interview questions');
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('view interview questions');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('create interview questions');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('update interview questions');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('delete interview questions');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('delete interview questions');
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
    public static function getEloquentQuery(): Builder
    {
      return parent::getEloquentQuery()
        ->select([
            'course_id',
            DB::raw('MIN(id) as id'),
            DB::raw('COUNT(*) as questions_count'),
        ])
        ->groupBy('course_id')
        ->with('course');
     }
}
