<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\NewsPost;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'news' => NewsPost::query()->count(),
                'achievements' => Achievement::query()->count(),
                'users' => User::query()->count(),
            ],
            'recentNews' => NewsPost::query()->latest('published_at')->latest()->limit(5)->get(),
        ]);
    }
}
