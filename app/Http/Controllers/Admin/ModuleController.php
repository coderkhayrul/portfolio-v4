<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Blog\CommentService;
use App\Services\Blog\NewsletterService;
use App\Services\Blog\PostService;
use App\Services\Career\ExperienceService;
use App\Services\Career\ServiceOfferingService;
use App\Services\Career\SkillService;
use App\Services\Engagement\MailDispatchService;
use App\Services\Engagement\MessageService;
use App\Services\Portfolio\CategoryTagService;
use App\Services\Portfolio\ProductService;
use App\Services\Portfolio\RepositoryService;
use App\Services\System\DynamicMailConfigService;
use App\Services\System\MediaService;
use App\Services\System\PageService;
use App\Services\System\SeoService;
use App\Services\System\SettingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function pages(PageService $pages): View
    {
        return view('admin.pages.index', [
            'pages' => $pages->all(),
        ]);
    }

    public function services(ServiceOfferingService $services): View
    {
        return view('admin.services.index', [
            'services' => $services->list(),
        ]);
    }

    public function taxonomies(CategoryTagService $categoryTags): View
    {
        return view('admin.taxonomies.index', [
            'categories' => $categoryTags->listCategories(),
            'tags' => $categoryTags->listTags(),
        ]);
    }

    public function experiences(ExperienceService $experiences, SettingService $settings): View
    {
        return view('admin.experiences.index', [
            'experiences' => $experiences->list(),
            'settings' => $settings->keyValueMap(),
        ]);
    }

    public function skills(SkillService $skills): View
    {
        return view('admin.skills.index', [
            'skills' => $skills->list(),
        ]);
    }

    public function repositories(RepositoryService $repositories, SettingService $settings): View
    {
        return view('admin.repositories.index', [
            'repositories' => $repositories->list(),
            'settings' => $settings->keyValueMap(),
        ]);
    }

    public function products(ProductService $products, SettingService $settings): View
    {
        return view('admin.products.index', [
            'products' => $products->list(),
            'settings' => $settings->keyValueMap(),
        ]);
    }

    public function messages(MessageService $messages, MailDispatchService $mailDispatch): View
    {
        return view('admin.messages.index', [
            'messages' => $messages->paginate(null, 50),
            'folderCounts' => $messages->folderCounts(),
            'quickContacts' => $mailDispatch->quickContacts(),
            'outboundEmails' => $mailDispatch->recentOutbound(30),
        ]);
    }

    public function comments(CommentService $comments, PostService $posts, SettingService $settings): View
    {
        return view('admin.comments.index', [
            'comments' => $comments->paginate(null, 50),
            'statusCounts' => $comments->statusCounts(),
            'posts' => $posts->paginate(['status' => 'published'], 50),
            'settings' => $settings->keyValueMap(),
        ]);
    }

    public function subscribers(NewsletterService $newsletter, PostService $posts): View
    {
        return view('admin.subscribers.index', [
            'subscribers' => $newsletter->paginate(50),
            'stats' => $newsletter->stats(),
            'latestPosts' => $posts->paginate(['status' => 'published'], 10),
        ]);
    }

    public function media(MediaService $media): View
    {
        return view('admin.media.index', [
            'mediaItems' => $media->paginate(48),
            'stats' => $media->stats(),
        ]);
    }

    public function seo(SeoService $seo, MediaService $media, SettingService $settings): View
    {
        return view('admin.seo.index', array_merge($seo->overview(), [
            'mediaStats' => $media->stats(),
            'settings' => $settings->keyValueMap(),
        ]));
    }

    public function profile(Request $request, SettingService $settings): View
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
            'settings' => $settings->keyValueMap(),
        ]);
    }

    public function settings(SettingService $settings, DynamicMailConfigService $mailConfig): View
    {
        return view('admin.settings.index', [
            'settings' => $settings->all()->groupBy('group'),
            'settingMap' => $settings->keyValueMap(),
            'mailSettings' => $mailConfig->forForm(),
        ]);
    }
}
