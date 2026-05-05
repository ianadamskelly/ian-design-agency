<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\CallAvailability;
use App\Models\CaseStudy;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Faq;
use App\Models\FreeResource;
use App\Models\MembershipPlan;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\AiTool;
use App\Models\TemplateCategory;
use App\Models\TemplateItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AgencyContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->starterDownloadFiles();
        $this->aiTools();
        $this->callAvailability();
        $services = $this->services();
        $packages = $this->packages($services);
        $this->blogCategories();
        $categories = $this->productCategories();
        $this->freeResources($services, $packages);
        $this->products($services, $packages, $categories);
        $this->pages();
        $this->posts();
        $this->caseStudies($services);
        $this->phaseTwoPlatformContent();
    }

    private function settings(): void
    {
        collect([
            ['key' => 'site.name', 'value' => 'Ian Design Agency', 'group' => 'site'],
            ['key' => 'site.tagline', 'value' => 'Professional branding, websites, content, and AI-powered systems for schools, small businesses, and organizations that want to grow with clarity and structure.', 'group' => 'site'],
            ['key' => 'site.email', 'value' => 'hello@example.com', 'group' => 'site'],
            ['key' => 'site.phone', 'value' => '', 'group' => 'site'],
            ['key' => 'site.whatsapp', 'value' => '', 'group' => 'site'],
            ['key' => 'site.announcement', 'value' => 'Phase 2 portal is live: templates, courses, referrals, and AI tools are opening inside the client portal.', 'group' => 'topbar'],
            ['key' => 'site.announcement_url', 'value' => '/portal/login', 'group' => 'topbar'],
            ['key' => 'site.topbar_whatsapp_enabled', 'value' => '1', 'group' => 'topbar'],
            ['key' => 'site.topbar_whatsapp_label', 'value' => 'WhatsApp', 'group' => 'topbar'],
            ['key' => 'site.topbar_account_guest_label', 'value' => 'Login', 'group' => 'topbar'],
            ['key' => 'site.topbar_account_portal_label', 'value' => 'Portal', 'group' => 'topbar'],
            ['key' => 'site.topbar_account_logout_label', 'value' => 'Log out', 'group' => 'topbar'],
            ['key' => 'site.service_area', 'value' => 'Serving schools, small businesses, and organizations across Kenya and beyond.', 'group' => 'site'],
            ['key' => 'social.facebook', 'value' => '', 'group' => 'social'],
            ['key' => 'social.linkedin', 'value' => '', 'group' => 'social'],
            ['key' => 'social.tiktok', 'value' => '', 'group' => 'social'],
            ['key' => 'seo.default_title', 'value' => 'Ian Design Agency | Branding, Websites, Content and AI Systems', 'group' => 'seo'],
            ['key' => 'seo.default_description', 'value' => 'Professional branding, websites, marketing content, and AI-powered systems for schools, small businesses, and organizations that want to build trust, generate enquiries, and grow with structure.', 'group' => 'seo'],
            ['key' => 'payments.manual_instructions', 'value' => 'Send payment using the agreed manual method, then share your order number for confirmation.', 'group' => 'payments'],
            ['key' => 'analytics.ga4_measurement_id', 'value' => '', 'group' => 'analytics'],
            ['key' => 'analytics.meta_pixel_id', 'value' => '', 'group' => 'analytics'],
        ])->each(fn (array $setting) => $this->seedSetting($setting));
    }

    private function seedSetting(array $setting): void
    {
        $record = Setting::firstOrNew(['key' => $setting['key']]);

        $record->type = $record->type ?: 'string';
        $record->group = $setting['group'];

        if (! $record->exists || blank($record->value)) {
            $record->value = $setting['value'];
        }

        $record->save();
    }

    private function starterDownloadFiles(): void
    {
        collect([
            'free-resources/school-admissions-campaign-checklist.pdf' => "School Admissions Campaign Checklist\n\n1. Define the campaign audience.\n2. Clarify the parent decision questions.\n3. Prepare proof points, photos, fees guidance, and visit details.\n4. Create the enquiry form and WhatsApp response flow.\n5. Assign follow-up ownership before publishing.\n",
            'free-resources/brand-audit-checklist.pdf' => "Brand Audit Checklist\n\n1. Check logo consistency across website, social media, and documents.\n2. Review colors, typography, and image style.\n3. Confirm the offer is clear on the homepage and profiles.\n4. Collect proof: testimonials, portfolio, screenshots, or case notes.\n5. Choose the next brand asset to improve first.\n",
            'free-resources/website-mistakes-checklist.pdf' => "Website Mistakes Checklist\n\n1. Is the homepage promise clear in five seconds?\n2. Are services, pricing cues, and next steps easy to find?\n3. Does the contact form work on mobile?\n4. Are trust signals visible before the user has to scroll far?\n5. Are WhatsApp, call, or booking actions simple to use?\n",
            'products/files/school-admissions-canva-template-kit.zip' => "Starter product file: School Admissions Canva Template Kit\n\nReplace this starter file with the final ZIP before a paid campaign push.\nSuggested contents: poster templates, open day graphics, parent info layouts, story/status assets, and a usage guide.\n",
            'products/files/30-day-school-content-calendar.zip' => "Starter product file: 30-Day School Content Calendar\n\nReplace this starter file with the final ZIP before a paid campaign push.\nSuggested contents: planning spreadsheet, caption prompts, weekly themes, visual notes, and review checklist.\n",
            'products/files/business-launch-social-media-kit.zip' => "Starter product file: Business Launch Social Media Kit\n\nReplace this starter file with the final ZIP before a paid campaign push.\nSuggested contents: launch posts, founder intro, offer graphics, profile checklist, and usage guide.\n",
            'templates/files/admissions-campaign-message-planner.pdf' => "Admissions Campaign Message Planner\n\nCampaign goal:\nAudience:\nMain parent question:\nPrimary promise:\nProof points:\nCall to action:\nFollow-up owner:\n",
            'templates/files/school-open-day-promotion-kit.zip' => "School Open Day Promotion Kit\n\nMember starter file. Replace with final editable assets when ready.\nIncludes structure for announcement, reminder, registration, WhatsApp broadcast, and follow-up messages.\n",
            'templates/files/business-launch-social-kit-companion.zip' => "Business Launch Social Kit Companion\n\nPurchased starter file. Replace with final editable assets when ready.\nIncludes structure for launch announcement, founder story, service post, offer post, and profile checklist.\n",
            'templates/files/ai-response-prompt-pack.pdf' => "AI Response Prompt Pack\n\nUse these prompts as drafts only. Review every output before sending.\n\n1. Draft a clear reply to this enquiry:\n2. Turn this offer into five useful content ideas:\n3. Create FAQ answers for this service:\n4. Rewrite this message in a warm professional tone:\n",
        ])->each(function (string $contents, string $path): void {
            if (! Storage::disk('local')->exists($path)) {
                Storage::disk('local')->put($path, $contents);
            }
        });
    }

    private function aiTools(): void
    {
        AiTool::updateOrCreate(
            ['slug' => 'brand-brief-generator'],
            [
                'name' => 'Brand Brief Generator',
                'description' => 'Draft a practical brand brief, homepage message, content angles, and next steps from a few inputs.',
                'tool_type' => 'brand_brief',
                'prompt_template' => 'Create a clear brand brief for {{ business_name }} serving {{ audience }} with {{ offer }}.',
                'input_schema' => [
                    'business_name' => 'Business or project name',
                    'audience' => 'Target audience',
                    'offer' => 'Main offer',
                    'goal' => 'Primary goal',
                    'tone' => 'Preferred tone',
                ],
                'daily_limit' => 5,
                'requires_membership' => false,
                'is_active' => true,
            ],
        );

        AiTool::updateOrCreate(
            ['slug' => 'school-campaign-planner'],
            [
                'name' => 'School Campaign Planner',
                'description' => 'Generate a practical admissions or awareness campaign structure for a school, including message, content angles, and follow-up ideas.',
                'tool_type' => 'content_ideas',
                'prompt_template' => 'Create a school campaign plan for {{ business_name }} targeting {{ audience }} around {{ offer }}. The primary goal is {{ goal }} and the tone should be {{ tone }}.',
                'input_schema' => [
                    'business_name' => 'School or campaign name',
                    'audience' => 'Parent/student audience',
                    'offer' => 'Campaign focus',
                    'goal' => 'Primary campaign goal',
                    'tone' => 'Preferred tone',
                ],
                'daily_limit' => 5,
                'requires_membership' => true,
                'is_active' => true,
            ],
        );
    }

    private function phaseTwoPlatformContent(): void
    {
        $this->membershipPlans();
        $this->templateLibrary();
        $this->courses();
    }

    private function membershipPlans(): void
    {
        collect([
            [
                'name' => 'Template Member',
                'slug' => 'template-member',
                'description' => 'Access member-only template library items, practical downloads, and reusable campaign assets.',
                'price' => 9,
            ],
            [
                'name' => 'Growth Member',
                'slug' => 'growth-member',
                'description' => 'Access member templates, course lessons, and AI-assisted planning tools for ongoing marketing execution.',
                'price' => 19,
            ],
        ])->each(fn (array $plan) => MembershipPlan::updateOrCreate(
            ['slug' => $plan['slug']],
            [
                'name' => $plan['name'],
                'description' => $plan['description'],
                'price' => $plan['price'],
                'currency' => 'USD',
                'is_active' => true,
            ],
        ));
    }

    private function templateLibrary(): void
    {
        $categories = collect([
            ['name' => 'School Campaigns', 'description' => 'Admissions, open day, parent communication, and school visibility templates.'],
            ['name' => 'Business Launch', 'description' => 'Launch, positioning, offer, and social media templates for small businesses.'],
            ['name' => 'AI Workflows', 'description' => 'Prompt packs and workflow documents for faster planning and response drafting.'],
        ])->mapWithKeys(function (array $data, int $index): array {
            $category = TemplateCategory::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );

            return [$category->slug => $category];
        });

        $products = Product::query()->whereIn('slug', [
            'school-admissions-canva-template-kit',
            'business-launch-social-media-kit',
        ])->get()->keyBy('slug');

        collect([
            [
                'category' => 'school-campaigns',
                'title' => 'Admissions Campaign Message Planner',
                'short_description' => 'A planning worksheet for organizing one admissions campaign before design begins.',
                'description' => '<p>Use this planner to define the audience, campaign promise, parent questions, proof points, call to action, and follow-up sequence for a school admissions push.</p>',
                'access_type' => 'public',
                'preview_image' => 'images/resources/school-admissions-campaign-checklist-cover.webp',
                'file_path' => 'templates/files/admissions-campaign-message-planner.pdf',
                'file_name' => 'admissions-campaign-message-planner.pdf',
                'is_featured' => true,
            ],
            [
                'category' => 'school-campaigns',
                'title' => 'School Open Day Promotion Kit',
                'short_description' => 'Member-only template structure for promoting school open days across social and WhatsApp.',
                'description' => '<p>This member kit outlines announcement posts, reminder posts, WhatsApp broadcast copy, registration prompts, and day-before follow-up messages.</p>',
                'access_type' => 'member',
                'preview_image' => 'images/products/school-admissions-canva-template-kit-cover.webp',
                'file_path' => 'templates/files/school-open-day-promotion-kit.zip',
                'file_name' => 'school-open-day-promotion-kit.zip',
                'is_featured' => true,
            ],
            [
                'category' => 'business-launch',
                'title' => 'Business Launch Social Kit Companion',
                'short_description' => 'A companion template unlocked by the Business Launch Social Media Kit product.',
                'description' => '<p>Use this companion file to adapt launch announcements, founder story posts, offer posts, and profile optimization prompts to your business.</p>',
                'access_type' => 'purchased',
                'related_product_id' => $products->get('business-launch-social-media-kit')?->id,
                'preview_image' => 'images/products/business-launch-social-media-kit-cover.webp',
                'file_path' => 'templates/files/business-launch-social-kit-companion.zip',
                'file_name' => 'business-launch-social-kit-companion.zip',
                'is_featured' => false,
            ],
            [
                'category' => 'ai-workflows',
                'title' => 'AI Response Prompt Pack',
                'short_description' => 'Member-only prompt pack for drafting enquiry replies, content ideas, and simple FAQs.',
                'description' => '<p>This starter prompt pack helps members draft clearer replies, content plans, and FAQ answers while keeping every output reviewable by a human.</p>',
                'access_type' => 'member',
                'preview_image' => 'images/packages/ai-business-system-featured.webp',
                'file_path' => 'templates/files/ai-response-prompt-pack.pdf',
                'file_name' => 'ai-response-prompt-pack.pdf',
                'is_featured' => false,
            ],
        ])->each(function (array $data) use ($categories): void {
            TemplateItem::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'template_category_id' => $categories->get($data['category'])?->id,
                    'related_product_id' => $data['related_product_id'] ?? null,
                    'title' => $data['title'],
                    'short_description' => $data['short_description'],
                    'description' => $data['description'],
                    'access_type' => $data['access_type'],
                    'preview_image' => $data['preview_image'],
                    'file_path' => $data['file_path'],
                    'file_name' => $data['file_name'],
                    'is_featured' => $data['is_featured'],
                    'is_published' => true,
                ],
            );
        });
    }

    private function courses(): void
    {
        $products = Product::query()->whereIn('slug', [
            'school-admissions-canva-template-kit',
            '30-day-school-content-calendar',
        ])->get()->keyBy('slug');

        $course = Course::updateOrCreate(
            ['slug' => 'school-admissions-campaign-foundations'],
            [
                'title' => 'School Admissions Campaign Foundations',
                'short_description' => 'A practical starter course for planning admissions campaigns that parents can understand and act on.',
                'description' => '<p>This course helps school teams clarify campaign goals, parent objections, content themes, enquiry flow, and simple follow-up before investing in visuals or ads.</p>',
                'access_type' => 'public',
                'featured_image' => 'images/services/school-marketing-featured.webp',
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        $module = CourseModule::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Campaign Setup'],
            [
                'description' => 'Define the message, proof, content plan, and response flow for an admissions campaign.',
                'sort_order' => 1,
                'is_published' => true,
            ],
        );

        collect([
            [
                'title' => 'Define the Parent Decision Journey',
                'summary' => 'Map what parents need to know before they enquire or visit.',
                'content' => '<p>Start by listing the questions a parent asks before trusting a school: curriculum, safety, fees, transport, results, activities, communication, and next steps.</p><p>Turn those questions into campaign sections so the message feels useful instead of just promotional.</p>',
                'is_preview' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Build the Campaign Message',
                'summary' => 'Create a simple campaign promise, proof points, and call to action.',
                'content' => '<p>Write one campaign promise that is specific enough to guide every post, poster, and WhatsApp message. Support it with proof points such as facilities, teachers, results, parent experience, or school culture.</p>',
                'is_preview' => false,
                'sort_order' => 2,
            ],
            [
                'title' => 'Plan Follow-Up and Enquiry Handling',
                'summary' => 'Prepare responses and next steps before the campaign goes live.',
                'content' => '<p>Every enquiry should have a next step: call, visit booking, prospectus, open day registration, or fee discussion. Prepare response templates and ownership before publishing the campaign.</p>',
                'is_preview' => false,
                'sort_order' => 3,
            ],
        ])->each(fn (array $lesson) => $module->lessons()->updateOrCreate(
            ['title' => $lesson['title']],
            [
                'summary' => $lesson['summary'],
                'content' => $lesson['content'],
                'file_path' => $lesson['file_path'] ?? null,
                'file_name' => $lesson['file_name'] ?? null,
                'sort_order' => $lesson['sort_order'],
                'is_preview' => $lesson['is_preview'],
                'is_published' => true,
            ],
        ));

        $memberCourse = Course::updateOrCreate(
            ['slug' => 'template-customization-workshop'],
            [
                'title' => 'Template Customization Workshop',
                'short_description' => 'A member course for adapting templates to a real brand, campaign, or product launch.',
                'description' => '<p>Members learn how to customize template layouts, messages, colors, proof, and calls to action without making every asset feel disconnected.</p>',
                'access_type' => 'member',
                'featured_image' => 'images/products/business-launch-social-media-kit-cover.webp',
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        $memberModule = CourseModule::updateOrCreate(
            ['course_id' => $memberCourse->id, 'title' => 'Customization Workflow'],
            [
                'description' => 'A simple workflow for adapting templates without losing clarity or consistency.',
                'sort_order' => 1,
                'is_published' => true,
            ],
        );

        collect([
            ['Audit the Template Before Editing', 'Review the template goal, required information, and brand fit before changing colors or images.'],
            ['Adapt Copy Before Visuals', 'Clarify headline, audience, proof, and CTA before making the design look polished.'],
            ['Export and Test the Final Asset', 'Check readability, mobile crops, file size, and next-step links before publishing.'],
        ])->each(fn (array $lesson, int $index) => $memberModule->lessons()->updateOrCreate(
            ['title' => $lesson[0]],
            [
                'summary' => $lesson[1],
                'content' => '<p>'.$lesson[1].'</p><p>Apply this lesson to one real asset before moving to the next template.</p>',
                'sort_order' => $index + 1,
                'is_preview' => $index === 0,
                'is_published' => true,
            ],
        ));

        Course::updateOrCreate(
            ['slug' => '30-day-content-calendar-implementation'],
            [
                'related_product_id' => $products->get('30-day-school-content-calendar')?->id,
                'title' => '30-Day Content Calendar Implementation',
                'short_description' => 'A purchased course companion for turning the 30-day content calendar into weekly execution.',
                'description' => '<p>This course unlocks for buyers of the content calendar and helps turn the file into a weekly planning, publishing, and review routine.</p>',
                'access_type' => 'purchased',
                'featured_image' => 'images/products/30-day-school-content-calendar-cover.webp',
                'is_featured' => false,
                'is_published' => true,
            ],
        );

        $purchasedCourse = Course::firstWhere('slug', '30-day-content-calendar-implementation');
        $purchasedModule = CourseModule::updateOrCreate(
            ['course_id' => $purchasedCourse->id, 'title' => 'Weekly Execution Routine'],
            [
                'description' => 'Turn calendar ideas into a weekly publishing rhythm.',
                'sort_order' => 1,
                'is_published' => true,
            ],
        );

        collect([
            ['Choose the Week Theme', 'Pick one parent/business question for the week and keep every post connected to it.'],
            ['Batch Draft Captions', 'Draft captions in one sitting, then review them for clarity and next-step language.'],
            ['Review What Created Enquiries', 'At the end of the week, record which posts created replies, clicks, calls, or visits.'],
        ])->each(fn (array $lesson, int $index) => $purchasedModule->lessons()->updateOrCreate(
            ['title' => $lesson[0]],
            [
                'summary' => $lesson[1],
                'content' => '<p>'.$lesson[1].'</p><p>Use the calendar file as your base, then adjust the week around real announcements and audience questions.</p>',
                'sort_order' => $index + 1,
                'is_preview' => $index === 0,
                'is_published' => true,
            ],
        ));
    }

    private function callAvailability(): void
    {
        collect([
            ['weekday' => 2, 'starts_at' => '10:00', 'ends_at' => '13:00', 'label' => 'Tuesday strategy calls'],
            ['weekday' => 4, 'starts_at' => '14:00', 'ends_at' => '17:00', 'label' => 'Thursday strategy calls'],
        ])->each(fn (array $availability) => CallAvailability::updateOrCreate(
            [
                'weekday' => $availability['weekday'],
                'starts_at' => $availability['starts_at'],
                'ends_at' => $availability['ends_at'],
            ],
            [
                'label' => $availability['label'],
                'slot_minutes' => 30,
                'buffer_minutes' => 15,
                'is_active' => true,
            ],
        ));
    }

    private function services(): array
    {
        $services = [
            [
                'title' => 'Brand Identity System',
                'slug' => 'brand-identity-system',
                'short_description' => 'For businesses that need to look professional, consistent, and trusted from day one.',
                'hero_headline' => 'Build a brand identity that makes your business look trusted from day one.',
                'hero_subheadline' => 'We create professional brand identities for businesses, schools, startups, and organizations that need to communicate clearly and look consistent across every customer touchpoint.',
                'problem_statement' => 'Many businesses start with a logo, but not a full identity. The result is inconsistent posters, mismatched colors, weak social media visuals, and a brand that does not feel as serious as the business behind it.',
                'solution_statement' => 'We help you build a clear and practical brand identity system that gives your business a professional look and a consistent visual direction.',
                'seo_title' => 'Brand Identity Services | Ian Design Agency',
                'seo_description' => 'Create a professional brand identity with logo design, colors, typography, brand guidelines, and social media assets that help your business look trusted and consistent.',
                'icon' => 'BI',
                'featured_image' => 'images/services/brand-identity-system-featured.webp',
                'body' => $this->serviceBody('Best for', ['New businesses', 'Startups', 'Schools or organizations refreshing their look', 'Businesses with inconsistent visuals', 'Founders preparing to launch publicly']),
                'deliverables' => ['Logo design', 'Logo variations', 'Brand colors', 'Typography system', 'Mini brand guideline', 'Social media profile kit', 'Basic brand usage rules', 'Business card or simple stationery design'],
                'faq' => [
                    ['Do I only get a logo?', 'No. The goal is to give you a small but useful brand identity system, not just one logo file.'],
                    ['Can you redesign my existing logo?', 'Yes. If your current logo has potential, we can refresh and systemize it instead of starting from zero.'],
                    ['Will I get files I can use on social media and print?', 'Yes. Final deliverables should include usable files for digital and print contexts.'],
                ],
                'related_package' => 'brand-starter-kit',
            ],
            [
                'title' => 'Website Design and Development',
                'slug' => 'website-design-and-development',
                'short_description' => 'For schools and businesses that need a professional website that turns visitors into enquiries.',
                'hero_headline' => 'Launch a website that turns visitors into enquiries.',
                'hero_subheadline' => 'We design and build professional websites for schools, businesses, and organizations that need a clear online presence, strong first impression, and practical enquiry flow.',
                'problem_statement' => 'A weak website can make a serious business look unprepared. If your site is outdated, slow, confusing, or missing clear calls to action, visitors may leave before contacting you.',
                'solution_statement' => 'We build websites around clarity, trust, and conversion so visitors understand who you help, what you offer, why they should trust you, and how to contact you.',
                'seo_title' => 'Website Design and Development | Ian Design Agency',
                'seo_description' => 'Launch a professional website that builds trust, explains your offer, captures enquiries, and supports your business growth.',
                'icon' => 'WD',
                'featured_image' => 'images/services/website-design-and-development-featured.webp',
                'body' => $this->serviceBody('Best for', ['Schools', 'Small businesses', 'Agencies', 'Consultants', 'NGOs', 'Startups', 'Service providers']),
                'deliverables' => ['Website design', 'Responsive development', 'Homepage', 'Service/package pages', 'Contact forms', 'WhatsApp integration', 'Basic SEO setup', 'Analytics setup', 'CMS/admin editing where needed'],
                'faq' => [
                    ['Will the website work on mobile?', 'Yes. Mobile responsiveness is a core requirement.'],
                    ['Can I edit the website myself?', 'Yes, where admin editing is included. Key content can be managed from the admin panel.'],
                    ['Do you include SEO?', 'Basic SEO structure is included. Deeper SEO campaigns can be added later.'],
                ],
                'related_package' => 'website-launch-kit',
            ],
            [
                'title' => 'School Marketing',
                'slug' => 'school-marketing',
                'short_description' => 'For schools that want to communicate clearly, attract parents, and increase admission enquiries.',
                'hero_headline' => 'Create school campaigns that parents can understand and trust.',
                'hero_subheadline' => 'We help schools prepare professional admissions campaigns, event materials, parent communication assets, brochures, landing pages, and content systems that improve visibility and enquiries.',
                'problem_statement' => 'Many schools do good work, but their communication does not always show it clearly. Posters may look inconsistent, admission messages may be unclear, and parents may not know what step to take next.',
                'solution_statement' => 'We help schools organize their message, visuals, and enquiry flow into a clear campaign system that gives parents a better first impression and makes the school easier to contact.',
                'seo_title' => 'School Marketing Services | Ian Design Agency',
                'seo_description' => 'Professional school marketing campaigns, admission materials, parent communication assets, brochures, posters, landing pages, and enquiry systems.',
                'icon' => 'SM',
                'featured_image' => 'images/services/school-marketing-featured.webp',
                'body' => $this->serviceBody('Best for', ['Private schools', 'International schools', 'Primary schools', 'Secondary schools', 'New schools', 'Schools preparing admissions campaigns']),
                'deliverables' => ['Admissions campaign strategy', 'Social media posters', 'Event posters', 'Parent brochures', 'Landing pages', 'Enquiry forms', 'WhatsApp scripts', 'Campaign calendars', 'Short promo content', 'Newsletter or announcement templates'],
                'faq' => [
                    ['Can this work for one admissions campaign only?', 'Yes. You can start with one campaign and later move into monthly support.'],
                    ['Can you help with parent communication materials?', 'Yes. We can create brochures, announcements, newsletters, posters, landing pages, and scripts.'],
                    ['Do you manage ads?', 'Ad management can be added later. The first focus is strong campaign assets and enquiry flow.'],
                ],
                'related_package' => 'school-admissions-campaign-kit',
            ],
            [
                'title' => 'Social Media Design',
                'slug' => 'social-media-design',
                'short_description' => 'For organizations that need consistent, professional content every month.',
                'hero_headline' => 'Stay visible with consistent, professional content.',
                'hero_subheadline' => 'We help businesses, schools, and organizations create monthly social media designs, captions, event posters, campaign visuals, and content systems that keep their audience engaged.',
                'problem_statement' => 'Posting randomly makes your brand easy to forget. When your content lacks structure, consistency, or visual quality, your audience may not take your message seriously.',
                'solution_statement' => 'We create monthly content systems that keep your brand visible, consistent, and easier to manage.',
                'seo_title' => 'Social Media Design Services | Ian Design Agency',
                'seo_description' => 'Consistent monthly social media designs, captions, campaign visuals, event posters, and content systems for businesses, schools, and organizations.',
                'icon' => 'SD',
                'featured_image' => 'images/services/social-media-design-featured.webp',
                'body' => $this->serviceBody('Best for', ['Schools', 'Small businesses', 'NGOs', 'Agencies', 'Service providers', 'Personal brands']),
                'deliverables' => ['Monthly social media designs', 'Captions', 'Story graphics', 'Event posters', 'Announcements', 'Campaign content', 'Simple content calendar', 'Website update support if included'],
                'faq' => [
                    ['Can you create content every month?', 'Yes. Monthly support is one of the best ways to keep your brand consistent.'],
                    ['Do you write captions too?', 'Yes, captions can be included depending on the package.'],
                    ['Can you design for Facebook, Instagram, LinkedIn, and WhatsApp?', 'Yes. Designs can be adapted to different formats.'],
                ],
                'related_package' => 'monthly-design-support',
            ],
            [
                'title' => 'AI Business Systems',
                'slug' => 'ai-business-systems',
                'short_description' => 'For businesses that want to save time, organize leads, and automate repetitive tasks.',
                'hero_headline' => 'Use AI to organize repetitive work before it slows your business down.',
                'hero_subheadline' => 'We help businesses and organizations set up simple AI-powered workflows for lead capture, responses, content planning, CRM organization, and repetitive admin tasks.',
                'problem_statement' => 'Many small teams waste time repeating the same tasks: answering similar questions, tracking enquiries manually, planning content from scratch, and losing leads in WhatsApp chats or notebooks.',
                'solution_statement' => 'We set up simple, useful workflows that help you capture leads, organize information, plan content, and respond faster.',
                'seo_title' => 'AI Business Systems | Ian Design Agency',
                'seo_description' => 'Simple AI-powered workflows, lead capture systems, CRM setup, content workflows, and automation support for small businesses and organizations.',
                'icon' => 'AI',
                'featured_image' => 'images/services/ai-business-systems-featured.webp',
                'body' => $this->serviceBody('Best for', ['Small businesses', 'Startups', 'Schools', 'Agencies', 'Solo founders', 'Teams that rely on WhatsApp, forms, and spreadsheets']),
                'deliverables' => ['Lead capture workflow', 'Simple CRM setup', 'AI assistant prompt system', 'Automated response drafts', 'Content planning workflow', 'Google Sheets or database tracking', 'Basic reporting dashboard', 'Staff usage guide'],
                'faq' => [
                    ['Do I need expensive AI subscriptions?', 'Not always. The first version can use simple and cost-conscious tools.'],
                    ['Will this replace my staff?', 'No. The goal is to support the team and reduce repetitive work.'],
                    ['Can this work with WhatsApp and Google Sheets?', 'Yes. Many useful workflows can be built around tools businesses already use.'],
                ],
                'related_package' => 'ai-business-system',
            ],
            [
                'title' => 'Photography and Videography',
                'slug' => 'photography-and-videography',
                'short_description' => 'For teams that need real photo and video content for websites, events, and campaigns.',
                'hero_headline' => 'Capture visual content that supports your brand and campaigns.',
                'hero_subheadline' => 'We help schools, businesses, and organizations create professional photo and video content for events, campaigns, social media, websites, and brand storytelling.',
                'problem_statement' => 'Many brands struggle because they do not have enough real visual content. They rely on old photos, random phone images, or generic stock visuals that do not show their actual work.',
                'solution_statement' => 'We capture and prepare visual content that can be used across your website, social media, campaigns, brochures, and reports.',
                'seo_title' => 'Photography and Videography | Ian Design Agency',
                'seo_description' => 'Professional photography and video content for events, campaigns, products, schools, and business storytelling.',
                'icon' => 'PV',
                'featured_image' => 'images/services/photography-and-videography-featured.webp',
                'body' => $this->serviceBody('Best for', ['Schools', 'Events', 'Product businesses', 'NGOs', 'Campaigns', 'Website launches', 'Social media content']),
                'deliverables' => ['Event photography', 'Product photography', 'School activity coverage', 'Short promo videos', 'Social media clips', 'Editing', 'Campaign visuals', 'Content delivery folder'],
                'faq' => [],
                'related_package' => 'monthly-design-support',
            ],
        ];

        return collect($services)->mapWithKeys(function (array $data, int $index): array {
            $service = Service::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'short_description' => $data['short_description'],
                    'hero_headline' => $data['hero_headline'],
                    'hero_subheadline' => $data['hero_subheadline'],
                    'problem_statement' => $data['problem_statement'],
                    'solution_statement' => $data['solution_statement'],
                    'icon' => $data['icon'],
                    'featured_image' => $data['featured_image'],
                    'body' => $data['body'],
                    'sort_order' => $index + 1,
                    'is_featured' => $index < 3,
                    'is_published' => true,
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                ],
            );

            foreach ($data['deliverables'] as $itemIndex => $title) {
                $service->deliverables()->updateOrCreate(
                    ['title' => $title],
                    ['description' => 'Included in the service scope and refined during discovery.', 'sort_order' => $itemIndex + 1],
                );
            }

            $this->syncFaqs($service, $data['faq']);

            return [$service->slug => $service];
        })->all();
    }

    private function packages(array $services): array
    {
        $packages = [
            [
                'title' => 'Brand Starter Kit',
                'slug' => 'brand-starter-kit',
                'short_description' => 'A practical brand identity package for new businesses and organizations that need the essentials.',
                'best_for' => 'New businesses, startups, personal brands, small organizations, and businesses with weak or inconsistent visuals.',
                'outcome' => 'You leave with a simple, professional brand system you can use across your website, social media, documents, and marketing materials.',
                'timeline' => 'Typical timeline: 5-10 working days depending on feedback and scope.',
                'pricing_label' => 'Starting from: Custom quote',
                'cta_text' => 'Request Brand Starter Quote',
                'seo_title' => 'Brand Starter Kit | Ian Design Agency',
                'seo_description' => 'A practical brand identity package for new businesses that need a logo, colors, typography, mini brand guide, and social media profile kit.',
                'featured_image' => 'images/packages/brand-starter-kit-featured.webp',
                'items' => ['Logo design', 'Logo variations', 'Brand color palette', 'Typography selection', 'Mini brand guideline', 'Social media profile kit', 'Simple brand usage direction'],
                'services' => ['brand-identity-system'],
            ],
            [
                'title' => 'Website Launch Kit',
                'slug' => 'website-launch-kit',
                'short_description' => 'A website launch package for businesses, schools, and organizations that need a professional online home.',
                'best_for' => 'Service businesses, schools, consultants, small companies, NGOs, new brands, and businesses with outdated websites.',
                'outcome' => 'You get a professional, mobile-friendly website structured around clarity, trust, and conversion.',
                'timeline' => 'Typical timeline: 2-4 weeks depending on scope and content readiness.',
                'pricing_label' => 'Starting from: Custom quote',
                'cta_text' => 'Request Website Quote',
                'seo_title' => 'Website Launch Kit | Ian Design Agency',
                'seo_description' => 'A website launch package for businesses, schools, and organizations that need a professional website with clear content, contact forms, WhatsApp integration, and SEO basics.',
                'featured_image' => 'images/packages/website-launch-kit-featured.webp',
                'items' => ['Website structure planning', 'Homepage', 'Key service/about/contact pages', 'Responsive design', 'Contact form', 'WhatsApp button', 'Basic SEO setup', 'Analytics setup', 'CMS/admin editing if included'],
                'services' => ['website-design-and-development'],
            ],
            [
                'title' => 'School Admissions Campaign Kit',
                'slug' => 'school-admissions-campaign-kit',
                'short_description' => 'A professional admissions campaign package for schools that need clear visuals, messaging, and enquiry flow.',
                'best_for' => 'Schools preparing admissions season, new schools, schools with weak campaign materials, and schools relying on WhatsApp enquiries.',
                'outcome' => 'You get a professional admissions campaign system that improves presentation, communication, and enquiry flow.',
                'timeline' => 'Typical timeline: 1-3 weeks depending on materials and approval speed.',
                'pricing_label' => 'Custom quote',
                'cta_text' => 'Plan My Admissions Campaign',
                'seo_title' => 'School Admissions Campaign Kit | Ian Design Agency',
                'seo_description' => 'A professional admissions campaign package for schools that need posters, landing pages, brochures, enquiry forms, WhatsApp scripts, and campaign content.',
                'featured_image' => 'images/packages/school-admissions-campaign-kit-featured.webp',
                'items' => ['Campaign message structure', 'Admission posters', 'Social media graphics', 'Parent brochure', 'Landing page', 'Parent enquiry form', 'WhatsApp response scripts', 'Campaign calendar', 'Optional short promo content'],
                'services' => ['school-marketing'],
            ],
            [
                'title' => 'Monthly Design Support',
                'slug' => 'monthly-design-support',
                'short_description' => 'Ongoing design and content support for teams that need consistent monthly communication.',
                'best_for' => 'Schools, small businesses, NGOs, service providers, event-heavy organizations, and brands with frequent announcements.',
                'outcome' => 'You get a reliable monthly design flow that keeps your brand active, organized, and professional.',
                'timeline' => 'Monthly ongoing support.',
                'pricing_label' => 'Monthly from: Custom quote',
                'cta_text' => 'Request Monthly Support',
                'seo_title' => 'Monthly Design Support | Ian Design Agency',
                'seo_description' => 'Monthly design and content support for schools, businesses, and organizations that need consistent social media graphics, posters, announcements, and campaign materials.',
                'featured_image' => 'images/packages/monthly-design-support-featured.webp',
                'items' => ['Monthly content planning', 'Social media graphics', 'Captions', 'Event posters', 'Announcements', 'Story graphics', 'Campaign visuals', 'Light website updates if included'],
                'services' => ['social-media-design', 'photography-and-videography'],
            ],
            [
                'title' => 'AI Business System',
                'slug' => 'ai-business-system',
                'short_description' => 'A practical AI and automation setup package for teams that need better lead and content workflows.',
                'best_for' => 'Small businesses, founders, schools, agencies, solo operators, and teams using WhatsApp and spreadsheets.',
                'outcome' => 'You get a simple AI-assisted workflow that helps your business stay organized and respond faster.',
                'timeline' => 'Typical timeline: 1-2 weeks depending on complexity.',
                'pricing_label' => 'Custom quote',
                'cta_text' => 'Request AI Workflow Setup',
                'seo_title' => 'AI Business System | Ian Design Agency',
                'seo_description' => 'A practical AI and automation setup package for small businesses that need lead capture, CRM structure, content workflows, and faster response systems.',
                'featured_image' => 'images/packages/ai-business-system-featured.webp',
                'items' => ['Workflow audit', 'Lead capture setup', 'Simple CRM setup', 'AI assistant prompt system', 'Response templates', 'Content planning workflow', 'Reporting sheet/dashboard', 'Staff usage guide'],
                'services' => ['ai-business-systems'],
            ],
        ];

        return collect($packages)->mapWithKeys(function (array $data, int $index) use ($services): array {
            $package = Package::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'short_description' => $data['short_description'],
                    'best_for' => $data['best_for'],
                    'outcome' => $data['outcome'],
                    'currency' => 'USD',
                    'pricing_label' => $data['pricing_label'],
                    'timeline' => $data['timeline'],
                    'cta_text' => $data['cta_text'],
                    'cta_url' => route('contact.create'),
                    'featured_image' => $data['featured_image'],
                    'sort_order' => $index + 1,
                    'is_featured' => in_array($data['slug'], ['website-launch-kit', 'school-admissions-campaign-kit'], true),
                    'is_published' => true,
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                ],
            );

            foreach ($data['items'] as $itemIndex => $title) {
                $package->items()->updateOrCreate(
                    ['title' => $title],
                    ['description' => 'Included in this package and refined during project scoping.', 'sort_order' => $itemIndex + 1],
                );
            }

            $package->services()->sync(collect($data['services'])->map(fn (string $slug) => $services[$slug]?->id)->filter()->all());

            return [$package->slug => $package];
        })->all();
    }

    private function blogCategories(): void
    {
        foreach (['Branding', 'School Marketing', 'Web Design', 'Social Media', 'AI for Business', 'Case Studies'] as $index => $name) {
            BlogCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $index + 1, 'is_published' => true],
            );
        }
    }

    private function productCategories(): array
    {
        return collect(['Canva Templates', 'School Marketing Kits', 'Business Templates', 'Website Templates', 'AI Prompt Packs', 'Campaign Calendars'])
            ->mapWithKeys(function (string $name, int $index): array {
                $category = ProductCategory::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'sort_order' => $index + 1, 'is_published' => true],
                );

                return [$category->slug => $category];
            })->all();
    }

    private function freeResources(array $services, array $packages): void
    {
        $resources = [
            [
                'title' => 'School Admissions Campaign Checklist',
                'description' => 'Prepare a clearer, more professional admissions campaign before spending money on posters or ads.',
                'type' => 'checklist',
                'file' => 'free-resources/school-admissions-campaign-checklist.pdf',
                'preview' => 'images/resources/school-admissions-campaign-checklist-cover.webp',
                'service' => 'school-marketing',
                'package' => 'school-admissions-campaign-kit',
                'seo' => 'Download a free school admissions campaign checklist for campaign goals, parent messaging, visuals, enquiry forms, WhatsApp response, and follow-up planning.',
            ],
            [
                'title' => 'Brand Audit Checklist',
                'description' => 'Find the weak points in your current brand identity and know what to improve first.',
                'type' => 'checklist',
                'file' => 'free-resources/brand-audit-checklist.pdf',
                'preview' => 'images/resources/brand-audit-checklist-cover.webp',
                'service' => 'brand-identity-system',
                'package' => 'brand-starter-kit',
                'seo' => 'Download a free brand audit checklist to review logo, color, typography, social media, website, and trust signal consistency.',
            ],
            [
                'title' => 'Website Mistakes Checklist',
                'description' => 'Identify why your website may not be generating enquiries.',
                'type' => 'checklist',
                'file' => 'free-resources/website-mistakes-checklist.pdf',
                'preview' => 'images/resources/website-mistakes-checklist-cover.webp',
                'service' => 'website-design-and-development',
                'package' => 'website-launch-kit',
                'seo' => 'Download a free website mistakes checklist to review homepage clarity, mobile usability, contact forms, WhatsApp CTA, trust proof, speed, and SEO basics.',
            ],
        ];

        foreach ($resources as $resource) {
            FreeResource::updateOrCreate(
                ['slug' => Str::slug($resource['title'])],
                [
                    'title' => $resource['title'],
                    'description' => $resource['description'],
                    'resource_type' => $resource['type'],
                    'file_path' => $resource['file'],
                    'preview_image' => $resource['preview'],
                    'related_service_id' => $services[$resource['service']]?->id,
                    'related_package_id' => $packages[$resource['package']]?->id,
                    'is_published' => true,
                    'seo_title' => $resource['title'].' | Ian Design Agency',
                    'seo_description' => $resource['seo'],
                ],
            );
        }

        FreeResource::whereIn('slug', ['30-day-content-calendar', 'ai-tools-for-small-business-guide'])->update(['is_published' => false]);
    }

    private function products(array $services, array $packages, array $categories): void
    {
        $products = [
            [
                'title' => 'School Admissions Canva Template Kit',
                'category' => 'school-marketing-kits',
                'description' => 'Ready-to-edit Canva-style admissions campaign templates for schools that need quick professional visuals.',
                'price' => 29,
                'included' => ['Admission poster templates', 'Open day announcement templates', 'Parent information post templates', 'Story/status templates', 'Simple campaign calendar', 'Usage guide'],
                'file' => 'products/files/school-admissions-canva-template-kit.zip',
                'preview' => 'images/products/school-admissions-canva-template-kit-cover.webp',
                'gallery' => ['images/products/gallery/school-admissions-canva-template-kit-gallery.webp'],
                'service' => 'school-marketing',
                'package' => 'school-admissions-campaign-kit',
            ],
            [
                'title' => '30-Day School Content Calendar',
                'category' => 'campaign-calendars',
                'description' => 'A practical planning file with 30 school content ideas, caption prompts, visual suggestions, and weekly structure.',
                'price' => 15,
                'included' => ['30 content ideas', 'Caption prompts', 'Visual suggestions', 'Parent communication themes', 'Weekly planning structure', 'Event placeholders'],
                'file' => 'products/files/30-day-school-content-calendar.zip',
                'preview' => 'images/products/30-day-school-content-calendar-cover.webp',
                'gallery' => ['images/products/gallery/30-day-school-content-calendar-gallery.webp'],
                'service' => 'social-media-design',
                'package' => 'monthly-design-support',
            ],
            [
                'title' => 'Business Launch Social Media Kit',
                'category' => 'business-templates',
                'description' => 'Launch announcement, founder intro, service post, testimonial, offer, and profile checklist templates for new small businesses.',
                'price' => 19,
                'included' => ['Launch announcement templates', 'Product/service post templates', 'Founder intro template', 'Testimonial template', 'Offer/promo template', 'Profile optimization checklist'],
                'file' => 'products/files/business-launch-social-media-kit.zip',
                'preview' => 'images/products/business-launch-social-media-kit-cover.webp',
                'gallery' => ['images/products/gallery/business-launch-social-media-kit-gallery.webp'],
                'service' => 'brand-identity-system',
                'package' => 'brand-starter-kit',
            ],
        ];

        foreach ($products as $index => $data) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'product_category_id' => $categories[$data['category']]?->id,
                    'title' => $data['title'],
                    'short_description' => $data['description'],
                    'description' => '<p>'.$data['description'].'</p><p>This starter product includes a downloadable launch file. Replace it in admin with the final polished product asset before a paid campaign push.</p>',
                    'price' => $data['price'],
                    'currency' => 'USD',
                    'preview_image' => $data['preview'],
                    'gallery' => $data['gallery'],
                    'included_files' => $data['included'],
                    'instructions' => '<p>Download the file after payment is confirmed, then follow the included usage guide.</p>',
                    'related_service_id' => $services[$data['service']]?->id,
                    'related_package_id' => $packages[$data['package']]?->id,
                    'is_featured' => $index === 0,
                    'is_published' => true,
                    'seo_title' => $data['title'].' | Ian Design Agency',
                    'seo_description' => $data['description'],
                ],
            );

            $product->files()->updateOrCreate(
                ['file_path' => $data['file']],
                ['file_name' => basename($data['file']), 'download_limit' => 5],
            );
        }
    }

    private function pages(): void
    {
        $pages = [
            'about' => ['About', '<p>Ian Design Agency helps schools, small businesses, and growing organizations build professional brands, websites, content systems, and practical AI-powered workflows.</p><p>The work is built around clarity, trust, and systems: a clear brand, a useful website, consistent content, lead capture, and follow-up that helps the business grow with structure.</p>'],
            'privacy-policy' => ['Privacy Policy', '<p>We collect information submitted through forms, resource requests, and product orders so we can respond to enquiries, deliver resources, process orders, and improve the service.</p><p>Collected information may include names, email addresses, phone numbers, organization details, enquiry messages, order details, and download activity.</p><p>To request correction or deletion of your information, contact the site owner using the published contact email.</p>'],
            'terms' => ['Terms', '<p>By using this website, submitting a form, requesting a resource, or placing an order, you agree to use the site lawfully and provide accurate information.</p><p>Service scope, timelines, pricing, and deliverables are confirmed directly before paid work begins. Digital products are delivered after payment is confirmed through the available checkout or manual proof review process.</p>'],
            'refund-policy' => ['Refund Policy', '<p>Digital product download links are activated after payment confirmation. Because digital files can be accessed immediately after delivery, refunds are reviewed case by case.</p><p>If there is an issue with a file, payment confirmation, or delivery link, contact support with your order number so the issue can be corrected.</p>'],
        ];

        foreach ($pages as $slug => [$title, $body]) {
            Page::updateOrCreate(
                ['slug' => $slug],
                ['title' => $title, 'body' => $body, 'status' => 'published', 'seo_title' => $title.' | Ian Design Agency'],
            );
        }
    }

    private function posts(): void
    {
        $category = BlogCategory::firstWhere('slug', 'branding');
        $schoolCategory = BlogCategory::firstWhere('slug', 'school-marketing');
        $webCategory = BlogCategory::firstWhere('slug', 'web-design');

        $posts = [
            ['How Schools Can Increase Admission Enquiries', $schoolCategory?->id, 'A practical look at campaign clarity, parent trust, and consistent communication.', 'Schools can increase admission enquiries by making the parent journey clearer: campaign message, visuals, enquiry form, WhatsApp response, and follow-up should all work together.', 'images/blog/school-admission-enquiries-featured.webp'],
            ['Why Your Website Is Not Bringing Enquiries', $webCategory?->id, 'The common website gaps that make visitors hesitate before contacting you.', 'A website may fail to generate enquiries when the homepage is unclear, mobile experience is weak, services are vague, proof is missing, or contact steps are hidden.', 'images/blog/website-not-bringing-enquiries-featured.webp'],
            ['7 Signs Your Business Needs a Stronger Brand Identity', $category?->id, 'How to know when your visual identity is slowing down trust and growth.', 'If your colors, typography, logo usage, social posts, documents, and website all feel different, your audience has to work harder to recognize and trust you.', 'images/blog/stronger-brand-identity-featured.webp'],
        ];

        foreach ($posts as [$title, $categoryId, $excerpt, $body, $featuredImage]) {
            Post::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'blog_category_id' => $categoryId,
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'body' => '<p>'.$body.'</p><p><strong>Next step:</strong> explore the related services or book a free strategy call to map the clearest path forward.</p>',
                    'featured_image' => $featuredImage,
                    'status' => 'published',
                    'published_at' => now(),
                    'seo_title' => $title.' | Ian Design Agency',
                    'seo_description' => $excerpt,
                ],
            );
        }

        Post::whereIn('slug', ['how-small-businesses-can-use-ai-without-hiring-a-full-team', 'what-to-post-when-you-have-no-content-ideas'])->update(['status' => 'draft']);
    }

    private function caseStudies(array $services): void
    {
        foreach (['Improved Visual Consistency', 'Clearer Parent Communication', 'Faster Campaign Rollout'] as $index => $title) {
            $caseStudy = CaseStudy::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'client_type' => $index === 1 ? 'school' : 'business',
                    'industry' => $index === 1 ? 'Education' : 'Services',
                    'problem' => 'The client needed clearer and more consistent communication.',
                    'solution' => 'We created practical assets and structure to improve presentation.',
                    'deliverables' => 'Strategy, design assets, content structure, and launch support.',
                    'result' => $title,
                    'lesson' => 'Clear systems help teams communicate with more confidence.',
                    'is_featured' => $index === 0,
                    'is_published' => false,
                    'sort_order' => $index + 1,
                ],
            );

            $caseStudy->services()->syncWithoutDetaching(collect($services)->take(2)->pluck('id')->all());
        }
    }

    private function serviceBody(string $heading, array $items): string
    {
        $list = collect($items)->map(fn (string $item): string => '<li>'.$item.'</li>')->implode('');

        return "<h2>{$heading}</h2><ul>{$list}</ul><h2>Process</h2><ol><li>Clarify the goal, audience, and current gaps.</li><li>Build the core assets and structure.</li><li>Prepare the work for launch and ongoing improvement.</li></ol>";
    }

    private function syncFaqs(Service|Package $model, array $faqs): void
    {
        foreach ($faqs as $index => [$question, $answer]) {
            Faq::updateOrCreate(
                [
                    'faqable_type' => $model::class,
                    'faqable_id' => $model->id,
                    'question' => $question,
                ],
                ['answer' => $answer, 'sort_order' => $index + 1, 'is_published' => true],
            );
        }
    }
}
