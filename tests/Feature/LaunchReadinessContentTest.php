<?php

namespace Tests\Feature;

use App\Models\FreeResource;
use App\Models\AiTool;
use App\Models\Course;
use App\Models\MembershipPlan;
use App\Models\Page;
use App\Models\Package;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\TemplateItem;
use App\Models\Testimonial;
use Database\Seeders\AgencyContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaunchReadinessContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_launch_seed_data_creates_public_resources_products_and_legal_pages(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $resourcePreviews = [
            'school-admissions-campaign-checklist' => 'images/resources/school-admissions-campaign-checklist-cover.webp',
            'brand-audit-checklist' => 'images/resources/brand-audit-checklist-cover.webp',
            'website-mistakes-checklist' => 'images/resources/website-mistakes-checklist-cover.webp',
        ];

        foreach ($resourcePreviews as $slug => $previewImage) {
            $this->assertDatabaseHas(FreeResource::class, [
                'slug' => $slug,
                'is_published' => true,
                'preview_image' => $previewImage,
            ]);
        }

        $productPreviews = [
            'school-admissions-canva-template-kit' => 'images/products/school-admissions-canva-template-kit-cover.webp',
            '30-day-school-content-calendar' => 'images/products/30-day-school-content-calendar-cover.webp',
            'business-launch-social-media-kit' => 'images/products/business-launch-social-media-kit-cover.webp',
        ];

        foreach ($productPreviews as $slug => $previewImage) {
            $this->assertDatabaseHas(Product::class, [
                'slug' => $slug,
                'is_published' => true,
                'preview_image' => $previewImage,
            ]);
        }

        $this->assertSame(
            ['images/products/gallery/school-admissions-canva-template-kit-gallery.webp'],
            Product::where('slug', 'school-admissions-canva-template-kit')->firstOrFail()->gallery
        );

        foreach (['about', 'privacy-policy', 'terms', 'refund-policy'] as $slug) {
            $this->assertDatabaseHas(Page::class, [
                'slug' => $slug,
                'status' => 'published',
            ]);

            $this->get('/'.$slug)->assertOk();
        }

        $this->assertDatabaseHas(Post::class, [
            'slug' => 'how-schools-can-increase-admission-enquiries',
            'status' => 'published',
            'featured_image' => 'images/blog/school-admission-enquiries-featured.webp',
        ]);

        $this->assertDatabaseHas(Service::class, [
            'slug' => 'brand-identity-system',
            'is_published' => true,
            'featured_image' => 'images/services/brand-identity-system-featured.webp',
        ]);

        $this->assertDatabaseHas(Package::class, [
            'slug' => 'website-launch-kit',
            'is_published' => true,
            'featured_image' => 'images/packages/website-launch-kit-featured.webp',
        ]);
    }

    public function test_homepage_uses_launch_ctas_and_dynamic_resources_products(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee(route('book-call.create'), false)
            ->assertSee(route('case-studies.index'), false)
            ->assertSee('School Admissions Campaign Checklist')
            ->assertSee('images/resources/school-admissions-campaign-checklist-cover.webp')
            ->assertSee('School Admissions Canva Template Kit')
            ->assertSee('images/products/school-admissions-canva-template-kit-cover.webp');
    }

    public function test_homepage_hides_testimonials_until_two_are_published(): void
    {
        $this->seed(AgencyContentSeeder::class);

        Testimonial::create([
            'name' => 'One Client',
            'organization' => 'One Organization',
            'quote' => 'Helpful and structured.',
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('What clients appreciate most.');
    }

    public function test_blog_index_renders_featured_article_images(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('How Schools Can Increase Admission Enquiries')
            ->assertSee('images/blog/school-admission-enquiries-featured.webp');
    }

    public function test_services_render_featured_service_images(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $this->get('/services')
            ->assertOk()
            ->assertSee('Brand Identity System')
            ->assertSee('images/services/brand-identity-system-featured.webp');

        $this->get('/services/brand-identity-system')
            ->assertOk()
            ->assertSee('images/services/brand-identity-system-featured.webp');
    }

    public function test_packages_render_featured_package_images(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $this->get('/packages')
            ->assertOk()
            ->assertSee('Website Launch Kit')
            ->assertSee('images/packages/website-launch-kit-featured.webp');

        $this->get('/packages/website-launch-kit')
            ->assertOk()
            ->assertSee('images/packages/website-launch-kit-featured.webp');
    }

    public function test_product_detail_renders_preview_and_gallery_images(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $this->get('/shop/school-admissions-canva-template-kit')
            ->assertOk()
            ->assertSee('images/products/school-admissions-canva-template-kit-cover.webp')
            ->assertSee('images/products/gallery/school-admissions-canva-template-kit-gallery.webp');
    }

    public function test_case_studies_index_uses_honest_empty_state_without_published_case_studies(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $this->get('/case-studies')
            ->assertOk()
            ->assertSee('Proof coming soon')
            ->assertSee('We do not publish invented client stories')
            ->assertDontSee('School Campaign Visual System')
            ->assertDontSee('Small Business Launch Identity');
    }

    public function test_phase_two_seed_data_creates_member_templates_courses_and_ai_tools(): void
    {
        $this->seed(AgencyContentSeeder::class);

        $this->assertDatabaseHas(MembershipPlan::class, [
            'slug' => 'growth-member',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas(AiTool::class, [
            'slug' => 'brand-brief-generator',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas(AiTool::class, [
            'slug' => 'school-campaign-planner',
            'requires_membership' => true,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas(TemplateItem::class, [
            'slug' => 'school-open-day-promotion-kit',
            'access_type' => 'member',
            'is_published' => true,
        ]);

        $this->assertDatabaseHas(Course::class, [
            'slug' => 'template-customization-workshop',
            'access_type' => 'member',
            'is_published' => true,
        ]);

        $this->get('/templates')
            ->assertOk()
            ->assertSee('School Open Day Promotion Kit');

        $this->get('/courses')
            ->assertOk()
            ->assertSee('School Admissions Campaign Foundations')
            ->assertSee('Template Customization Workshop');
    }
}
