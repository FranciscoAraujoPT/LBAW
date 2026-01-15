<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DonationNotificationReadController extends Controller
{
    public function markAsRead(Request $request, int $id)
    {
        $user = auth()->user();

        $user->donationNotifications()
            ->updateExistingPivot(
                $id,
                ['is_read' => 1]
            );

        return back();
    }
}
