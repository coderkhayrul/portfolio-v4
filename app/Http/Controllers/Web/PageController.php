<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('frontend.home');
    }

    public function about(): View
    {
        return view('frontend.about');
    }

    public function services(): View
    {
        return view('frontend.services');
    }

    public function projects(): View
    {
        return view('frontend.projects');
    }

    public function projectDetails(string $slug): View
    {
        return view('frontend.project-details', [
            'slug' => $slug,
        ]);
    }

    public function blog(): View
    {
        return view('frontend.blog');
    }

    public function blogDetails(string $slug): View
    {
        return view('frontend.blog-details', [
            'slug' => $slug,
        ]);
    }

    public function shop(): View
    {
        return view('frontend.shop');
    }
}
