<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ErrorPage;
use App\Models\User;
use App\Services\ErrorPageService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ProfileAndErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_profile_ajax_update_and_password_update_return_json_without_redirect(): void
    {
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('js-api-form', false);

        $this->actingAs($admin)
            ->patchJson(route('profile.update'), [
                'name' => 'Khayrul Shanto',
                'job_title' => 'Lead Software Architect',
                'email' => 'hello@khayrul.dev',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Profile updated successfully.')
            ->assertJsonPath('user.name', 'Khayrul Shanto')
            ->assertJsonPath('user.job_title', 'Lead Software Architect');

        $this->actingAs($admin)
            ->from(route('admin.profile.edit'))
            ->patch(route('profile.update'), [
                'name' => 'Khayrul Islam Shanto',
                'job_title' => 'Web Engineer & Laravel Team Lead',
                'email' => 'hello@khayrul.dev',
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success', 'Profile updated successfully.');

        $this->actingAs($admin)
            ->putJson(route('password.update'), [
                'current_password' => 'password',
                'password' => 'NewStrongPass#2026',
                'password_confirmation' => 'NewStrongPass#2026',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Password updated successfully.');
    }

    public function test_error_pages_seeded_editable_cached_and_previewable(): void
    {
        $this->assertSame(8, ErrorPage::count());

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.error-pages.index'))
            ->assertOk()
            ->assertSee('401')
            ->assertSee('403')
            ->assertSee('404')
            ->assertSee('419')
            ->assertSee('429')
            ->assertSee('500')
            ->assertSee('502')
            ->assertSee('503');

        foreach (ErrorPageService::CODES as $code) {
            $this->actingAs($admin)
                ->get(route('admin.error-pages.preview', $code))
                ->assertOk()
                ->assertSee((string) $code)
                ->assertSee('PREVIEW MODE');
        }

        // Update HTTP 404 via API and verify cache invalidation + live 404 rendering
        $token = $admin->createToken('err-test')->plainTextToken;

        $this->withToken($token)
            ->putJson('/api/v1/admin/error-pages/404', [
                'badge_text' => '// HTTP 404 · CUSTOM',
                'title' => 'Route missing in action.',
                'description' => 'Custom 404 message from admin CMS.',
                'primary_btn_text' => 'Return Home',
                'primary_btn_url' => '/',
                'secondary_btn_text' => 'Explore Work',
                'secondary_btn_url' => '/projects',
                'show_search' => true,
                'is_active' => true,
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Route missing in action.');

        $this->assertFalse(Cache::has(ErrorPageService::CACHE_KEY));

        $this->get('/definitely-missing-page-xyz')
            ->assertNotFound()
            ->assertSee('Route missing in action.')
            ->assertSee('Custom 404 message from admin CMS.');
    }
}
