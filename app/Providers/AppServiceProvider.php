<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Notice;
use Illuminate\Support\Facades\Auth;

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
     */
    public function boot(): void
    {
        // View Composer ব্যবহার করে সব পেজে ডাটা পাঠানো
        View::composer('*', function ($view) {

            // ডাটাবেজ কোয়েরি অপটিমাইজ করার জন্য চেক
            if (Auth::check()) {
                $user = Auth::user();

                // যদি ইউজারের মেস আইডি থাকে তবেই নোটিশ আনবে
                if ($user->mess_id) {
                    $notices = Notice::where('mess_id', $user->mess_id)
                        ->latest()
                        ->take(5)
                        ->get();
                } else {
                    $notices = collect();
                }
            } else {
                $notices = collect();
            }

            // 'notices' ভেরিয়েবলটি সব ভিউতে পাঠিয়ে দেওয়া হচ্ছে
            $view->with('notices', $notices);
        });
    }
}
