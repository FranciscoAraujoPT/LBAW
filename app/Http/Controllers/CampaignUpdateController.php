<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use App\Models\Campaign;
use App\Models\CampaignUpdate;
use App\Models\UpdateNotification;
use App\Events\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\CampaignUpdateMail;

class CampaignUpdateController extends Controller
{
    public function store(Request $request, Campaign $campaign)
    {
        $update = $campaign->updates()->make([
            'id_user' => Auth::id(),
            'date' => date('Y-m-d'),
        ]);
        
        Gate::authorize('create', $update);

        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        try{
            $update->title = $validated['title'];
            $update->description = $validated['description'];
            $update->save();

            $followers = $campaign->followers;

            $notification = UpdateNotification::where('id_update', $update->id)->first();

            /*foreach ($followers as $user) {
                Mail::to($user->email)->send(new CampaignUpdateMail($campaign, $update));
            }*/
            
            foreach ($followers as $user){
                event(new Notification($user->id, $notification->message));
            }
            
            return back()->withSuccess('Update uploaded successfully');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'create' => 'Could not upload update: ' . $e->getMessage(),
            ]);
        }
    }

    public function index(Campaign $campaign){

        $updates = $campaign->updates()->get()->map(function ($update) {
            return [
                'updateId' => $update->id,
                'title' => $update->title,
                'description' => $update->description,
                'date' => $update->date,
            ];
        });
        return response()->json(['data' => $updates], 200);
    }


}

