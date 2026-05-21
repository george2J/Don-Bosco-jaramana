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
     * عند إنهاء مقابلة
     */
    public function finalize(Interview $interview): void
    {
        // ❗ فقط إذا المقابلة مكتملة
        if ($interview->status !== 'completed') {
            return;
        }

        $application = $interview->application;

        if (! $application || $application->admissionDecision) {
            return;
        }

        // 🔍 هل في مقابلات لسا ما خلصت؟
        $hasPending = $application->interviews()
            ->where('status', '!=', 'completed')
            ->exists();

        if ($hasPending) {
            $application->update([
                'status' => ApplicationStatus::INTERVIEW_SCHEDULED,
            ]);
            return;
        }

        // ✅ كل المقابلات خلصت
        $application->update([
            'status' => ApplicationStatus::INTERVIEW_COMPLETED,
        ]);

        // 🎯 نحسب السكور (اختياري - للتوصية فقط)
        $score = $this->calculateScore($application);

        $recommendedStatus = $this->decideStatus($score);

        // ❗ حاليا ما منطبق القرار (بس جاهز للمستقبل)
        // ممكن تخزنه لاحقاً أو تستخدمه بالـ AdmissionDecision
    }

    /**
     * حساب متوسط السكور لكل المقابلات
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
     * تحديد التوصية بناء على السكور
     */
    private function decideStatus(float $score): ApplicationStatus
    {
        return match (true) {
            $score >= 80 => ApplicationStatus::ACCEPTED,
            $score >= 50 => ApplicationStatus::WAITING_LIST,
            default => ApplicationStatus::REJECTED,
        };
    }
}
