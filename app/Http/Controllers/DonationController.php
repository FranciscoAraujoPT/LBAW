<?php

namespace App\Http\Controllers;


use App\Models\Campaign;
use App\Models\Donation;
use App\Models\DonationNotification;
use App\Events\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\CampaignGoalReachedMail;

class DonationController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Campaign $campaign)
    {
        $donation= new Donation();
        $donation->campaign()->associate($campaign);  //mesmo que fazer $donation->id_campaign = $campaign->id

        Gate::authorize('donate', $donation);

        return view('pages.donations.create', [
            'campaign' => $campaign,
        ]);  
    }

    public function store(Request $request, Campaign $campaign){

        $donation= new Donation();
        $donation->campaign()->associate($campaign);
        
        Gate::authorize('donate',$donation);
        
        $validatedData = $request->validate([
            'value' => 'required|numeric|min:0.01|', 
            'type' => 'required|in:Visible,Anonymous'
        ]);

        $value = $validatedData['value'];
        $type = $validatedData['type'];

        $remaining = $campaign->goal - $campaign->raised;

        if ($value > $remaining) {
            return back()->withErrors(['value' => "You can only donate up to " . number_format($remaining, 2) . "€."])->withInput();
        }

        $goalWasReached = false;

        $donation = null;

        DB::transaction(function () use ($campaign, $value, $type, &$donation) {

            $donation = Donation::create([
                'id_campaign' => $campaign->id,
                'id_user' => auth()->id(), 
                'date' => now(),
                'value' => $value,
                'type' => $type,
            ]);
           
        });

        if ($value >= $remaining) {
            $goalWasReached = true;
        }

        if ($goalWasReached) {
            Mail::to($campaign->user->email)->send(new CampaignGoalReachedMail($campaign));
        }

        $donationId = $donation->id; 

        $notification = DonationNotification::where('id_donation', $donationId)
            ->first();

        event(new Notification($campaign->id_user, $notification->message));

        return redirect()->route('campaigns.show', $campaign)
                         ->with('success', "Thank-you for your contribution!");
    }
    
}
