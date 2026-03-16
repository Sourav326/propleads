<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\MessageTemplateController;
use App\Http\Controllers\CampaignSegmentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\TrackingPixelController;
use App\Http\Controllers\Analytics\AnalyticsController;
use App\Http\Controllers\Analytics\CoachingController;
use App\Http\Controllers\Analytics\CoachingSessionController;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::middleware('auth')->group(function () {
    // Authenticated routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Leads
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
    Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
    Route::get('/leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
    Route::get('/leads/{lead}/edit', [LeadController::class, 'edit'])->name('leads.edit');
    Route::put('/leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
    Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');

    Route::post('/leads/{lead}/message', [MessageController::class, 'send'])->name('messages.send');
    Route::put('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    Route::post('/leads/{lead}/score', [LeadController::class, 'score'])->name('leads.score');
    Route::post('/leads/score-all', [LeadController::class, 'scoreAll'])->name('leads.score-all');

    
    // Visit API Routes (for AJAX calls)
    Route::post('/visits/{visit}/check-in', [VisitController::class, 'checkIn'])->name('visits.check-in');
    Route::post('/visits/{visit}/check-out', [VisitController::class, 'checkOut'])->name('visits.check-out');
    Route::post('/visits/{visit}/cancel', [VisitController::class, 'cancel'])->name('visits.cancel');
    Route::post('/visits/{visit}/reschedule', [VisitController::class, 'reschedule'])->name('visits.reschedule');
    Route::post('/visits/{visit}/feedback', [VisitController::class, 'submitFeedback'])->name('visits.feedback');
    Route::get('/visits/available-slots', [VisitController::class, 'getAvailableSlots'])->name('visits.available-slots');
    // Visits Routes
    Route::resource('visits', VisitController::class);

    // Analytics Routes
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
        Route::get('/leads', [AnalyticsController::class, 'leads'])->name('leads');
        Route::get('/agents', [AnalyticsController::class, 'agents'])->name('agents');
        Route::get('/export/{type}', [AnalyticsController::class, 'export'])->name('export');
        Route::get('/coaching', [CoachingController::class, 'index'])->name('coaching');
        Route::get('/coaching/agent/{agentId}', [CoachingController::class, 'agentCoaching'])->name('agent-coaching');
    });


    // Coaching Session Routes
    Route::prefix('analytics/coaching')->name('analytics.coaching.')->group(function () {
        Route::get('/sessions', [CoachingSessionController::class, 'index'])->name('sessions');
        Route::get('/schedule/{agentId}', [CoachingSessionController::class, 'create'])->name('schedule');
        Route::post('/sessions', [CoachingSessionController::class, 'store'])->name('store');
        Route::get('/sessions/{session}', [CoachingSessionController::class, 'show'])->name('show');
        Route::get('/sessions/{session}/edit', [CoachingSessionController::class, 'edit'])->name('edit');
        Route::put('/sessions/{session}', [CoachingSessionController::class, 'update'])->name('update');
        Route::post('/sessions/{session}/cancel', [CoachingSessionController::class, 'cancel'])->name('cancel');
        Route::post('/sessions/{session}/complete', [CoachingSessionController::class, 'complete'])->name('complete');
    });
});


require __DIR__.'/auth.php';

// Route::post('/webhook/whatsapp', [WebhookController::class, 'receive']);

// Properties Routes - Add these!
Route::resource('properties', PropertyController::class);

// Additional Property Routes
Route::delete('/properties/{property}/delete-image', [PropertyController::class, 'deleteImage'])->name('properties.delete-image');
Route::post('/properties/{property}/upload-images', [PropertyController::class, 'uploadImages'])->name('properties.upload-images');
Route::get('/properties/{property}/matching-leads', [PropertyController::class, 'matchingLeads'])->name('properties.matching-leads');


// Campaign Routes
Route::resource('campaigns', CampaignController::class);
Route::post('/campaigns/{campaign}/prepare', [CampaignController::class, 'prepare'])->name('campaigns.prepare');
Route::post('/campaigns/{campaign}/send', [CampaignController::class, 'send'])->name('campaigns.send');
Route::post('/campaigns/{campaign}/pause', [CampaignController::class, 'pause'])->name('campaigns.pause');
Route::post('/campaigns/{campaign}/cancel', [CampaignController::class, 'cancel'])->name('campaigns.cancel');
Route::post('/campaigns/{campaign}/duplicate', [CampaignController::class, 'duplicate'])->name('campaigns.duplicate');
Route::get('/campaigns/{campaign}/export', [CampaignController::class, 'export'])->name('campaigns.export');

// Template Routes
Route::resource('templates', MessageTemplateController::class);
Route::post('/templates/{template}/preview', [MessageTemplateController::class, 'preview'])->name('templates.preview');
Route::post('/templates/{template}/duplicate', [MessageTemplateController::class, 'duplicate'])->name('templates.duplicate');

// Segment Routes
Route::resource('segments', CampaignSegmentController::class);
Route::post('/segments/{segment}/calculate', [CampaignSegmentController::class, 'calculate'])->name('segments.calculate');
Route::post('/segments/preview', [CampaignSegmentController::class, 'preview'])->name('segments.preview');

// Tracking Routes (public, no auth required for pixels)
Route::get('/track/open/{id}', [TrackingPixelController::class, 'trackOpen'])
    ->name('tracking.pixel')
    ->where('id', '[0-9]+');

// Add to routes/web.php
Route::get('/unsubscribe/{lead}', [App\Http\Controllers\UnsubscribeController::class, 'unsubscribe'])->name('unsubscribe');
Route::get('/preferences/{lead}', [App\Http\Controllers\UnsubscribeController::class, 'preferences'])->name('preferences');

