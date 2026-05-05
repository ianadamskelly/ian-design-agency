<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'organization_name', 'user_id', 'referred_by_referral_profile_id'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function activeMemberships()
    {
        return $this->hasMany(Membership::class)->active();
    }

    public function hasActiveMembership(): bool
    {
        return $this->activeMemberships()->exists();
    }

    public function hasPurchasedProduct(int $productId): bool
    {
        return $this->orders()
            ->where('payment_status', 'paid')
            ->whereHas('items', fn ($query) => $query->where('product_id', $productId))
            ->exists();
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function referralProfile()
    {
        return $this->hasOne(ReferralProfile::class);
    }

    public function referredBy()
    {
        return $this->belongsTo(ReferralProfile::class, 'referred_by_referral_profile_id');
    }

    public function referralRewards()
    {
        return $this->hasMany(ReferralReward::class, 'beneficiary_customer_id');
    }

    public function aiToolRuns()
    {
        return $this->hasMany(AiToolRun::class);
    }

    public function courseEnrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function lessonProgress()
    {
        return $this->hasMany(CourseLessonProgress::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
