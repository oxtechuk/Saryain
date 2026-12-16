<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ServiceItem;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteKitTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_projects_and_single_project_work(): void
    {
        $project = Project::create([
            'slug' => 'test-solar',
            'category' => 'solar',
            'status' => 'completed',
            'featured' => true,
            'is_published' => true,
            'year' => 2026,
            'title' => ['en' => 'Test Solar', 'ar' => 'اختبار طاقة'],
            'summary' => ['en' => 'Summary', 'ar' => 'ملخص'],
            'description' => ['en' => 'Description', 'ar' => 'وصف'],
            'city' => ['en' => 'Dubai', 'ar' => 'دبي'],
            'lat' => 25.2,
            'lng' => 55.27,
        ]);

        $this->getJson('/api/projects?featured=1')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'test-solar');

        $this->getJson('/api/projects/'.$project->slug)
            ->assertOk()
            ->assertJsonPath('data.id', $project->id);

        $this->assertEquals(1, $project->fresh()->views_count);
    }

    public function test_api_enquiry_and_analytics_track_work(): void
    {
        $this->postJson('/api/enquiries', [
            'name' => 'Omar',
            'phone' => '+971500000000',
            'lang' => 'en',
        ])->assertCreated()->assertJson(['ok' => true]);

        $this->postJson('/api/analytics/track', [
            'path' => '/projects',
            'lang' => 'en',
        ])->assertCreated()->assertJson(['ok' => true]);

        $project = Project::create([
            'slug' => 'wa-test-proj',
            'category' => 'solar',
            'status' => 'completed',
            'title' => ['en' => 'WA Solar Plant', 'ar' => 'محطة شمسية'],
            'summary' => ['en' => 'Summary', 'ar' => 'ملخص'],
            'description' => ['en' => 'Desc', 'ar' => 'وصف'],
            'city' => ['en' => 'Abu Dhabi', 'ar' => 'أبوظبي'],
        ]);

        $this->postJson('/api/analytics/track', [
            'event_type' => 'whatsapp_click',
            'path' => '/projects/wa-test-proj',
            'utm_source' => 'google',
            'utm_campaign' => 'uae_solar',
            'lang' => 'ar',
        ])->assertCreated()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('traffic_events', [
            'event_type' => 'whatsapp_click',
            'project_id' => $project->id,
            'utm_source' => 'google',
        ]);

        // Unblockable server-side /wa redirector (Incognito & AdBlock proof)
        $waRes = $this->get('/wa?p=/projects/wa-test-proj&lang=ar&src=instagram&cmp=incognito_campaign');
        $waRes->assertStatus(302);
        $this->assertStringStartsWith('https://wa.me/', (string) $waRes->headers->get('Location'));
        $this->assertDatabaseHas('traffic_events', [
            'event_type' => 'whatsapp_click',
            'project_id' => $project->id,
            'utm_source' => 'instagram',
            'utm_campaign' => 'incognito_campaign',
        ]);

        $adminPath = '/'.config('app.admin_path', 'lunchlab');
        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->get($adminPath.'/enquiries?tab=whatsapp')
            ->assertOk()
            ->assertSee('WA Solar Plant')
            ->assertSee('uae_solar');
    }

    public function test_api_config_exposes_google_and_meta_ids_without_secret_token(): void
    {
        SiteSetting::setValue('google_ga4_id', 'G-TEST1234', 'google');
        SiteSetting::setValue('meta_pixel_id', '999888777', 'meta');
        SiteSetting::setValue('meta_capi_token', 'SECRET_TOKEN', 'meta');
        ServiceItem::create([
            'slug' => 'solar',
            'icon' => 'sun',
            'title' => ['en' => 'Solar', 'ar' => 'طاقة شمسية'],
            'description' => ['en' => 'PV systems', 'ar' => 'أنظمة شمسية'],
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/config')->assertOk();
        $response->assertJsonPath('data.integrations.google.ga4_measurement_id', 'G-TEST1234');
        $response->assertJsonPath('data.integrations.meta.pixel_id', '999888777');
        $response->assertJsonPath('data.integrations.meta.capi_enabled', true);
        $response->assertJsonPath('data.services.0.slug', 'solar');
        $this->assertStringNotContainsString('SECRET_TOKEN', $response->getContent());
    }

    public function test_admin_dashboard_requires_auth_and_loads_when_logged_in(): void
    {
        $adminPath = '/'.config('app.admin_path', 'lunchlab');

        // /admin is hidden (404) for security
        $this->get('/admin')->assertNotFound();

        $this->get($adminPath)->assertRedirect($adminPath.'/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get($adminPath)->assertOk();
        $this->actingAs($user)->get($adminPath.'/projects')->assertOk();
        $this->actingAs($user)->get($adminPath.'/media')->assertOk();
        $this->actingAs($user)->get($adminPath.'/enquiries')->assertOk();
        $this->actingAs($user)->get($adminPath.'/analytics')->assertOk();
        $this->actingAs($user)->get($adminPath.'/integrations')->assertOk();
        $this->actingAs($user)->get($adminPath.'/services')->assertOk();
    }

    public function test_security_headers_encrypted_token_honeypot_and_duplicate(): void
    {
        $adminPath = '/'.config('app.admin_path', 'lunchlab');

        // 1. Security Headers & SEO injection on /
        SiteSetting::setValue('seo_title', 'Custom SEO Title', 'seo');
        SiteSetting::setValue('seo_description', 'Custom SEO Desc', 'seo');
        $this->get('/')
            ->assertOk()
            ->assertSee('Custom SEO Title')
            ->assertSee('Custom SEO Desc');

        $this->get($adminPath.'/login')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // 2. Encrypted meta_capi_token in DB
        SiteSetting::setValue('meta_capi_token', 'MY_SECRET_TOKEN', 'meta');
        $raw = SiteSetting::where('key', 'meta_capi_token')->value('value');
        $this->assertNotEquals('MY_SECRET_TOKEN', $raw);
        $this->assertEquals('MY_SECRET_TOKEN', SiteSetting::getValue('meta_capi_token'));

        // 3. Honeypot ignores spam bots silently
        $this->postJson('/api/enquiries', [
            'name' => 'Bot',
            'email' => 'bot@spam.com',
            'details' => 'Buy now',
            '_hp' => 'http://spam.com',
        ])->assertCreated();
        $this->assertDatabaseMissing('enquiries', ['email' => 'bot@spam.com']);

        // 4. Duplicate project
        $user = User::factory()->create();
        $project = Project::create([
            'slug' => 'orig-proj',
            'category' => 'solar',
            'status' => 'completed',
            'title' => ['en' => 'Orig', 'ar' => 'أصل'],
            'summary' => ['en' => 'Sum', 'ar' => 'ملخص'],
            'description' => ['en' => 'Desc', 'ar' => 'وصف'],
            'city' => ['en' => 'Dubai', 'ar' => 'دبي'],
        ]);
        $this->actingAs($user)->post($adminPath.'/projects/'.$project->id.'/duplicate')->assertRedirect();
        $this->assertDatabaseCount('projects', 2);

        // 5. SEO: Sitemap.xml, Robots.txt & Server-side Project Meta Tags
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('orig-proj')
            ->assertSee('hreflang="ar"', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: '.$adminPath)
            ->assertSee('Sitemap:');

        $this->get('/projects/orig-proj')
            ->assertOk()
            ->assertSee('Orig')
            ->assertSee('BreadcrumbList')
            ->assertSee('ssr-project', false)
            ->assertSee('application/ld+json');

        $this->get('/projects/orig-proj?lang=ar')
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('أصل');

        $this->get('/?lang=ar')
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('ElectricalContractor')
            ->assertSee('FAQPage');
    }

    public function test_admin_optimization_buttons_and_frontend_inline_preload_work(): void
    {
        $adminPath = '/'.config('app.admin_path', 'lunchlab');

        // Unauthenticated requests are redirected to login
        $this->post($adminPath.'/optimize/images')->assertRedirect($adminPath.'/login');
        $this->post($adminPath.'/optimize/assets')->assertRedirect($adminPath.'/login');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post($adminPath.'/optimize/assets')
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->actingAs($user)
            ->post($adminPath.'/optimize/cache')
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFileExists(public_path('assets/css/style.css'));
        $this->assertFileExists(public_path('assets/js/pages.js'));

        // Frontend inlines config & projects to remove initial API waterfall
        $this->get('/')
            ->assertOk()
            ->assertSee('window.__INITIAL_CONFIG__', false)
            ->assertSee('window.__INITIAL_PROJECTS__', false);
    }

    public function test_home_content_cms_updates_hero_mode_stats_and_texts(): void
    {
        $adminPath = '/'.config('app.admin_path', 'lunchlab');
        $user = User::factory()->create();

        $this->actingAs($user)->get($adminPath.'/content')->assertOk();

        $this->actingAs($user)->post($adminPath.'/content', [
            'hero_mode' => 'slider',
            'hero_slider_interval' => 4,
            'new_slide_url' => 'https://example.com/slide1.jpg',
            'new_slide_title_en' => 'Custom Slide EN',
            'new_slide_title_ar' => 'عنوان الشريحة',
            'stats' => [
                ['value_en' => '9500+', 'value_ar' => '+9500', 'label_en' => 'Solar Plants', 'label_ar' => 'محطة شمسية'],
                ['value_en' => '600+', 'value_ar' => '+600', 'label_en' => 'Electrical', 'label_ar' => 'كهرباء'],
                ['value_en' => '7 Emirates', 'value_ar' => '7 إمارات', 'label_en' => 'Coverage', 'label_ar' => 'تغطية'],
                ['value_en' => '24/7', 'value_ar' => '24/7', 'label_en' => 'Support', 'label_ar' => 'دعم'],
            ],
            'texts' => [
                'hero_title' => ['en' => 'Powering UAE', 'ar' => 'طاقة للإمارات'],
            ],
        ])->assertRedirect()->assertSessionHas('success');

        $this->getJson('/api/config')
            ->assertOk()
            ->assertJsonPath('data.home.hero_mode', 'slider')
            ->assertJsonPath('data.home.hero_slides.0.image', 'https://example.com/slide1.jpg')
            ->assertJsonPath('data.home.stats.0.value_en', '9500+')
            ->assertJsonPath('data.home.texts.hero_title.ar', 'طاقة للإمارات');
    }
}
