<?php

namespace App\Providers;

use App\Models\EarlyWarning;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer(['layouts.app', 'partials.sidebar', 'partials.topbar'], function ($view) {
            $activeSemester = Semester::active();
            $unreadWarningsCount = 0;
            $unreadWarnings = collect();

            $user = Auth::user();
            if ($user) {
                if ($user->role === User::ROLE_DOSEN_WALI) {
                    $query = EarlyWarning::with('student:id,name,nim_nidn')
                        ->where('advisor_id', $user->id)
                        ->where('is_read_by_advisor', false)
                        ->latest();
                    $unreadWarningsCount = (clone $query)->count();
                    $unreadWarnings = $query->take(5)->get();
                } elseif ($user->role === User::ROLE_MAHASISWA) {
                    $query = EarlyWarning::where('student_id', $user->id)
                        ->where('is_read_by_student', false)
                        ->latest();
                    $unreadWarningsCount = (clone $query)->count();
                    $unreadWarnings = $query->take(5)->get();
                }
            }

            $view->with([
                'sharedActiveSemester' => $activeSemester,
                'sharedUnreadWarningsCount' => $unreadWarningsCount,
                'sharedUnreadWarnings' => $unreadWarnings,
            ]);
        });
    }
}
