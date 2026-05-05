<?php

namespace Tests\Feature;

use App\Mail\AdminLeadReceived;
use App\Mail\ResourceDownloadRequested;
use App\Models\FreeResource;
use App\Models\ResourceDownload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResourceDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_resource_request_creates_tokenized_delivery_and_downloads_file(): void
    {
        Mail::fake();
        Storage::fake('local');
        Storage::disk('local')->put('resources/brand-audit.pdf', 'Resource content');

        $resource = FreeResource::create([
            'title' => 'Brand Audit Checklist',
            'slug' => 'brand-audit-checklist',
            'description' => 'Audit your brand.',
            'resource_type' => 'checklist',
            'file_path' => 'resources/brand-audit.pdf',
            'is_published' => true,
        ]);

        $response = $this->post(route('resources.download', $resource), [
            'name' => 'Resource Lead',
            'email' => 'resource-lead@example.test',
            'phone' => '123456',
        ]);

        $download = ResourceDownload::firstOrFail();

        $response->assertRedirect(route('resources.delivery', $download));

        $this->assertNotNull($download->token);

        Mail::assertQueued(AdminLeadReceived::class);
        Mail::assertQueued(ResourceDownloadRequested::class, function (ResourceDownloadRequested $mail) use ($download): bool {
            return $mail->download->is($download);
        });

        $this->get(route('resources.delivery', $download))
            ->assertOk()
            ->assertSee('Brand Audit Checklist');

        $this->get(route('resources.file', $download))->assertOk();

        $download->refresh();

        $this->assertSame(1, $download->download_count);
        $this->assertNotNull($download->downloaded_at);
    }

    public function test_logged_in_customer_is_redirected_to_available_resource_download_and_emailed_link(): void
    {
        Mail::fake();
        Storage::fake('local');
        Storage::disk('local')->put('free-resources/brand-audit-checklist.pdf', 'Resource content');

        $user = User::factory()->create([
            'name' => 'Portal Customer',
            'email' => 'portal-customer@example.test',
            'phone' => '123456',
            'role' => 'customer',
            'is_active' => true,
        ]);

        $resource = FreeResource::create([
            'title' => 'Brand Audit Checklist',
            'slug' => 'brand-audit-checklist',
            'description' => 'Audit your brand.',
            'resource_type' => 'checklist',
            'file_path' => 'free-resources/brand-audit-checklist.pdf',
            'is_published' => true,
        ]);

        $response = $this->actingAs($user)
            ->get(route('resources.show', $resource));

        $download = ResourceDownload::firstOrFail();

        $response->assertRedirect(route('resources.delivery', $download));

        $this->actingAs($user)
            ->get(route('resources.delivery', $download))
            ->assertOk()
            ->assertSee('Download File')
            ->assertSee(route('resources.file', $download), false);

        Mail::assertQueued(ResourceDownloadRequested::class, function (ResourceDownloadRequested $mail) use ($download): bool {
            return $mail->download->is($download);
        });
    }

    public function test_guest_still_sees_resource_request_form(): void
    {
        $resource = FreeResource::create([
            'title' => 'Guest Checklist',
            'slug' => 'guest-checklist',
            'description' => 'Guest form.',
            'resource_type' => 'checklist',
            'file_path' => 'free-resources/guest-checklist.pdf',
            'is_published' => true,
        ]);

        $this->get(route('resources.show', $resource))
            ->assertOk()
            ->assertSee('Get the resource')
            ->assertSee('Download Resource');
    }

    public function test_legacy_private_resource_paths_still_resolve_to_local_private_disk(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('free-resources/legacy-checklist.pdf', 'Legacy resource content');

        $resource = FreeResource::create([
            'title' => 'Legacy Checklist',
            'slug' => 'legacy-checklist',
            'description' => 'Legacy path.',
            'resource_type' => 'checklist',
            'file_path' => 'private/free-resources/legacy-checklist.pdf',
            'is_published' => true,
        ]);

        $download = ResourceDownload::create([
            'free_resource_id' => $resource->id,
            'token' => 'legacy-file-token',
            'name' => 'Resource Lead',
            'email' => 'resource-lead@example.test',
        ]);

        $this->get(route('resources.delivery', $download))
            ->assertOk()
            ->assertSee('Download File')
            ->assertSee(route('resources.file', $download), false);

        $this->get(route('resources.file', $download))->assertOk();
    }

    public function test_resource_delivery_hides_download_button_when_file_is_missing(): void
    {
        Storage::fake('local');

        $resource = FreeResource::create([
            'title' => 'Launch Checklist',
            'slug' => 'launch-checklist',
            'description' => 'Prepare for launch.',
            'resource_type' => 'checklist',
            'file_path' => 'resources/missing-launch-checklist.pdf',
            'is_published' => true,
        ]);

        $download = ResourceDownload::create([
            'free_resource_id' => $resource->id,
            'token' => 'missing-file-token',
            'name' => 'Resource Lead',
            'email' => 'resource-lead@example.test',
        ]);

        $this->get(route('resources.delivery', $download))
            ->assertOk()
            ->assertSee('The final file is not uploaded yet')
            ->assertSee(route('book-call.create'), false)
            ->assertDontSee(route('resources.file', $download), false);

        $this->get(route('resources.file', $download))->assertNotFound();

        $download->refresh();

        $this->assertSame(0, $download->download_count);
        $this->assertNull($download->downloaded_at);
    }
}
