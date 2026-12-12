<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Render the public portfolio home page.
     */
    public function home(): View
    {
        return view('frontend.home');
    }

    /**
     * Render the public about page.
     */
    public function about(): View
    {
        return view('frontend.about');
    }

    /**
     * Render the public services page.
     */
    public function services(): View
    {
        return view('frontend.services');
    }

    /**
     * Render the public projects listing page.
     */
    public function projects(): View
    {
        return view('frontend.projects');
    }

    /**
     * Render a project case study page.
     */
    public function projectDetails(string $slug): View
    {
        return view('frontend.project-details', [
            'slug' => $slug,
        ]);
    }

    /**
     * Render the public blog index page.
     */
    public function blog(): View
    {
        return view('frontend.blog');
    }

    /**
     * Render a single blog article page.
     */
    public function blogDetails(string $slug): View
    {
        return view('frontend.blog-details', [
            'slug' => $slug,
        ]);
    }

    /**
     * Render the digital products shop page.
     */
    public function shop(): View
    {
        return view('frontend.shop');
    }
}
