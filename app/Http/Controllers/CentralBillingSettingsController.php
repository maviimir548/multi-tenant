<?php

namespace App\Http\Controllers;

use App\Models\BillingSetting;
use App\Models\CentralAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Inertia\Inertia;

class CentralBillingSettingsController extends Controller
{
    public function edit(Request $request)
    {
        $settings = BillingSetting::query()->first();

        return Inertia::render('Central/Billing/Settings', [
            'configured' => [
                'stripe_publishable_key' => (bool) ($settings?->stripe_publishable_key),
                'stripe_secret_key' => (bool) ($settings?->stripe_secret_key),
                'stripe_webhook_secret' => (bool) ($settings?->stripe_webhook_secret),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'stripe_publishable_key' => ['nullable', 'string', 'max:2048'],
            'stripe_secret_key' => ['nullable', 'string', 'max:2048'],
            'stripe_webhook_secret' => ['nullable', 'string', 'max:2048'],
        ]);

        $settings = BillingSetting::query()->firstOrCreate([]);

        $settings->update([
            'stripe_publishable_key' => $validated['stripe_publishable_key'] ? Crypt::encryptString($validated['stripe_publishable_key']) : $settings->stripe_publishable_key,
            'stripe_secret_key' => $validated['stripe_secret_key'] ? Crypt::encryptString($validated['stripe_secret_key']) : $settings->stripe_secret_key,
            'stripe_webhook_secret' => $validated['stripe_webhook_secret'] ? Crypt::encryptString($validated['stripe_webhook_secret']) : $settings->stripe_webhook_secret,
        ]);

        CentralAuditLog::record($request, 'billing_settings.update', [
            'updated' => array_keys(array_filter([
                'stripe_publishable_key' => (bool) $validated['stripe_publishable_key'],
                'stripe_secret_key' => (bool) $validated['stripe_secret_key'],
                'stripe_webhook_secret' => (bool) $validated['stripe_webhook_secret'],
            ])),
        ]);

        return redirect()->back()->with('success', 'Billing settings updated.');
    }
}
