<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicPagesAndMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_header_menu_reorder_updates_live_frontend_navbar(): void
    {
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('pages-test')->plainTextToken;

        $projects = Page::where('slug', 'projects')->firstOrFail();
        $about = Page::where('slug', 'about')->firstOrFail();
        $home = Page::where('slug', 'home')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.pages.index'))
            ->assertOk()
            ->assertSee('headerMenuSortable', false)
            ->assertSee('Sortable.min.js', false);

        // Move Projects before About in the header navbar
        $this->withToken($token)
            ->postJson('/api/v1/admin/pages/reorder-header', [
                'ordered_ids' => [$home->id, $projects->id, $about->id],
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Header menu order updated!');

        $html = $this->get('/')->assertOk()->getContent();
        $projectsPos = strpos($html, '>Projects</a>');
        $aboutPos = strpos($html, '>About</a>');

        $this->assertNotFalse($projectsPos);
        $this->assertNotFalse($aboutPos);
        $this->assertLessThan($aboutPos, $projectsPos);
    }

    public function test_custom_page_creation_renders_on_frontend_and_system_pages_protected(): void
    {
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('custom-page-test')->plainTextToken;

        $home = Page::where('slug', 'home')->firstOrFail();
        $this->withToken($token)
            ->deleteJson("/api/v1/admin/pages/{$home->id}")
            ->assertForbidden();

        $res = $this->withToken($token)
            ->postJson('/api/v1/admin/pages', [
                'title' => 'Privacy Policy',
                'menu_label' => 'Privacy',
                'slug' => 'privacy-policy',
                'hero_badge' => '// LEGAL',
                'hero_title' => 'Privacy Policy',
                'hero_subtitle' => 'How your data is handled safely.',
                'content_blocks' => ['body' => 'We respect your privacy completely.'],
                'show_in_header' => false,
                'show_in_footer' => true,
                'is_active' => true,
            ])
            ->assertCreated();

        $this->get('/page/privacy-policy')
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('We respect your privacy completely.');

        $pageId = $res->json('data.id');
        $this->withToken($token)
            ->deleteJson("/api/v1/admin/pages/{$pageId}")
            ->assertOk();
    }
}
