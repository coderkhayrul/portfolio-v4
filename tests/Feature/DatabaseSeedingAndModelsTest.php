<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\DigitalProduct;
use App\Models\Experience;
use App\Models\Faq;
use App\Models\GithubRepo;
use App\Models\Media;
use App\Models\Message;
use App\Models\NewsletterCampaign;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeedingAndModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_seeder_populates_authentic_data_and_relationships(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'hello@khayrul.dev')->first();
        $this->assertNotNull($admin);
        $this->assertSame('Khayrul Islam Shanto', $admin->name);

        $this->assertSame('#c6f432', Setting::where('key', 'accent_color')->value('value'));
        $this->assertSame('01835-061968', Setting::where('key', 'contact_phone')->value('value'));
        $this->assertSame('coderkhayrul', Setting::where('key', 'github_username')->value('value'));
        $this->assertSame('Araihazar, Dhaka, Bangladesh', Setting::where('key', 'location')->value('value'));

        $this->assertSame(6, Page::count());
        $this->assertSame(6, Service::count());
        $this->assertSame(3, ServicePlan::count());
        $this->assertSame(4, Faq::count());
        $this->assertSame(10, Category::count());
        $this->assertSame(18, Tag::count());
        $this->assertSame(12, Project::count());
        $this->assertSame(10, Post::count());
        $this->assertSame(3, Comment::count());
        $this->assertSame(4, Experience::count());
        $this->assertSame(19, Skill::count());
        $this->assertSame(6, GithubRepo::count());
        $this->assertSame(4, DigitalProduct::count());
        $this->assertSame(3, Message::count());
        $this->assertSame(3, Subscriber::count());
        $this->assertSame(3, Media::count());
        $this->assertSame(4, ActivityLog::count());
        $this->assertSame(2, Redirect::count());
        $this->assertSame(1, NewsletterCampaign::count());

        $this->assertSame('Web Engineer & Laravel Team Lead', $admin->job_title);
        $this->assertSame('assets/frontend/img/profile.svg', $admin->avatar);

        $flagship = Project::where('slug', 'multi-vendor-marketplace')->first();
        $this->assertNotNull($flagship);
        $this->assertTrue($flagship->is_flagship);
        $this->assertNotNull($flagship->overview);
        $this->assertNotEmpty($flagship->constraints_json);
        $this->assertNotEmpty($flagship->approach_json);
        $this->assertNotNull($flagship->category);
        $this->assertGreaterThan(0, $flagship->categories->count());
        $this->assertGreaterThan(0, $flagship->tags->count());

        $featuredPost = Post::where('slug', 'structuring-large-laravel-projects')->first();
        $this->assertNotNull($featuredPost);
        $this->assertNotNull($featuredPost->category);
        $this->assertSame(3, $featuredPost->comments->count());
        $this->assertGreaterThan(0, $featuredPost->tags->count());
    }

    public function test_synchronized_schema_columns_casts_and_new_module_models_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $category = Category::where('slug', 'laravel')->firstOrFail();
        $category->update(['color' => '#ff2d20', 'sort_order' => 1]);
        $this->assertSame('#ff2d20', $category->fresh()->color);

        $page = Page::where('slug', 'home')->firstOrFail();
        $page->update([
            'template' => 'landing',
            'icon' => 'fa-solid fa-house',
            'focus_keyword' => 'laravel web engineer',
            'canonical_url' => 'https://khayrul.dev/',
            'allow_indexing' => true,
            'is_front_page' => true,
        ]);
        $this->assertTrue($page->fresh()->is_front_page);
        $this->assertTrue($page->fresh()->allow_indexing);

        $service = Service::firstOrFail();
        $service->update([
            'price' => '400.00',
            'price_unit' => 'one-time',
            'hide_price' => false,
            'show_home' => true,
            'meta_title' => 'Laravel Web Development',
        ]);
        $this->assertSame('400.00', $service->fresh()->price);

        $project = Project::where('is_flagship', true)->firstOrFail();
        $project->update([
            'team_size' => '4 People',
            'overview' => 'Full multi-vendor case study overview.',
            'constraints_json' => ['Launch in 4 months', 'Zero downtime'],
            'approach_json' => ['Service layer', 'Row locking'],
            'learnings' => 'Lock inventory rows inside transactions.',
            'show_home' => true,
            'meta_title' => 'Multi-Vendor Marketplace Case Study',
            'allow_indexing' => true,
        ]);
        $this->assertCount(2, $project->fresh()->constraints_json);
        $this->assertCount(2, $project->fresh()->approach_json);

        $experience = Experience::firstOrFail();
        $experience->update([
            'employment_type' => 'Full-time',
            'start_date' => '2024-03',
        ]);
        $this->assertSame('Full-time', $experience->fresh()->employment_type);

        $post = Post::firstOrFail();
        $parentComment = Comment::create([
            'post_id' => $post->id,
            'name' => 'Mahmud Hasan',
            'email' => 'mahmud@example.com',
            'website' => 'https://mahmud.dev',
            'body' => 'Great article!',
            'is_approved' => true,
            'status' => 'approved',
            'ip_address' => '103.112.0.41',
        ]);
        $reply = Comment::create([
            'post_id' => $post->id,
            'parent_id' => $parentComment->id,
            'name' => 'Khayrul Islam Shanto',
            'email' => 'hello@khayrul.dev',
            'body' => 'Thanks Mahmud!',
            'is_approved' => true,
            'status' => 'approved',
            'is_admin_reply' => true,
        ]);
        $this->assertSame(1, $parentComment->replies()->count());
        $this->assertTrue($reply->parent->is($parentComment));

        $message = Message::create([
            'source' => 'hire',
            'name' => 'Tanvir Ahmed',
            'email' => 'tanvir@urbanwear.com',
            'subject' => 'Urban Wear online store',
            'label' => 'E-Commerce',
            'budget' => '$2k – $5k',
            'message' => 'Need a multi-vendor store.',
            'folder' => 'inbox',
            'is_starred' => true,
            'lead_status' => 'New',
            'replies_json' => [['body' => 'Replied with quote']],
            'meta_json' => ['engagement' => 'project', 'services' => ['E-Commerce']],
        ]);
        $this->assertTrue($message->is_starred);
        $this->assertSame('project', $message->meta_json['engagement']);

        $plan = ServicePlan::create([
            'name' => 'Business',
            'subtitle' => 'For growing businesses',
            'price' => '$999',
            'price_note' => 'one-time',
            'is_popular' => true,
            'features_json' => ['Laravel admin panel', 'Payment gateway integration'],
            'sort_order' => 2,
            'is_active' => true,
        ]);
        $this->assertTrue($plan->is_popular);
        $this->assertCount(2, $plan->features_json);

        $faq = Faq::create([
            'question' => 'How do payments work?',
            'answer' => '40% advance, 40% milestone, 20% launch.',
            'group' => 'services',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $this->assertTrue($faq->is_active);

        $redirect = Redirect::create([
            'from_path' => '/legacy-work',
            'to_path' => '/projects',
            'status_code' => 301,
            'hits' => 124,
            'is_active' => true,
        ]);
        $this->assertSame(301, $redirect->status_code);

        $campaign = NewsletterCampaign::create([
            'subject' => 'New Laravel Architecture Guide',
            'post_id' => $post->id,
            'body' => 'Check out the latest guide.',
            'status' => 'sent',
            'recipients_count' => 22,
            'sent_at' => now(),
        ]);
        $this->assertTrue($campaign->post->is($post));

        $paths = collect()
            ->merge(Project::pluck('thumbnail'))
            ->merge(Post::pluck('cover_image'))
            ->merge(Service::pluck('cover_image'))
            ->merge(DigitalProduct::pluck('thumbnail'))
            ->merge(Media::pluck('file_path'))
            ->merge(User::pluck('avatar'))
            ->filter()
            ->unique();

        foreach ($paths as $relativePath) {
            $this->assertFileExists(public_path($relativePath), "Missing seeded asset: {$relativePath}");
        }
    }
}
