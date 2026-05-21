<?php
namespace App\Enums;

enum ApplicationStatus: string
{
    case NEW = 'new';
    case UNDER_REVIEW = 'under_review';
    case ELIGIBLE_FOR_INTERVIEW = 'eligible_for_interview';
    case CONTACTED = 'contacted';
    case INTERVIEW_SCHEDULED = 'interview_scheduled';
    case INTERVIEW_COMPLETED = 'interview_completed';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case WAITING_LIST = 'waiting_list';
    case CANCELLED = 'cancelled';

    public function requiresInterview(): bool
    {
        return $this === self::INTERVIEW_SCHEDULED;
    }
}
?>
