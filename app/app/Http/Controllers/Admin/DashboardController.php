<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan data aktual untuk admin dan editor.
     */
    public function __invoke(Request $request): View
    {
        /** @var User $currentUser */
        $currentUser = $request->user();

        $newsTotal = News::query()->count();
        $newsPublished = News::query()->where('is_published', true)->count();
        $announcementsTotal = Announcement::query()->count();
        $announcementsPublished = Announcement::query()->where('is_published', true)->count();
        $galleryTotal = GalleryItem::query()->count();
        $programsTotal = StudyProgram::query()->count();

        $stats = [
            'news_total' => $newsTotal,
            'news_published' => $newsPublished,
            'news_draft' => $newsTotal - $newsPublished,
            'announcements_total' => $announcementsTotal,
            'announcements_published' => $announcementsPublished,
            'announcements_draft' => $announcementsTotal - $announcementsPublished,
            'gallery_total' => $galleryTotal,
            'programs_total' => $programsTotal,
            'gallery_and_programs' => $galleryTotal + $programsTotal,
            'facilities_total' => Facility::query()->count(),
            'branches_total' => Branch::query()->count(),
            'users_total' => $currentUser->isAdmin() ? User::query()->count() : null,
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestNews' => News::query()->latestFirst()->limit(5)->get(),
            'latestAnnouncements' => Announcement::query()->latestFirst()->limit(4)->get(),
        ]);
    }
}
