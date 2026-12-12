<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AdminPageController extends Controller
{
    /**
     * Render the admin dashboard or module view until full admin mastering.
     */
    public function dashboard(): View
    {
        return view('dashboard');
    }

    /**
     * Render an admin CRUD module page.
     */
    public function module(string $module = 'dashboard'): View
    {
        return view('dashboard', [
            'activeModule' => $module,
        ]);
    }
}
