<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_submit_portal_feedback_for_their_project(): void
    {
        [$user, $customer] = $this->portalCustomer('client@example.test');

        $project = Project::create([
            'customer_id' => $customer->id,
            'title' => 'Brand Refresh',
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->post(route('portal.testimonials.store'), [
                'project_id' => $project->id,
                'rating' => 5,
                'quote' => 'The process was clear, organized, and genuinely useful for our team.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('testimonials', [
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'rating' => 5,
            'source_type' => 'portal',
            'status' => 'visible',
            'is_published' => false,
        ]);

        $this->actingAs($user)
            ->get(route('portal.dashboard'))
            ->assertOk()
            ->assertSee('The process was clear, organized, and genuinely useful');
    }

    public function test_client_cannot_submit_portal_feedback_for_another_customer_project(): void
    {
        [$user] = $this->portalCustomer('client@example.test');
        [, $otherCustomer] = $this->portalCustomer('other@example.test');

        $project = Project::create([
            'customer_id' => $otherCustomer->id,
            'title' => 'Private Project',
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->post(route('portal.testimonials.store'), [
                'project_id' => $project->id,
                'rating' => 5,
                'quote' => 'Trying to review a project that is not mine.',
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('testimonials', 0);
    }

    public function test_product_review_appears_on_product_page_and_can_be_hidden(): void
    {
        [$user, $customer] = $this->portalCustomer('buyer@example.test');

        $product = Product::create([
            'title' => 'Admissions Template',
            'slug' => 'admissions-template',
            'short_description' => 'Useful admissions templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->post(route('products.reviews.store', $product), [
                'rating' => 4,
                'quote' => 'The template helped us organize our campaign assets quickly.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('testimonials', [
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'source_type' => 'product',
            'status' => 'visible',
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('The template helped us organize');

        Testimonial::first()->update(['status' => 'hidden']);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertDontSee('The template helped us organize');
    }

    public function test_homepage_only_uses_admin_published_testimonials(): void
    {
        [$user] = $this->portalCustomer('buyer@example.test');

        $product = Product::create([
            'title' => 'Website Template',
            'slug' => 'website-template',
            'short_description' => 'Useful website templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->post(route('products.reviews.store', $product), [
                'rating' => 5,
                'quote' => 'This should stay off the homepage until admin publishes it.',
            ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('This should stay off the homepage');

        Testimonial::first()->update([
            'is_published' => true,
            'is_featured' => true,
        ]);

        Testimonial::create([
            'name' => 'Second Client',
            'quote' => 'A second published testimonial for the homepage section.',
            'rating' => 5,
            'status' => 'visible',
            'is_published' => true,
            'is_featured' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('This should stay off the homepage until admin publishes it.');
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
            'organization_name' => 'Client Studio',
        ]);

        return [$user, $customer];
    }
}
