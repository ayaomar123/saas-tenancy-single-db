<?php

use Illuminate\Support\Facades\Route;

Route::get('/whoami', function () {
    return response()->json([
        'host' => request()->getHost(),
        'tenant_id' => tenant('id'),   // أو tenant()?->id
        'is_tenant' => tenancy()->initialized,
    ]);
});
