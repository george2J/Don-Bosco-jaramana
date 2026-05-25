<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Interview;
use App\Models\CourseApplication;
use App\Models\GeneralEvaluationRule;
class InterviewResultService
{
    /**
     * عند إنشاء مقابلة
     */
    public function onInterviewCreated(Interview $interview): void
    {
        $application = $interview->application;

        if (! $application || $application->admissionDecision) {
            return;
        }

        $application->update([
            'status' => ApplicationStatus::INTERVIEW_SCHEDULED,
        ]);
    }

    /**
     * عند إنهاء المقابلة
     */
    public function finalize(Interview $interview): void
    {
        // 🔄 تحديث البيانات من DB
        $interview->refresh();

        $application = $interview->application;

        // ❌ إذا لا يوجد application أو يوجد قرار نهائي
        if (! $application || $application->admissionDecision) {
            return;
        }

        $application->refresh();

        // 🔍 هل يوجد مقابلات غير مكتملة؟
        $hasPending = $application->interviews()
            ->where('status', '!=', 'completed')
            ->exists();

        // ⏳ يوجد مقابلات لم تنتهِ بعد
        if ($hasPending) {

            $application->update([
                'status' => ApplicationStatus::INTERVIEW_SCHEDULED,
            ]);

            return;
        }

        // ✅ كل المقابلات اكتملت
        $application->update([
            'status' => ApplicationStatus::INTERVIEW_COMPLETED,
        ]);

        // 🎯 حساب متوسط السكور
        $score = $this->calculateScore($application);

        // 📌 توصية مستقبلية
        $recommendedStatus = $this->decideStatus($score);
    }

    /**
     * حساب متوسط السكور
     */
    private function calculateScore($application): float
    {
        $scores = $application->interviews
            ->flatMap(fn ($interview) => $interview->answers)
            ->pluck('score')
            ->filter();

        return $scores->count()
            ? round($scores->avg(), 2)
            : 0;
    }

    /**
     * اقتراح القرار النهائي
     */
    private function decideStatus(float $score): ApplicationStatus
    {
        return match (true) {

            $score >= 80 =>
                ApplicationStatus::ACCEPTED,

            $score >= 50 =>
                ApplicationStatus::WAITING_LIST,

            default =>
                ApplicationStatus::REJECTED,
        };
    }
    public function calculateInitialScore(CourseApplication $application): int
  {
    $score = 0;

    $rules = GeneralEvaluationRule::query()
        ->where('course_id', $application->course_id)
        ->where('is_active', true)
        ->get();

    foreach ($rules as $rule) {

        $applicationValue = $application->{$rule->field_name};

        if ($this->matchesRule($applicationValue, $rule)) {
            $score += $rule->points;
        }
    }

    $application->update([
        'score' => $score,
    ]);

    return $score;
  }
    private function matchesRule($value, $rule): bool
  {
    switch ($rule->condition_type) {

        case 'equals':

            return $value == $rule->condition_value;

        case 'contains':

            return str_contains(
                strtolower((string) $value),
                strtolower($rule->condition_value)
            );

        case 'between':

            $parts = explode('-', $rule->condition_value);

            if (count($parts) !== 2) {
                return false;
            }

            $min = (int) trim($parts[0]);
            $max = (int) trim($parts[1]);

            return (int) $value >= $min && (int) $value <= $max;

        default:
            return false;
    }
  }
}
