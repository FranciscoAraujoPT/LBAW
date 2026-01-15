<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Admin;
use App\Models\Campaign;
use App\Models\Comment;
use App\Models\UserReport;
use App\Models\CampaignReport;
use App\Models\CommentReport;
use App\Models\UserBlock;
use App\Models\CampaignBlock;
use App\Models\CommentBlock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;



class AdminController extends Controller
{
    public function index()
    {
        if (!Auth::user()->admin()->exists()) {
            abort(403, 'Unauthorized');
        }

        $reportsUserPending = UserReport::where('status', "Pending")->get();
        $reportsUserResolved = UserReport::where('status', "Resolved")->get();

        $reportsCampaignPending = CampaignReport::where('status', "Pending")->get();
        $reportsCampaignResolved = CampaignReport::where('status', "Resolved")->get();

        $reportsCommentPending = CommentReport::with('comment')->where('status', "Pending")->get();
        $reportsCommentResolved = CommentReport::with('comment')->where('status', "Resolved")->get();

        return view('pages.admin', [
            'reportsUserPending' => $reportsUserPending,
            'reportsUserResolved' => $reportsUserResolved,
            'reportsCampaignPending' => $reportsCampaignPending,
            'reportsCampaignResolved' => $reportsCampaignResolved,
            'reportsCommentPending' => $reportsCommentPending,
            'reportsCommentResolved' => $reportsCommentResolved
        ]);
    }

    public function upgrade(Request $request)
    {
        if (!Auth::user()->admin()->exists()) {
            abort(403, 'Unauthorized');
        }
        $request->validate([
            'email' => 'required|email|max:250',
        ]);

        $possible_admin = User::where('email', $request->email)->first();
        if ($possible_admin == null) {
            return redirect()->back()->with('error', 'No user for that email. Try again')->with('activeMode', 'upgradeMode');
        }
        if ($possible_admin->admin()->exists()) {
            return redirect()->back()->with('error', 'This user is already an administrator')->with('activeMode', 'upgradeMode');
        }

        Admin::create([
            'id_user' => $possible_admin->id
        ]);

        return redirect()->back()
            ->with('success', 'User upgraded successfully!')
            ->with('activeMode', 'upgradeMode');

    }

    public function destroy(Request $request)
    {
        if (!Auth::user()->admin()->exists()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'email' => 'required|email|max:250',
        ]);

        $possible_admin = User::where('email', $request->email)->first();
        if ($possible_admin == null) {
            return back()->with('error2', 'No user for that email. Try again')->with('activeMode', 'destroyMode');
        }

        $admin_record = $possible_admin->admin()->first();

        if (!$admin_record) {
            return back()->with('error2', 'This user is not an administrator')->with('activeMode', 'destroyMode');
        }

        try {
            $admin_record->delete();

            return back()->with('success2', 'This administrator lost his privileges.')->with('activeMode', 'destroyMode');
        } catch (\Exception $e) {
            return back()->with('error2', 'An error occurred while revoking privileges.')->with('activeMode', 'destroyMode');
        }

