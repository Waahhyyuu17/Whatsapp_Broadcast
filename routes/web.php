<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Kontak
Route::resource('contacts', ContactController::class);
Route::get('contacts-import', [ContactController::class, 'importForm'])->name('contacts.import.form');
Route::post('contacts-import', [ContactController::class, 'import'])->name('contacts.import');

// Template Pesan
Route::resource('templates', TemplateController::class);
Route::post('templates/{template}/preview', [TemplateController::class, 'preview'])->name('templates.preview');

// Campaign
Route::resource('campaigns', CampaignController::class);
Route::post('campaigns/{campaign}/start', [CampaignController::class, 'start'])->name('campaigns.start');
Route::post('campaigns/{campaign}/pause', [CampaignController::class, 'pause'])->name('campaigns.pause');
Route::post('campaigns/{campaign}/retry', [CampaignController::class, 'retryFailed'])->name('campaigns.retry');
Route::get('campaigns/{campaign}/poll', [CampaignController::class, 'poll'])->name('campaigns.poll');

// Info
Route::view('info', 'info.index')->name('info');
Route::post('campaigns/test-send', [CampaignController::class, 'testSend'])->name('campaigns.test');
