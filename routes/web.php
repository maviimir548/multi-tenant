<?php
 
 use Illuminate\Support\Facades\Route;
 
 foreach ((array) config('tenancy.central_domains', []) as $domain) {
     Route::domain($domain)->group(base_path('routes/central.php'));
 }
