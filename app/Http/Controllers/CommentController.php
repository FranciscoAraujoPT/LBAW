<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Campaign;
use App\Events\Notification;
use App\Models\CommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\PostComment;

class CommentController extends Controller
{
    /**
     * Store a new comment in the database
     */
    public function store(Request $request, Campaign $campaign)
    {
        // Must be logged in
        if (!Auth::check()) {
            abort(403, 'You must be logged in to comment.');
        }

        // Validation
        $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        // Create comment
        $comment = Comment::create([
            'text' => $request->text,
            'date' => now(),
            'status' => 'Visible',
            'id_campaign' => $campaign->id,
            'id_user' => Auth::id(),
        ]);

        $commentId = $comment->id;

        $notification = CommentNotification::where('id_comment', $commentId)
            ->first();

        event(new Notification($campaign->id_user, $notification->message));

        return redirect()
            ->route('campaigns.show', $campaign->id)
            ->with('success', 'Comment added!');
    }

    /**
     * Delete a comment (only the owner)
     */
    public function destroy(Comment $comment)
    {
        if (Auth::id() !== $comment->id_user) {
            abort(403, "You are not allowed to delete this comment.");
        }

        $comment->update([
            'status' => 'Deleted'
        ]);

        return back()->with('success', 'Comment deleted.');
    }
}
