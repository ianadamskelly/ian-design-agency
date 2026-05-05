<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\AgencyContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterAndAdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_uses_backend_contact_settings(): void
    {
        Setting::updateOrCreate(['key' => 'site.email'], ['value' => 'hello@agency.test', 'group' => 'site']);
        Setting::updateOrCreate(['key' => 'site.phone'], ['value' => '+254 700 123 456', 'group' => 'site']);
        Setting::updateOrCreate(['key' => 'site.whatsapp'], ['value' => '+254 700 123 456', 'group' => 'site']);
        Setting::updateOrCreate(['key' => 'site.service_area'], ['value' => 'Serving clients in Nairobi and beyond.', 'group' => 'site']);

        $this->get('/')
            ->assertOk()
            ->assertSee('mailto:hello@agency.test', false)
            ->assertSee('tel:+254700123456', false)
            ->assertSee('https://wa.me/254700123456', false)
            ->assertSee('Serving clients in Nairobi and beyond.');
    }

    public function test_content_seeder_does_not_overwrite_existing_contact_settings(): void
    {
        Setting::updateOrCreate(['key' => 'site.email'], ['value' => 'owner@agency.test', 'group' => 'site']);
        Setting::updateOrCreate(['key' => 'site.phone'], ['value' => '+254 711 222 333', 'group' => 'site']);
        Setting::updateOrCreate(['key' => 'site.whatsapp'], ['value' => '+254 722 333 444', 'group' => 'site']);

        $this->seed(AgencyContentSeeder::class);

        $this->assertSame('owner@agency.test', Setting::string('site.email'));
        $this->assertSame('+254 711 222 333', Setting::string('site.phone'));
        $this->assertSame('+254 722 333 444', Setting::string('site.whatsapp'));
    }

    public function test_admin_login_uses_branded_copy(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Welcome back')
            ->assertSee('Ian Design Agency Admin')
            ->assertSee('Sign in to dashboard');
    }

    public function test_portal_customer_is_redirected_from_admin_to_admin_login(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->get('/admin')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}
