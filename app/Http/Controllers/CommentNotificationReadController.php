<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentNotificationReadController extends Controller
{
    public function markAsRead(Request $request, int $id)
    {
        $user = auth()->user();

        $user->commentNotifications()
            ->updateExistingPivot(
                $id,
                ['is_read' => 1]
            );

        return back();
    }

}
