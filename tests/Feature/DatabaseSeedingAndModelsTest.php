<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\DigitalProduct;
use App\Models\Experience;
use App\Models\GithubRepo;
use App\Models\Media;
use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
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
        $this->assertSame(10, Category::count());
        $this->assertSame(18, Tag::count());
        $this->assertSame(12, Project::count());
        $this->assertSame(10, Post::count());
        $this->assertSame(2, Comment::count());
        $this->assertSame(4, Experience::count());
        $this->assertSame(19, Skill::count());
        $this->assertSame(6, GithubRepo::count());
        $this->assertSame(4, DigitalProduct::count());
        $this->assertSame(3, Message::count());
        $this->assertSame(3, Subscriber::count());
        $this->assertSame(3, Media::count());
        $this->assertSame(4, ActivityLog::count());

        $flagship = Project::where('slug', 'multi-vendor-marketplace')->first();
        $this->assertNotNull($flagship);
        $this->assertTrue($flagship->is_flagship);
        $this->assertNotNull($flagship->category);
        $this->assertGreaterThan(0, $flagship->categories->count());
        $this->assertGreaterThan(0, $flagship->tags->count());

        $featuredPost = Post::where('slug', 'structuring-large-laravel-projects')->first();
        $this->assertNotNull($featuredPost);
        $this->assertNotNull($featuredPost->category);
        $this->assertSame(2, $featuredPost->comments->count());
        $this->assertGreaterThan(0, $featuredPost->tags->count());
    }
}
