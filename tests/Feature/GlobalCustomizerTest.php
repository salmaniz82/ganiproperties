<?php
namespace Tests\Feature;
use App\Models\User;
use App\Services\PageCustomizerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class GlobalCustomizerTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_groups_preserve_links_and_isolate_draft_changes(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $service = app(PageCustomizerService::class);
        $path = 'page-customizer/templates/global-footer.json';
        $template = $service->readTemplate($path);
        $this->assertSame(['logo', 'company', 'social-links', 'navigation', 'helpful-links', 'contact', 'copyright'], $template['order']);
        $template['sections']['navigation']['data']['items'][] = ['label' => 'New footer destination', 'url' => '/about'];
        array_shift($template['sections']['social-links']['data']['items']);
        $this->postJson('/dashboard/site/footer/template', $template)->assertOk();
        $this->get('/')->assertOk()->assertDontSee('New footer destination');
        $this->get('/dashboard/site/footer/preview')->assertOk()->assertSee('New footer destination')->assertSee('data-updates-open', false);
        $this->postJson('/dashboard/site/footer/publish')->assertOk();
        $this->get('/')->assertOk()->assertSee('New footer destination');
        $this->assertCount(1, $service->revisions($path));
        $legacy = ['order' => ['footer'], 'sections' => ['footer' => ['type' => 'global-footer', 'data' => ['setting_27' => 'Saved company', 'setting_32' => 'Saved link', 'setting_3' => '/saved-link']]]];
        $service->writeDraft($path, $legacy);
        $upgraded = $service->readDraftTemplate($path);
        $this->assertSame('Saved company', $upgraded['sections']['company']['data']['title']);
        $this->assertSame('/saved-link', $upgraded['sections']['navigation']['data']['items'][0]['url']);
    }

    public function test_legacy_headers_upgrade_without_losing_saved_navigation(): void
    {
        Storage::fake('local');
        $path = 'page-customizer/templates/global-header.json';
        Storage::disk('local')->put($path, json_encode(['name' => 'Header', 'order' => ['header'], 'sections' => ['header' => ['type' => 'global-header', 'data' => ['setting_20' => 'Saved desktop label', 'setting_3' => '/saved-desktop', 'setting_28' => 'Saved mobile label', 'setting_9' => '/saved-mobile']]]]));
        $service = app(PageCustomizerService::class);
        $template = $service->readTemplate($path);
        $this->assertSame('Saved desktop label', $template['sections']['main-navigation']['data']['items'][0]['label']);
        $this->assertSame('/saved-mobile', $template['sections']['mobile-menu']['data']['items'][0]['url']);
        $this->assertStringContainsString('Saved desktop label', $service->renderGlobal('header'));
        $this->assertStringContainsString('Saved mobile label', $service->renderGlobal('header'));
    }

    public function test_homepage_sections_keep_live_properties_and_private_drafts(): void
    {
        Storage::fake('local');
        $this->seed(\Database\Seeders\HomePageSeeder::class);
        $page = \App\Models\Page::where('slug', 'home')->firstOrFail();
        \App\Models\Property::create(['title' => 'Live Balham Home', 'slug' => 'live-balham-home', 'reference' => 'LIVE1', 'intent' => 'rent', 'status' => 'To let', 'postcode' => 'SW12', 'summary' => 'A live listing.', 'area' => 'Balham', 'type' => 'Flat', 'listing_type' => 'rent', 'price' => 2000, 'is_published' => true]);
        \App\Models\Property::where('slug', 'live-balham-home')->update(['published_at' => now()->addMinute()]);
        $response = $this->get('/')->assertOk();
        $this->assertTrue(str_contains($response->getContent(), 'Live Balham Home'), strip_tags(substr($response->getContent(), strpos($response->getContent(), 'id="listings"'), 2500)));
        $response->assertSee('data-property-filter', false);
        $this->get('/?location=Tooting')->assertOk()->assertDontSee('Live Balham Home');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/dashboard/pages')->assertOk()->assertDontSee('Header customizer')->assertSee('Homepage');
        $this->get('/dashboard/site')->assertOk()->assertSee('Header')->assertSee('Footer')->assertSee('Customizer');
        $service = app(PageCustomizerService::class);
        $template = $service->readTemplate($page->customizer_template);
        $template['sections']['search-banner']['data']['heading'] = 'Private homepage heading';
        $this->assertSame('property-filter', $template['sections']['property-filter']['type']);
        $this->assertSame('card-grid', $template['sections']['benefit-grid']['type']);
        $this->assertSame('image-content', $template['sections']['image-introduction']['type']);
        $this->assertSame('testimonials', $template['sections']['review-grid']['type']);
        $this->assertSame('cta-banner', $template['sections']['valuation-banner']['type']);
        $this->getJson('/dashboard/pages/'.$page->id.'/customizer/schema')->assertOk()
            ->assertJsonFragment(['id' => 'card-grid'])->assertJsonFragment(['id' => 'image-content'])
            ->assertJsonFragment(['id' => 'testimonials'])->assertJsonFragment(['id' => 'cta-banner'])
            ->assertJsonMissing(['id' => 'benefit-grid'])->assertJsonMissing(['id' => 'review-grid']);
        $template['sections']['property-filter']['disabled'] = true;
        $template['sections']['search-banner']['data']['buttons'] = [['label' => 'Draft hero button', 'url' => '/contact', 'style' => 'outline']];
        $this->postJson('/dashboard/pages/'.$page->id.'/customizer/template', $template)->assertOk();
        $this->get('/')->assertDontSee('Private homepage heading');
        $this->get('/dashboard/pages/'.$page->id.'/customizer/preview')->assertOk()->assertSee('Private homepage heading')->assertSee('Live Balham Home')->assertSee('Draft hero button')->assertDontSee('data-property-filter', false);
        $template['sections']['bad'] = ['type' => 'global-header', 'data' => []];
        $this->postJson('/dashboard/pages/'.$page->id.'/customizer/template', $template)->assertUnprocessable();
    }

    public function test_global_layout_drafts_are_isolated_until_publish(): void
    {
        Storage::fake('local');
        $this->get('/dashboard/site/header')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/dashboard/site/header')->assertOk();
        $this->get('/dashboard/site/footer')->assertOk();
        $service = app(PageCustomizerService::class);
        $template = $service->readTemplate('page-customizer/templates/global-header.json');
        $this->assertSame(['logo', 'main-navigation', 'mobile-menu', 'right-cta'], $template['order']);
        $template['sections']['main-navigation']['data']['items'][] = ['label' => 'Draft global navigation', 'url' => '/contact'];
        $this->assertCount(2, $template['sections']['right-cta']['data']['items']);
        $template['sections']['right-cta']['data']['items'] = [['label' => 'Draft CTA action', 'url' => '/contact']];
        array_shift($template['sections']['mobile-menu']['data']['items']);
        $this->getJson('/dashboard/site/header/schema')->assertOk()->assertJsonCount(4, 'sections')->assertJsonFragment(['type' => 'array', 'label' => 'Menu items', 'item' => ['label' => ['type' => 'text', 'label' => 'Label'], 'url' => ['type' => 'text', 'label' => 'URL']]]);
        $this->postJson('/dashboard/site/header/template', $template)->assertOk();
        $this->get('/')->assertOk()->assertDontSee('Draft global navigation');
        $this->get('/dashboard/site/header/preview')->assertOk()->assertSee('Draft global navigation')->assertSee('Draft CTA action');
        $this->postJson('/dashboard/site/header/publish')->assertOk();
        $this->get('/')->assertOk()->assertSee('Draft global navigation');
        $this->assertCount(1, $service->revisions('page-customizer/templates/global-header.json'));
        $this->getJson('/dashboard/site/footer/schema')->assertOk()->assertJsonCount(6, 'sections');
        $this->assertArrayNotHasKey('page-customizer/templates/global-header.json', $service->templateOptions());
    }
}
