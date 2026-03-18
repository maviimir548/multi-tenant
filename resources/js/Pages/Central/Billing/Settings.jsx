import React, { useState } from 'react';
import CentralLayout from '../../Shared/CentralLayout';
import { router, usePage } from '@inertiajs/react';

export default function BillingSettings({ configured }) {
    const { props } = usePage();
    const errors = props?.errors || {};

    const [publishableKey, setPublishableKey] = useState('');
    const [secretKey, setSecretKey] = useState('');
    const [webhookSecret, setWebhookSecret] = useState('');

    function submit(e) {
        e.preventDefault();

        router.put('/admin/billing/settings', {
            stripe_publishable_key: publishableKey || null,
            stripe_secret_key: secretKey || null,
            stripe_webhook_secret: webhookSecret || null,
        });
    }

    return (
        <CentralLayout title="Billing settings">
            <div className="mx-auto max-w-3xl space-y-6">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Billing settings</h1>
                        <p className="mt-2 text-sm text-slate-600">
                            Store your Stripe keys securely in the central database (encrypted).
                        </p>
                    </div>

                    {props?.flash?.success ? (
                        <div className="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {props.flash.success}
                        </div>
                    ) : null}

                    <div className="mt-6 grid grid-cols-1 gap-3">
                        <div className="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                            <div className="font-semibold">Current configuration</div>
                            <div className="mt-2 space-y-1">
                                <div>Publishable key: {configured?.stripe_publishable_key ? 'Configured' : 'Not set'}</div>
                                <div>Secret key: {configured?.stripe_secret_key ? 'Configured' : 'Not set'}</div>
                                <div>Webhook secret: {configured?.stripe_webhook_secret ? 'Configured' : 'Not set'}</div>
                            </div>
                        </div>

                        <form onSubmit={submit} className="rounded-xl border border-slate-200 bg-white p-4">
                            <div className="space-y-4">
                                <div>
                                    <label className="text-sm font-medium text-slate-700">Stripe publishable key</label>
                                    <input
                                        value={publishableKey}
                                        onChange={(e) => setPublishableKey(e.target.value)}
                                        placeholder="pk_live_... (leave blank to keep existing)"
                                        className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                                    />
                                    {errors.stripe_publishable_key ? (
                                        <div className="mt-1 text-sm text-red-700">{errors.stripe_publishable_key}</div>
                                    ) : null}
                                </div>

                                <div>
                                    <label className="text-sm font-medium text-slate-700">Stripe secret key</label>
                                    <input
                                        value={secretKey}
                                        onChange={(e) => setSecretKey(e.target.value)}
                                        placeholder="sk_live_... (leave blank to keep existing)"
                                        className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                                    />
                                    {errors.stripe_secret_key ? (
                                        <div className="mt-1 text-sm text-red-700">{errors.stripe_secret_key}</div>
                                    ) : null}
                                </div>

                                <div>
                                    <label className="text-sm font-medium text-slate-700">Stripe webhook secret</label>
                                    <input
                                        value={webhookSecret}
                                        onChange={(e) => setWebhookSecret(e.target.value)}
                                        placeholder="whsec_... (leave blank to keep existing)"
                                        className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                                    />
                                    {errors.stripe_webhook_secret ? (
                                        <div className="mt-1 text-sm text-red-700">{errors.stripe_webhook_secret}</div>
                                    ) : null}
                                </div>

                                <button
                                    type="submit"
                                    className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                                >
                                    Save
                                </button>
                            </div>
                        </form>

                        <div className="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            <div className="font-semibold">Security note</div>
                            <div className="mt-2">
                                Keys are encrypted in DB using Laravel encryption. Do not commit real keys into `.env`.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </CentralLayout>
    );
}
