<?php

namespace App\Filament\Resources\InterviewAnswers;

use App\Filament\Resources\InterviewAnswers\Pages\CreateInterviewAnswer;
use App\Filament\Resources\InterviewAnswers\Pages\EditInterviewAnswer;
use App\Filament\Resources\InterviewAnswers\Pages\ListInterviewAnswers;
use App\Filament\Resources\InterviewAnswers\Pages\ViewInterviewAnswer;
use App\Filament\Resources\InterviewAnswers\Schemas\InterviewAnswerForm;
use App\Filament\Resources\InterviewAnswers\Schemas\InterviewAnswerInfolist;
use App\Filament\Resources\InterviewAnswers\Tables\InterviewAnswersTable;
use App\Models\InterviewAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InterviewAnswerResource extends Resource
{
    protected static ?string $model = InterviewAnswer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'answer';
    protected static string|\UnitEnum|null $navigationGroup = 'Interview Management';
    protected static ?int $navigationSort = 5;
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
        return [
            //
        ];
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
}
