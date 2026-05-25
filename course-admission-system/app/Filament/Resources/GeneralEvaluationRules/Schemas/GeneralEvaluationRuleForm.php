<?php

namespace App\Filament\Resources\GeneralEvaluationRules\Schemas;

use App\Models\Course;
use App\Models\GeneralEvaluationRule;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GeneralEvaluationRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Rule Information')
                    ->columns(2)
                    ->schema([

                        /*
                         * COURSE
                         */
                        Select::make('course_id')
                            ->label('Course')
                            ->options(
                                Course::pluck('name', 'id')
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        /*
                         * FIELD NAME
                         */
                        Select::make('field_name')
                            ->label('Field Name')
                            ->options([
                                'age' => 'Age',
                                'city' => 'City',
                                'education' => 'Education',
                            ])
                            ->required()
                            ->reactive(),

                        /*
                         * CONDITION TYPE
                         */
                        Select::make('condition_type')
                            ->label('Condition Type')
                            ->options([
                                'equals' => 'Equals',
                                'contains' => 'Contains',
                                'between' => 'Between',
                            ])
                            ->required()
                            ->reactive(),

                        /*
                         * CONDITION VALUE
                         */
                        TextInput::make('condition_value')
                            ->label('Condition Value')
                            ->placeholder(fn ($get) =>

                                $get('condition_type') === 'between'
                                    ? 'Example: 18-25'
                                    : 'Example: Damascus'
                            )
                            ->helperText(
                                'For "between", use format like: 18-25'
                            )
                            ->required()
                            ->rules([

                                fn ($get, $record) => function (
                                    string $attribute,
                                    $value,
                                    \Closure $fail
                                ) use ($get, $record) {

                                    $fieldName = $get('field_name');
                                    $conditionType = $get('condition_type');
                                    $courseId = $get('course_id');

                                    /*
                                     * PREVENT DUPLICATES
                                     */
                                    $exists = GeneralEvaluationRule::query()
                                        ->where('course_id', $courseId)
                                        ->where('field_name', $fieldName)
                                        ->where('condition_type', $conditionType)
                                        ->where('condition_value', $value)
                                        ->when(
                                            $record,
                                            fn ($query) =>
                                                $query->where('id', '!=', $record->id)
                                        )
                                        ->exists();

                                    if ($exists) {

                                        $fail(
                                            'This rule already exists.'
                                        );

                                        return;
                                    }

                                    /*
                                     * CHECK BETWEEN VALIDATION
                                     */
                                    if (
                                        $conditionType === 'between'
                                        && $fieldName === 'age'
                                    ) {

                                        $parts = explode('-', $value);

                                        if (count($parts) !== 2) {

                                            $fail(
                                                'Use format like: 18-25'
                                            );

                                            return;
                                        }

                                        $min = (int) trim($parts[0]);
                                        $max = (int) trim($parts[1]);

                                        if ($min >= $max) {

                                            $fail(
                                                'Minimum age must be less than maximum age.'
                                            );

                                            return;
                                        }

                                        /*
                                         * PREVENT OVERLAPPING
                                         */
                                        $rules = GeneralEvaluationRule::query()
                                            ->where('course_id', $courseId)
                                            ->where('field_name', 'age')
                                            ->where('condition_type', 'between')
                                            ->when(
                                                $record,
                                                fn ($query) =>
                                                    $query->where('id', '!=', $record->id)
                                            )
                                            ->get();

                                        foreach ($rules as $rule) {

                                            $existing = explode(
                                                '-',
                                                $rule->condition_value
                                            );

                                            if (count($existing) !== 2) {
                                                continue;
                                            }

                                            $existingMin = (int) trim($existing[0]);
                                            $existingMax = (int) trim($existing[1]);

                                            if (
                                                $min <= $existingMax
                                                && $max >= $existingMin
                                            ) {

                                                $fail(
                                                    "This range overlaps with existing rule ({$rule->condition_value})."
                                                );

                                                return;
                                            }
                                        }
                                    }
                                },
                            ]),

                        /*
                         * POINTS
                         */
                        TextInput::make('points')
                            ->label('Points')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(40)
                            ->required(),

                        /*
                         * ACTIVE
                         */
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),

                    ]),
            ]);
    }
}
