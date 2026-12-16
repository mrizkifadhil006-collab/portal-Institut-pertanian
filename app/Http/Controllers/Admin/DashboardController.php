<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Announcement;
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
                'announcements' => Announcement::query()->count(),
                'users' => User::query()->count(),
            ],
            'recentNews' => NewsPost::query()->latest('published_at')->latest()->limit(5)->get(),
            'recentAchievements' => Achievement::query()->latest('published_at')->latest()->limit(5)->get(),
            'recentAnnouncements' => Announcement::query()->latest('published_at')->latest()->limit(3)->get(),
        ]);
    }
}
