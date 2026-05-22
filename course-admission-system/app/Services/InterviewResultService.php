<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Interview;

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
}
