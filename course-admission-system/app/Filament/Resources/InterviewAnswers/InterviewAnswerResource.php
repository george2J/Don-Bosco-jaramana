<?php

namespace App\Filament\Resources\InterviewAnswers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\InterviewAnswer;
use BackedEnum;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

use App\Filament\Resources\InterviewAnswers\Pages\CreateInterviewAnswer;
use App\Filament\Resources\InterviewAnswers\Pages\EditInterviewAnswer;
use App\Filament\Resources\InterviewAnswers\Pages\ListInterviewAnswers;
use App\Filament\Resources\InterviewAnswers\Pages\ViewInterviewAnswer;

use App\Filament\Resources\InterviewAnswers\Schemas\InterviewAnswerForm;
use App\Filament\Resources\InterviewAnswers\Schemas\InterviewAnswerInfolist;
use App\Filament\Resources\InterviewAnswers\Tables\InterviewAnswersTable;

class InterviewAnswerResource extends Resource
{
    protected static ?string $model = InterviewAnswer::class;

    protected static string|BackedEnum|null $navigationIcon =
        'heroicon-o-clipboard-document-check';

    protected static ?string $recordTitleAttribute = 'answer';

    protected static string|\UnitEnum|null $navigationGroup =
        'Interview Management';

    protected static ?int $navigationSort = 5;


    /* ---------------- Permissions ---------------- */

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('view interview answers')?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('view interview answers')?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('create interview answers')?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('update interview answers')?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('delete interview answers')?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('delete interview answers')?? false;
    }


    /* ---------------- Core ---------------- */

    public static function form(Schema $schema): Schema
    {
        return InterviewAnswerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InterviewAnswerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InterviewAnswersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInterviewAnswers::route('/'),
            'create' => CreateInterviewAnswer::route('/create'),
            'view' => ViewInterviewAnswer::route('/{record}'),
            'edit' => EditInterviewAnswer::route('/{record}/edit'),
        ];
    }
    public static function getEloquentQuery(): Builder
    {
      $query = parent::getEloquentQuery()

        ->selectRaw('
            MIN(id) as id,
            interview_id,
            COUNT(*) as answers_count
        ')

        ->groupBy('interview_id')

        ->with([
            'interview.application.course',
            'interview.application',
            'interview.interviewer',
        ]);

     $user = auth()->user();

     if ($user?->hasRole('Interviewer')) {

        $query->whereHas(
            'interview',
            fn ($q) =>
                $q->where(
                    'interviewer_id',
                    $user->id
                )
        );
    }

    return $query;
 }
}
