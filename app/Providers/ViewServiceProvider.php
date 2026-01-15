<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void {
        View::composer('partials.header', function ($view) {

            if(!Auth::check()){
                return;
            }
            $comment_notifications = Auth::user()->commentNotifications()->get();
            $donation_notifications = Auth::user()->donationNotifications()->get();
            $update_notifications = Auth::user()->updateNotifications()->get();

            $notifications = collect();

            foreach ($comment_notifications as $n) {
            $notifications->push([
                'id' => $n->id,
                'type' => 'comment',
                'message' => $n->message,
                'date' => $n->date,
                'campaign_id' => $n->comment->id_campaign,
            ]);
            }

            foreach ($donation_notifications as $n) {
                $notifications->push([
                    'id' => $n->id,
                    'type' => 'donation',
                    'date' => $n->date,
                    'message' => $n->message,
                    'campaign_id' => $n->donation->id_campaign,
                ]);
            }   

            foreach ($update_notifications as $n){
                $notifications->push([
                    'id' =>  $n->id,
                    'type' => 'update',
                    'date' => $n->date,
                    'message' => $n->message,
                    'campaign_id' => $n->campaignUpdate->id_campaign,
                ]);
            }

            $notifications = $notifications
                ->sortByDesc('date')
                ->values();

            $view->with([
                'notifications' => $notifications
            ]);
        });
    }
}
