<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use Illuminate\View\View;

class NewsPostController extends Controller
{
    public function index(): View
    {
        return view('admin.news.index', [
            'newsPosts' => NewsPost::query()->latest('published_at')->latest()->paginate(10),
        ]);
    }
}
