<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CampaignMediaController;
use App\Http\Controllers\TempMediaController;
use App\Http\Controllers\CampaignUpdateController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatMessageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\CommentNotificationReadController;
use App\Http\Controllers\DonationNotificationReadController;
use App\Http\Controllers\UpdateNotificationReadController;
use App\Http\Controllers\ReportController;

use App\Events\CampaignUpdated;
// ====================================
// Home
// ====================================

Route::redirect('/', '/campaigns');

// ====================================
// Authentication
// ====================================


Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});


// ====================================
// Campaigns
// ====================================

// Authenticated routes (creation & management)
Route::controller(CampaignMediaController::class)->group(function () {
    Route::get('/campaigns/{campaign}/media', 'index')->name('campaigns.media.index');
});

// Campaign media management    
Route::middleware('auth')->controller(CampaignMediaController::class)->group(function () {
    Route::post('/campaigns/{campaign}/media', 'store')->name('campaigns.media.store');
    Route::delete('/campaigns/media/{media}', 'destroy')->name('campaigns.media.destroy');
});

Route::middleware('auth')->controller(TempMediaController::class)->group(function () {
    Route::post('/media/temp-upload', 'store')->name('media.temp-upload');
    Route::delete('/media/temp-delete/{tempMedia}', 'destroy');
});

Route::middleware('auth')->controller(CampaignUpdateController::class)->group(function () {
    Route::post('/campaigns/{campaign}/updates', 'store')->name('campaigns.updates.store');
    Route::get('/campaigns/{campaign}/updates', 'index')->name('campaigns.updates.index');
});

// Comments in a campaign
Route::middleware('auth')->controller(CommentController::class)->group(function () {
    Route::post('/campaigns/{campaign}/comments', 'store')->name('comments.store');
    Route::delete('/comments/{comment}', 'destroy')->name('comments.destroy');
});

Route::middleware('auth')->controller(CampaignController::class)->group(function () {
    Route::put('/campaigns/{campaign}', 'update')->whereNumber('campaign')->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', 'destroy')->whereNumber('campaign')->name('campaigns.destroy');
});

// Public routes (no authentication required)
Route::controller(CampaignController::class)->group(function () {
    Route::get('/campaigns', 'index')->name('campaigns.index');
    Route::get('/campaigns/search', 'search')->name('campaigns.search');
});

Route::middleware('auth')->controller(CampaignController::class)->group(function () {
    Route::get('/campaigns/create', 'showCreateCampaignForm')->name('campaigns.create');
    Route::post('/campaigns', 'store')->name('campaigns.store');
});

Route::controller(CampaignController::class)->group(function () {
    Route::get('/campaigns/{campaign}', action: 'show')->whereNumber('campaign')->name('campaigns.show');
    Route::post('/campaigns/{campaign}/follow', 'follow')->name('campaigns.follow');
    Route::post('/campaigns/{campaign}/unfollow', 'unfollow')->name('campaigns.unfollow');
});


// ====================================
// AdminRoute::get('/admin','reportedUsers')->name('admin.reportedUsers');
//Route::get('/admin','reportedComments')->name('admin.reportedComments');
//Route::get('/admin','reportedCampaigns')->name('admin.reportedCampaigns');
// ====================================

Route::middleware('auth')->controller(AdminController::class)->group(function () {
    Route::get('/admin', 'index')->name('admin.index');
    Route::post('/admin', 'upgrade')->name('admin.upgrade');
    Route::delete('/admin', 'destroy')->name('admin.destroy');

    // Block panel
    Route::get('/admin/blocks', 'blockPanel')->name('admin.block.panel');
    Route::post('/admin/block/user', 'blockUser')->name('admin.block.user');
    Route::post('/admin/block/campaign', 'blockCampaign')->name('admin.block.campaign');
    Route::post('/admin/block/comment', 'blockComment')->name('admin.block.comment');

    // Unblock
    Route::post('/admin/unblock/user', 'unblockUser')->name('admin.unblock.user');
    Route::post('/admin/unblock/campaign', 'unblockCampaign')->name('admin.unblock.campaign');
    Route::post('/admin/unblock/comment', 'unblockComment')->name('admin.unblock.comment');

    // Reject Report
    Route::post('/admin/reports/user/{id}/resolve', 'resolveUserReport')->name('admin.reports.user.resolve');
    Route::post('/admin/reports/campaign/{id}/resolve', 'resolveCampaignReport')->name('admin.reports.campaign.resolve');
    Route::post('/admin/reports/comment/{id}/resolve', 'resolveCommentReport')->name('admin.reports.comment.resolve');
});


// ====================================
// Users
// ====================================

Route::middleware('auth')->controller(UserController::class)->group(function () {
    Route::delete('/users/{user}/delete', 'destroy')->name('users.destroy');
    Route::patch('/users/{user}/photo', 'updatePhoto')->name('users.updatePhoto');
    Route::patch('/users/{user}', 'updateProfile')->name('users.update');
});

Route::controller(UserController::class)->group(function () {
    Route::get('/users/{user}', 'show')->name('users.show');
});

Route::middleware('auth')->controller(DonationController::class)->group(function () {
    Route::get('/campaigns/{campaign}/donate', 'create')->name('donations.create');
    Route::post('/campaigns/{campaign}/donate', 'store')->name('donations.store');
});

Route::controller(PasswordResetLinkController::class)->group(function () {
    Route::get('/forgot-password', 'create')->middleware('guest')->name('password.request');
    Route::post('/forgot-password', 'store')->middleware('guest')->name('password.email');
});

Route::controller(NewPasswordController::class)->group(function () {
    Route::get('/reset-password/{token}', 'create')->middleware('guest')->name('password.reset');
    Route::post('/reset-password', 'store')->middleware('guest')->name('password.update');
});

Route::view('/about', 'pages.static.about')->name('about');

Route::view('/faq', 'pages.static.faq')->name('faq');

Route::controller(CommentNotificationReadController::class)->group(function () {
    Route::post('/notification-comment-read/{notification}', 'markAsRead')->name('notification-comment-read');;
});

Route::controller(DonationNotificationReadController::class)->group(function () {
    Route::post('/notification-donation-read/{notification}', 'markAsRead')->name('notification-donation-read');;
});

Route::controller(UpdateNotificationReadController::class)->group(function () {
    Route::post('/notification-update-read/{notification}', 'markAsRead')->name('notification-update-read');;
});

Route::middleware('auth')->controller(ChatController::class)->group(function () {
    Route::get('/chats', 'index')->name('chats.index'); 
    Route::get('/chats-data', 'myChats')->name('chats.show'); 
    Route::get('/chats/{chat}/messages', 'getMessages')->name('chat.messages.show');
    Route::post('/chats/create/{user}','create')->name('chats.create');
});

Route::middleware('auth')->controller(ChatMessageController::class)->group(function (){
    Route::post('/messages','store')->name('message.store');
});

Route::middleware('auth')->controller(ReportController::class)->group(function (){
    Route::post('/reports', 'store')->name('reports.store');
});
