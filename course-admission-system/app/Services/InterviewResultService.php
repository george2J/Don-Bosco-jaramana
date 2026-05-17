<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Interview;

class InterviewResultService
{
    public function finalize(Interview $interview): void
    {
        $application = $interview->application;

        if (! $application) {
            return;
        }

        // نحسب السكور
        $score = $this->calculateScore($interview);

        // توصية فقط (NOT FINAL DECISION)
        $recommendedStatus = $this->decideStatus($score);

        // ❗ مهم: لا نغيّر الحالة إذا في AdmissionDecision
        if ($application->admissionDecision) {
            return;
        }

        // فقط update كـ recommendation status
        $application->update([
            'status' => $recommendedStatus,
        ]);
    }

    private function calculateScore(Interview $interview): float
    {
        $scores = $interview->answers->pluck('score')->filter();

        return $scores->count()
            ? round($scores->avg(), 2)
            : 0;
    }

    private function decideStatus(float $score): ApplicationStatus
    {
        return match (true) {
            $score >= 80 => ApplicationStatus::ACCEPTED,
            $score >= 50 => ApplicationStatus::WAITING_LIST,
            default => ApplicationStatus::REJECTED,
        };
    }
}
