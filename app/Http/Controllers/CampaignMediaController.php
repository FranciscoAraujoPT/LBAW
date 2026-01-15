<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CampaignMediaController extends Controller
{
    public function store(Request $request, Campaign $campaign){
        $media = $campaign->media()->make();

        Gate::authorize('create', $media);

        $validated = $request->validate([
            'media' => 'required|file|max:2048|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi',
        ]);

        try {
            $media->media = $validated['media']->store('campaigns', 'public');
            $media->save();

            return back()->withSuccess('Media uploaded successfully');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'media' => 'Could not upload media: ' . $e->getMessage(),
            ]);
        }
    }


    public function destroy(CampaignMedia $media){
        Gate::authorize('delete', $media);

        try {
            $media->delete();

            return back()->with('success', 'Media deleted successfully');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'delete' => 'Could not delete media: ' . $e->getMessage(),
            ]);
        }
    }

    public function index(Campaign $campaign){
        $mediaItems = $campaign->media()->get()->map(function ($media) {
            return [
                'mediaId' => $media->id,
                'path' => $media->media,
            ];
        });

        return response()->json(['data' => $mediaItems], 200);
    }

}

