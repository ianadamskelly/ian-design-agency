<?php

namespace App\Providers;

use App\Models\BlogCategory;
use App\Models\AiTool;
use App\Models\AiToolRun;
use App\Models\CallAvailability;
use App\Models\CallBooking;
use App\Models\CaseStudy;
use App\Models\Customer;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseLesson;
use App\Models\CourseLessonProgress;
use App\Models\CourseModule;
use App\Models\Faq;
use App\Models\FormSubmission;
use App\Models\FreeResource;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\MediaItem;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\NewsletterSubscription;
use App\Models\Order;
use App\Models\OrderActivity;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\ReferralEvent;
use App\Models\ReferralProfile;
use App\Models\ReferralReward;
use App\Models\Setting;
use App\Models\Service;
use App\Models\TemplateCategory;
use App\Models\TemplateItem;
use App\Models\Testimonial;
use App\Models\User;
use App\Observers\OrderObserver;
use App\Policies\ContentPolicy;
use App\Policies\CrmPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ReadOnlyCrmPolicy;
use App\Policies\SystemPolicy;
use App\Policies\UserPolicy;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Order::observe(OrderObserver::class);

        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });
    }

    private function registerPolicies(): void
    {
        foreach ([Service::class, Package::class, CaseStudy::class, Post::class, BlogCategory::class, Page::class, Faq::class, Testimonial::class, FreeResource::class, Product::class, ProductCategory::class, MediaItem::class, NewsletterSubscription::class, TemplateCategory::class, TemplateItem::class, Course::class, CourseModule::class, CourseLesson::class, AiTool::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        foreach ([Lead::class, LeadNote::class, Customer::class, Project::class, CallAvailability::class, CallBooking::class, Membership::class, MembershipPlan::class, CourseEnrollment::class, CourseLessonProgress::class, ReferralProfile::class, ReferralEvent::class, ReferralReward::class, AiToolRun::class] as $model) {
            Gate::policy($model, CrmPolicy::class);
        }

        Gate::policy(FormSubmission::class, ReadOnlyCrmPolicy::class);
        Gate::policy(OrderActivity::class, ReadOnlyCrmPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Setting::class, SystemPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
