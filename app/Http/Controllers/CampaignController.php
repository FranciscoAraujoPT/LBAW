<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\TempMedia;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    /**
     * Browse all active campaigns
     */
    public function index(Request $request)
    {
        $query = Campaign::with(['user', 'media'])
            ->when(!Auth::check() || !Auth::user()->admin()->exists(), function ($q) {
                $q->where('status', 'Active')
                ->whereDate('expiry_date', '>=', today());
            });

        $randomCampaign = Campaign::query()->where('status', 'Active')
            ->whereDate('expiry_date', '>=', today())
            ->inRandomOrder()
            ->first();

        // Category filter
        if ($request->category) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('id_category', $request->category);
            });
        }
        // Fetch campaigns
        $campaigns = $query->paginate(9);

        // Fetch categories for the dropdown
        $categories = Category::all();

        $motivational_messages = [
            ['title' => 'Small Acts Create Big Change', 'subtitle' => 'Your contribution can shape someone\'s tomorrow.'],
            ['title' => 'Be the Spark of Hope', 'subtitle' => 'Every campaign starts with someone who cares.'],
            ['title' => 'Together, We Make a Difference', 'subtitle' => 'Join a community committed to positive impact.'],
            ['title' => 'Change Starts Here', 'subtitle' => 'Turn compassion into meaningful action.'],
            ['title' => 'Your Help Matters', 'subtitle' => 'Even the smallest gesture can brighten lives.'],
            ['title' => 'Inspire, Support, Empower', 'subtitle' => 'Stand behind causes you believe in.'],
            ['title' => 'A Better World Begins With You', 'subtitle' => 'Start something impactful today.'],
            ['title' => 'Hope Is Stronger When Shared', 'subtitle' => 'Join others in lifting up those in need.'],
            ['title' => 'Give a Little, Help a Lot', 'subtitle' => 'Your kindness fuels important missions.'],
            ['title' => 'Together, We Rise', 'subtitle' => 'Support campaigns that uplift communities.'],
            ['title' => 'Your Voice Can Make a Difference', 'subtitle' => 'Every action counts—start with one step.'],
            ['title' => 'Help Build Brighter Futures', 'subtitle' => 'Your generosity sparks new opportunities.'],
            ['title' => 'Make Today Count', 'subtitle' => 'Create impact that lasts far beyond this moment.'],
            ['title' => 'Support What Matters', 'subtitle' => 'Stand with causes that inspire you.'],
            ['title' => 'The World Needs More Kindness', 'subtitle' => 'Be part of a movement that brings people together.'],
            ['title' => 'Empathy in Action', 'subtitle' => 'Extend a hand to those who need it most.'],
            ['title' => 'Be the Change You Want to See', 'subtitle' => 'Lead with compassion, inspire with action.'],
            ['title' => 'Together We Can Do Great Things', 'subtitle' => 'Every donation fuels meaningful progress.'],
            ['title' => 'Your Support Lights the Way', 'subtitle' => 'Hope grows stronger with each contribution.'],
            ['title' => 'Make Hope Happen', 'subtitle' => 'Turn caring thoughts into powerful impact.'],
            ['title' => 'Stand Up for Good', 'subtitle' => 'Lift others up with generosity and compassion.'],
            ['title' => 'Kindness Starts Here', 'subtitle' => 'One small act can change an entire life.'],
            ['title' => 'Give Love. Give Hope.', 'subtitle' => 'Your support brings comfort and strength.'],
            ['title' => 'Help Create Real Change', 'subtitle' => 'Empower communities through meaningful support.'],
            ['title' => 'Together, We Heal', 'subtitle' => 'Support those rebuilding their lives.'],
            ['title' => 'Lift Someone Today', 'subtitle' => 'A better world starts with a giving heart.'],
            ['title' => 'Your Compassion Makes a Difference', 'subtitle' => 'Be a part of someone\'s story of hope.'],
            ['title' => 'Give Strength, Give Support', 'subtitle' => 'Your contribution helps families and communities thrive.'],
            ['title' => 'Believe in Better', 'subtitle' => 'Together, we can create lasting change.'],
            ['title' => 'Real Impact Starts With You', 'subtitle' => 'Your involvement shapes a brighter future.'],
            ['title' => 'Help Bring Dreams to Life', 'subtitle' => 'Support campaigns that transform lives.'],
            ['title' => 'Make Kindness Go Further', 'subtitle' => 'Every shared effort helps build stronger communities.'],
            ['title' => 'Be Part of Something Meaningful', 'subtitle' => 'Your support fuels powerful stories of hope.'],
            ['title' => 'Good Things Grow When You Give', 'subtitle' => 'Plant seeds of hope in someone\'s life.'],
            ['title' => 'Hope Begins With a Helping Hand', 'subtitle' => 'Support causes that create long-lasting change.'],
            ['title' => 'Care Creates Change', 'subtitle' => 'Your generosity inspires progress and healing.'],
            ['title' => 'Lift Up a Cause You Believe In', 'subtitle' => 'Join others making a positive difference.'],
            ['title' => 'Every Action Matters', 'subtitle' => 'Even small contributions create big impact.'],
            ['title' => 'Support Makes Anything Possible', 'subtitle' => 'Together, we build a future filled with hope.'],
            ['title' => 'Give With Purpose', 'subtitle' => 'Your actions create hope, opportunity, and change.'],
        ];

        $motivational_message = $motivational_messages[array_rand($motivational_messages)];

        return view('pages.campaigns.index', compact('campaigns', 'categories', 'motivational_message', 'randomCampaign'));
    }

    /**
     * View single campaign details
     */
    public function show(Campaign $campaign): View
    {
        $isAdmin = Auth::check() && Auth::user()->admin()->exists();

        // Block non-admins from seeing blocked campaigns
        if (!$isAdmin && $campaign->status !== 'Active') {
            abort(404);
        }

        if ($isAdmin) {
            $campaign->load([
                'categories',
                'user',
                'commentsAdmin.user',
                'donations.user',
                'updates'
            ]);

            $comments = $campaign->commentsAdmin;
        } else {
            $campaign->load([
                'categories',
                'user',
                'comments.user',
                'donations.user',
                'updates'
            ]);

            $comments = $campaign->comments;
        }

        return view('pages.campaigns.show', [
            'campaign' => $campaign,
            'updates' => $campaign->updates,
            'comments' => $comments,
            'donations' => $campaign->donations,
        ]);
    }

    /**
     * Search campaigns
     */
    public function search(Request $request): View
    {
        $query = trim($request->input('q'));
        $category = $request->input('category');

        $campaignsQuery = Campaign::query()->with(['media', 'categories', 'user']);

        if (!Auth::check() || !Auth::user()->admin()->exists()) {
            $campaignsQuery
                ->where('status', 'Active')
                ->whereDate('expiry_date', '>=', today());
        }

        if ($category) {
            $campaignsQuery->whereHas('categories', function ($campQ) use ($category) {
                $campQ->where('category.id', $category);
            });
        }

        if ($query !== '') {
            $ts_query = collect(explode(' ', $query))
                ->filter()
                ->map(fn ($t) => $t . ':*')
                ->implode(' & ');

            $campaignsQuery
                ->whereRaw(
                    "tsvectors @@ to_tsquery('english', ?)",
                    [$ts_query]
                )
                ->selectRaw(
                    "*, ts_rank(tsvectors, to_tsquery('english', ?)) AS rank",
                    [$ts_query]
                )
                ->orderByDesc('rank');
        } else {
            $campaignsQuery->orderBy('post_date', 'desc');
        }

        $campaigns = $campaignsQuery
            ->paginate(9)
            ->withQueryString();

        $categories = Category::all();

        return view('pages.campaigns.search', compact('campaigns', 'query', 'categories', 'category'));
    }



    /**
     * Show form for creating a new campaign
     */
    public function showCreateCampaignForm()
    {
        Gate::authorize('create', Campaign::class);
        $categories = Category::all();

        $tempMedia = TempMedia::where('id_user', Auth::id())->get();

        return view('pages.campaigns.create', compact('categories', 'tempMedia'));
    }

    /**
     * Store a new campaign in the database
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Campaign::class);

        $validated = $request->validate([
            'title' => 'required|string',
            'small_description' => 'required|string',
            'long_description' => 'required|string',
            'expiry_date' => 'required|date|after_or_equal:today',
            'goal' => 'required|numeric|min:1',
            // 'media.*' => 'file|max:2048|mimes:jpg,jpeg,png,webp,gif,mp4,mov,avi',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:category,id'
        ]);

        try {
            $campaign = Campaign::create([
                'title' => $validated['title'],
                'small_description' => $validated['small_description'],
                'long_description' => $validated['long_description'],
                'expiry_date' => $validated['expiry_date'],
                'goal' => $validated['goal'],
                'id_user' => Auth::id() ?? 1,
                'status' => 'Active',
                'post_date' => now()
            ]);

            // if ($request->hasFile('media')) {
            //     foreach ($request->file('media') as $file) {
            //         $campaign->media()->create([
            //             'media' => $file->store('campaigns', 'public')
            //         ]);
            //     }
            // }

            $tempMedia = TempMedia::where('id_user', Auth::id())->get();

            foreach ($tempMedia as $temp) {

                $newPath = str_replace('temp/', 'campaigns/', $temp->path);
                Storage::disk('public')->move($temp->path, $newPath);

                $campaign->media()->create([
                    'media' => $newPath
                ]);

                $temp->delete();
            }

            $campaign->categories()->sync($validated['categories']);

            return redirect()
                ->route('campaigns.show', $campaign->id);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Could not create campaign: ' . $e->getMessage());
        }
    }


    /**
     * Update an existing campaign
     */
    public function update(Request $request, Campaign $campaign)
    {
        Gate::authorize('update', $campaign);

        $validated = $request->validate([
            'title' => 'required|string',
            'small_description' => 'required|string',
            'long_description' => 'required|string',
            'expiry_date' => 'required|date|after_or_equal:today',
            'goal' => 'required|numeric|min:1',
        ]);

        if ($campaign->raised > 0) {
            $validated['expiry_date'] = $campaign->expiry_date;
            $validated['goal'] = $campaign->goal;
        }

        try {
            $campaign->update($validated);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Campaign updated successfully',
                    'campaign' => $campaign
                ], 200);
            }

            return back()->withSuccess('Campaign updated successfully');
        } catch (\Throwable $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Could not update campaign: ' . $e->getMessage(),
                ], 400);
            }

            return back()->withErrors([
                'update' => 'Could not update campaign: ' . $e->getMessage(),
            ])->withInput();
        }
    }

    /**
     * Delete a campaign
     */
    public function destroy(Campaign $campaign)
    {
        Gate::authorize('delete', $campaign);

        try {
            DB::transaction(function () use ($campaign) {
                DB::statement("SET TRANSACTION ISOLATION LEVEL SERIALIZABLE");

                $campaign->delete();
            });

            return redirect('/')
                ->withSuccess('Campaign deleted successfully');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'delete' => 'Could not delete campaign: ' . $e->getMessage(),
            ]);
        }
    }

    public function follow(Campaign $campaign)
    {

        Gate::authorize('follow', $campaign);

        Auth::user()->followingCampaigns()->syncWithoutDetaching([$campaign->id]);

        return response()->json(['following' => true, 'followers_count' => $campaign->followers()->count()]);
    }

    public function unfollow(Campaign $campaign)
    {

        Gate::authorize('unfollow', $campaign);

        Auth::user()->followingCampaigns()->detach([$campaign->id]);

        return response()->json(['following' => false, 'followers_count' => $campaign->followers()->count()]);
    }
}
