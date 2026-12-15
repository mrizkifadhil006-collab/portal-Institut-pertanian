<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = [
            ['title' => 'Jadwal Her-Registrasi Semester Gasal 2026/2027', 'date' => '10 Mei 2026', 'status' => 'Terbit'],
            ['title' => 'Pengumuman Beasiswa Unggulan Republik 2026', 'date' => '5 Mei 2026', 'status' => 'Terbit'],
            ['title' => 'Pemeliharaan Sistem SIAKAD Terjadwal', 'date' => '28 Apr 2026', 'status' => 'Terbit'],
        ];

        return view('admin.announcements.index', [
            'announcements' => $announcements,
        ]);
    }
}
