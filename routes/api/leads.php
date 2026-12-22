<?php

use App\Http\Controllers\Api\V1\Leads\StoreContactInquiryController;
use App\Http\Controllers\Api\V1\Leads\StoreProductLeadController;
use Illuminate\Support\Facades\Route;

Route::name('api.v1.')->group(function (): void {
    Route::post('/contact-enquiries', StoreContactInquiryController::class)
        ->name('contact-enquiries.store');
    Route::post('/product-leads', StoreProductLeadController::class)
        ->name('product-leads.store');
});
