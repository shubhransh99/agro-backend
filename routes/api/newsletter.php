<?php

use App\Http\Controllers\Api\V1\Newsletter\StoreNewsletterSubscriptionController;
use Illuminate\Support\Facades\Route;

Route::post('/newsletter-subscriptions', StoreNewsletterSubscriptionController::class)
    ->name('api.v1.newsletter-subscriptions.store');
