<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AdminPageController extends Controller
{
    /**
     * Render the admin dashboard view.
     */
    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    /**
     * Render an admin CRUD module page.
     */
    public function module(string $module = 'dashboard'): View
    {
        return view('admin.dashboard', [
            'activeModule' => $module,
        ]);
    }
}
