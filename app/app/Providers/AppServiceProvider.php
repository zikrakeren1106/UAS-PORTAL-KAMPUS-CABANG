<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use App\Policies\AnnouncementPolicy;
use App\Policies\BranchPolicy;
use App\Policies\FacilityPolicy;
use App\Policies\GalleryItemPolicy;
use App\Policies\NewsPolicy;
use App\Policies\StudyProgramPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * Pendaftaran policy dibuat eksplisit agar pemetaan model ke kebijakan
     * akses mudah ditelusuri dan tidak bergantung pada konvensi penamaan saja.
     */
    public function boot(): void
    {
        Gate::policy(Branch::class, BranchPolicy::class);
        Gate::policy(GalleryItem::class, GalleryItemPolicy::class);
        Gate::policy(News::class, NewsPolicy::class);
        Gate::policy(Announcement::class, AnnouncementPolicy::class);
        Gate::policy(StudyProgram::class, StudyProgramPolicy::class);
        Gate::policy(Facility::class, FacilityPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
