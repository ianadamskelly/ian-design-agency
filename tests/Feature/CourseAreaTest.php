<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CourseModule;
use App\Models\Customer;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseAreaTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_course_and_preview_lesson_can_be_viewed_by_guest(): void
    {
        [$course, $lesson] = $this->courseWithLesson(['access_type' => 'public'], ['is_preview' => true]);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee($course->title);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee($lesson->title);

        $this->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee($lesson->title);
    }

    public function test_member_course_requires_active_membership(): void
    {
        [$course, $lesson] = $this->courseWithLesson(['access_type' => 'member']);

        $this->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertForbidden();

        [$user, $customer] = $this->portalCustomer('member-course@example.test');
        $plan = MembershipPlan::create([
            'name' => 'Learning Membership',
            'slug' => 'learning-membership',
            'is_active' => true,
        ]);

        Membership::create([
            'customer_id' => $customer->id,
            'membership_plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
        ]);

        $this->actingAs($user)
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertOk();
    }

    public function test_purchased_course_requires_paid_related_product_order(): void
    {
        [$user, $customer] = $this->portalCustomer('course-buyer@example.test');

        $product = Product::create([
            'title' => 'Course Product',
            'slug' => 'course-product',
            'short_description' => 'Course access.',
            'price' => 50,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        [$course, $lesson] = $this->courseWithLesson([
            'access_type' => 'purchased',
            'related_product_id' => $product->id,
        ]);

        $this->actingAs($user)
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertRedirect(route('checkout.show', $product));

        $this->actingAs($user)
            ->get(route('courses.show', $course))
            ->assertRedirect(route('checkout.show', $product));

        $order = Order::create([
            'order_number' => 'IDA-COURSE-001',
            'customer_id' => $customer->id,
            'subtotal' => 50,
            'total' => 50,
            'currency' => 'USD',
            'payment_status' => 'paid',
            'fulfillment_status' => 'fulfilled',
            'paid_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'title' => $product->title,
            'quantity' => 1,
            'unit_price' => 50,
            'total' => 50,
        ]);

        $this->actingAs($user)
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertOk();
    }

    public function test_logged_in_customer_can_mark_lesson_complete(): void
    {
        [$user, $customer] = $this->portalCustomer('progress@example.test');
        [$course, $lesson] = $this->courseWithLesson(['access_type' => 'public']);

        $this->actingAs($user)
            ->post(route('courses.lessons.complete', [$course, $lesson]))
            ->assertRedirect();

        $this->assertDatabaseHas('course_lesson_progress', [
            'customer_id' => $customer->id,
            'course_lesson_id' => $lesson->id,
            'is_completed' => true,
        ]);

        $this->assertDatabaseHas('course_enrollments', [
            'customer_id' => $customer->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
    }

    public function test_lesson_file_download_obeys_course_access(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('courses/lessons/file.pdf', 'Course file');

        [$course, $lesson] = $this->courseWithLesson(
            ['access_type' => 'member'],
            ['file_path' => 'courses/lessons/file.pdf', 'file_name' => 'file.pdf']
        );

        $this->get(route('courses.lessons.file', [$course, $lesson]))
            ->assertForbidden();

        [$user, $customer] = $this->portalCustomer('file-member@example.test');
        $plan = MembershipPlan::create([
            'name' => 'File Membership',
            'slug' => 'file-membership',
            'is_active' => true,
        ]);

        Membership::create([
            'customer_id' => $customer->id,
            'membership_plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('courses.lessons.file', [$course, $lesson]))
            ->assertOk();
    }

    private function courseWithLesson(array $courseAttributes = [], array $lessonAttributes = []): array
    {
        $course = Course::create(array_merge([
            'title' => 'School Marketing Course',
            'slug' => 'school-marketing-course',
            'short_description' => 'A practical course.',
            'access_type' => 'public',
            'is_published' => true,
        ], $courseAttributes));

        $module = CourseModule::create([
            'course_id' => $course->id,
            'title' => 'Getting Started',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $lesson = CourseLesson::create(array_merge([
            'course_module_id' => $module->id,
            'title' => 'Plan the Campaign',
            'summary' => 'Plan your campaign.',
            'content' => '<p>Lesson content.</p>',
            'sort_order' => 1,
            'is_published' => true,
        ], $lessonAttributes));

        return [$course, $lesson];
    }

    private function portalCustomer(string $email): array
    {
        $user = User::factory()->create([
            'email' => $email,
            'role' => 'customer',
            'is_active' => true,
        ]);

        $customer = Customer::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $email,
        ]);

        return [$user, $customer];
    }
}
