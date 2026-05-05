<?php

namespace App\Support;

use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\Customer;
use App\Models\User;

class CourseAccess
{
    public static function canView(?User $user, Course $course): bool
    {
        if (! $course->is_published) {
            return false;
        }

        if ($course->access_type === 'public') {
            return true;
        }

        if (! $user) {
            return false;
        }

        $customer = $user->portalCustomer();

        return match ($course->access_type) {
            'member' => $customer->hasActiveMembership(),
            'purchased' => $course->related_product_id
                ? $customer->hasPurchasedProduct($course->related_product_id)
                : false,
            default => false,
        };
    }

    public static function canViewLesson(?User $user, CourseLesson $lesson): bool
    {
        if (! $lesson->is_published || ! $lesson->module?->is_published) {
            return false;
        }

        if ($lesson->is_preview) {
            return true;
        }

        return self::canView($user, $lesson->module->course);
    }

    public static function labelFor(?User $user, Course $course): string
    {
        if (self::canView($user, $course)) {
            return 'Start course';
        }

        return match ($course->access_type) {
            'member' => 'Member only',
            'purchased' => 'Purchase required',
            default => 'Unavailable',
        };
    }
}