        return back()->with('success2', 'This administrator lost his priveligies ')->with('activeMode', 'destroyMode');

    }

    /* ----------------------------------------------------
       BLOCK PANEL
    ---------------------------------------------------- */
    public function blockPanel(Request $request)
    {
        if (!Auth::user()->admin()->exists()) {
            abort(403, 'Unauthorized');
        }

        return view('pages.admin', [
            'prefillCampaignId' => $request->campaign_id,
            'prefillCommentId' => $request->comment_id,
            'prefillUserEmail' => $request->email,
            'prefillReportId' => $request->report_id,

            'reportsUserPending' => UserReport::where('status', 'Pending')->get(),
            'reportsUserResolved' => UserReport::where('status', 'Resolved')->get(),

            'reportsCampaignPending' => CampaignReport::where('status', 'Pending')->get(),
            'reportsCampaignResolved' => CampaignReport::where('status', 'Resolved')->get(),

            'reportsCommentPending' => CommentReport::with('comment')->where('status', 'Pending')->get(),
            'reportsCommentResolved' => CommentReport::with('comment')->where('status', 'Resolved')->get(),
        ]);
    }

    /* ----------------------------------------------------
       BLOCK USER
    ---------------------------------------------------- */
    public function blockUser(Request $request)
    {
        $this->authorizeAdmin();

        $this->validateWithTab($request, [
            'email' => 'required|email|exists:users,email',
            'reason' => 'required|string|max:500',
            'is_permanent' => 'required|boolean',
            'end_date' => 'required_if:is_permanent,false|nullable|date|after:today',
            'active_tab' => 'required|string',
            'report_id' => 'nullable|integer|exists:user_report,id',
        ]);

        $user = User::where('email', $request->email)->first();
        $adminId = Auth::user()->admin->id;

        if ($this->hasActiveUserBlock($user->id)) {
            return redirect()->back()
                ->withErrors('This user is already blocked.')
                ->with('activeMode', 'BlockMode')
                ->with('activeTab', $request->active_tab);
        }

        UserBlock::create([
            'reason' => $request->reason,
            'start_date' => now()->toDateString(),
            'end_date' => $request->is_permanent ? null : $request->end_date,
            'is_permanent' => $request->is_permanent,
            'id_user' => $user->id,
            'id_admin' => $adminId,
        ]);

        // Determine status
        $newStatus = $request->is_permanent ? 'Banned' : 'Suspended';

        // Update user
        $user->update([
            'status' => $newStatus
        ]);

        // Update all campaigns owned by the user
        $user->campaigns()
            ->whereNotIn('status', ['Deleted', 'Banned'])
            ->update(['status' => $newStatus]);


        if ($request->filled('report_id')) {
            UserReport::where('id', $request->report_id)->update([
                'status' => 'Resolved',
                'resolved_date' => now(),
                'admin_response' => 'User blocked by admin.',
            ]);
        }

        return $this->successRedirect('User has been blocked successfully.', $request);
    }


    /* ----------------------------------------------------
       UNBLOCK USER
    ---------------------------------------------------- */
    public function unblockUser(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if (!in_array($user->status, ['Suspended', 'Banned'])) {
            return redirect()->back()->withErrors('User is not blocked.');
        }

        // Close active temporary blocks safely
        $blocks = UserBlock::where('id_user', $user->id)
            ->where('is_permanent', false)
            ->where('end_date', '>=', Carbon::today())
            ->get();

        foreach ($blocks as $block) {
            $block->end_date = Carbon::today(); // safe minimum
            $block->save();
        }

        // Restore user
        $user->update(['status' => 'Active']);

        // Restore campaigns EXCEPT manually banned ones
        $user->campaigns()
            ->where('status', 'Suspended')
            ->update(['status' => 'Active']);

        return redirect()->back()
            ->with('success', 'User has been unblocked successfully.');
    }

    /* ----------------------------------------------------
       BLOCK CAMPAIGN
    ---------------------------------------------------- */
    public function blockCampaign(Request $request)
    {
        $this->authorizeAdmin();

        $this->validateWithTab($request, [
            'campaign_id' => 'required|integer|exists:campaign,id',
            'reason' => 'required|string|max:500',
            'is_permanent' => 'required|boolean',
            'end_date' => 'required_if:is_permanent,false|nullable|date|after:today',
            'active_tab' => 'required|string',
            'report_id' => 'nullable|integer|exists:campaign_report,id',
        ]);

        $adminId = Auth::user()->admin->id;

        if ($this->hasActiveCampaignBlock($request->campaign_id)) {
            return redirect()->back()
                ->withErrors('This campaign is already blocked.')
                ->with('activeMode', 'BlockMode')
                ->with('activeTab', $request->active_tab);
        }

        CampaignBlock::create([
            'reason' => $request->reason,
            'start_date' => now()->toDateString(),
            'end_date' => $request->is_permanent ? null : $request->end_date,
            'is_permanent' => $request->is_permanent,
            'id_campaign' => $request->campaign_id,
            'id_admin' => $adminId,
        ]);

        $campaign = Campaign::findOrFail($request->campaign_id);
        $campaign->status = $request->is_permanent ? 'Banned' : 'Suspended';
        $campaign->save();

        if ($request->filled('report_id')) {
            CampaignReport::where('id', $request->report_id)->update([
                'status' => 'Resolved',
                'resolved_date' => now(),
                'admin_response' => 'Campaign blocked by admin.',
            ]);
        }

        return $this->successRedirect('Campaign has been blocked successfully.', $request);
    }

    /* ----------------------------------------------------
        UNBLOCK CAMPAIGN
    ---------------------------------------------------- */
    public function unblockCampaign(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'campaign_id' => 'required|integer|exists:campaign,id',
        ]);

        $campaign = Campaign::findOrFail($request->campaign_id);

        if (!in_array($campaign->status, ['Suspended', 'Banned'])) {
            return redirect()->back()->withErrors('Campaign is not blocked.');
        }

        // Close active temporary blocks safely
        $blocks = CampaignBlock::where('id_campaign', $campaign->id)
            ->where('is_permanent', false)
            ->where('end_date', '>=', Carbon::today())
            ->get();

        foreach ($blocks as $block) {
            $block->end_date = Carbon::today();
            $block->save();
        }

        // Restore campaign
        $campaign->update(['status' => 'Active']);

        return redirect()->back()
            ->with('success', 'Campaign has been unblocked successfully.');
    }

    /* ----------------------------------------------------
       BLOCK COMMENT
    ---------------------------------------------------- */
    public function blockComment(Request $request)
    {
        $this->authorizeAdmin();

        $this->validateWithTab($request, [
            'comment_id' => 'required|integer|exists:comment,id',
            'reason' => 'required|string|max:500',
            'is_permanent' => 'required|boolean',
            'end_date' => 'required_if:is_permanent,false|nullable|date|after:today',
            'active_tab' => 'required|string',
            'report_id' => 'nullable|integer|exists:comment_report,id',
        ]);

        $adminId = Auth::user()->admin->id;

        if ($this->hasActiveCommentBlock($request->comment_id)) {
            return redirect()->back()
                ->withErrors('This comment is already blocked.')
                ->with('activeMode', 'BlockMode')
                ->with('activeTab', $request->active_tab);
        }

        CommentBlock::create([
            'reason' => $request->reason,
            'start_date' => now()->toDateString(),
            'end_date' => $request->is_permanent ? null : $request->end_date,
            'is_permanent' => $request->is_permanent,
            'id_comment' => $request->comment_id,
            'id_admin' => $adminId,
        ]);

        $comment = Comment::findOrFail($request->comment_id);
        $comment->status = 'Deleted';
        $comment->save();

        if ($request->filled('report_id')) {
            CommentReport::where('id', $request->report_id)->update([
                'status' => 'Resolved',
                'resolved_date' => now(),
                'admin_response' => 'Comment blocked by admin.',
            ]);
        }

        return $this->successRedirect('Comment has been blocked successfully.', $request);
    }

    /* ----------------------------------------------------
        UNBLOCK COMMENT
    ---------------------------------------------------- */
    public function unblockComment(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'comment_id' => 'required|integer|exists:comment,id',
        ]);

        $comment = Comment::findOrFail($request->comment_id);

        if ($comment->status !== 'Deleted') {
            return redirect()->back()->withErrors('Comment is not blocked.');
        }

        // Close active temporary blocks safely
        $blocks = CommentBlock::where('id_comment', $comment->id)
            ->where('is_permanent', false)
            ->where('end_date', '>=', Carbon::today())
            ->get();

        foreach ($blocks as $block) {
            $block->end_date = Carbon::today();
            $block->save();
        }

        // Restore comment
        $comment->update(['status' => 'Visible']);

        return redirect()->back()
            ->with('success', 'Comment has been unblocked successfully.');
    }

    /* ----------------------------------------------------
       REPORT RESOLUTION
    ---------------------------------------------------- */
    public function resolveUserReport(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'admin_response' => 'required|string|max:500',
        ]);

        if (UserReport::where('id', $id)->where('status', 'Resolved')->exists()) {
            return redirect()->back()->withErrors('This report was already resolved.');
        }

        UserReport::where('id', $id)->update([
            'status' => 'Resolved',
            'resolved_date' => now(),
            'admin_response' => $request->admin_response,
        ]);

        return redirect()->back()
            ->with('success', 'User report rejected successfully.')
            ->with('activeMode', 'ReportUserMode');
    }

    public function resolveCampaignReport(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'admin_response' => 'required|string|max:500',
        ]);

        if (CampaignReport::where('id', $id)->where('status', 'Resolved')->exists()) {
            return redirect()->back()->withErrors('This report was already resolved.');
        }

        CampaignReport::where('id', $id)->update([
            'status' => 'Resolved',
            'resolved_date' => now(),
            'admin_response' => $request->admin_response,
        ]);

        return redirect()->back()
            ->with('success', 'Campaign report rejected successfully.')
            ->with('activeMode', 'ReportCampaignMode');
    }

    public function resolveCommentReport(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'admin_response' => 'required|string|max:500',
        ]);

        if (CommentReport::where('id', $id)->where('status', 'Resolved')->exists()) {
            return redirect()->back()->withErrors('This report was already resolved.');
        }

        CommentReport::where('id', $id)->update([
            'status' => 'Resolved',
            'resolved_date' => now(),
            'admin_response' => $request->admin_response,
        ]);

        return redirect()->back()
            ->with('success', 'Comment report rejected successfully.')
            ->with('activeMode', 'ReportCommentMode');
    }

    /* ----------------------------------------------------
       HELPERS
    ---------------------------------------------------- */
    private function authorizeAdmin()
    {
        if (!Auth::user()->admin()->exists()) {
            abort(403, 'Unauthorized');
        }
    }

    private function validateWithTab(Request $request, array $rules)
    {
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('activeMode', 'BlockMode')
                ->with('activeTab', $request->active_tab)
                ->throwResponse();
        }
    }

    private function successRedirect(string $message, Request $request)
    {
        return redirect()->back()
            ->with('success', $message)
            ->with('activeMode', 'BlockMode')
            ->with('activeTab', $request->active_tab)
            ->withInput([]);
    }

    private function hasActiveUserBlock(int $userId): bool
    {
        return UserBlock::where('id_user', $userId)
            ->where(function ($q) {
                $q->where('is_permanent', true)
                    ->orWhere('end_date', '>=', Carbon::today());
            })
            ->exists();
    }

    private function hasActiveCampaignBlock(int $campaignId): bool
    {
        return CampaignBlock::where('id_campaign', $campaignId)
            ->where(function ($q) {
                $q->where('is_permanent', true)
                    ->orWhere('end_date', '>=', Carbon::today());
            })
            ->exists();
    }

    private function hasActiveCommentBlock(int $commentId): bool
    {
        return CommentBlock::where('id_comment', $commentId)
            ->where(function ($q) {
                $q->where('is_permanent', true)
                    ->orWhere('end_date', '>=', Carbon::today());
            })
            ->exists();
    }
}