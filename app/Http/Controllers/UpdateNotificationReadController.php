<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UpdateNotificationReadController extends Controller
{
    public function markAsRead(Request $request, int $id)
    {
        $user = auth()->user();

        $user->updateNotifications()
            ->updateExistingPivot(
                $id,
                ['is_read' => 1]
            );

        return back();
    }
}
