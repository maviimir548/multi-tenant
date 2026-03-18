import React from 'react';
import TenantLayout from '../../Shared/TenantLayout';
import { Link, router, usePage } from '@inertiajs/react';

function Card({ title, description, badge, action }) {
    return (
        <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div className="flex items-center justify-between">
                <div className="font-medium">{title}</div>
                {badge ? (
                    <span className="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                        {badge}
                    </span>
                ) : null}
            </div>
            <p className="mt-3 text-sm text-slate-600">{description}</p>
            <div className="mt-4">{action}</div>
        </div>
    );
}

export default function Integrations() {
    const { props } = usePage();
    const error = props?.flash?.error;
    const success = props?.flash?.success;
    const google = props?.google;
    const googleConnected = !!google?.connected;
    const subscription = props?.subscription;
    const subscriptionActive = (subscription?.status || 'active') === 'active';
    const paidPlan = (subscription?.plan || 'free') !== 'free';
    const googlePaidAllowed = subscriptionActive && paidPlan;

    return (
        <TenantLayout title="Integrations">
            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Integrations</h1>
                        <p className="mt-2 text-sm text-slate-600">
                            Connect review platforms to automatically import reviews.
                        </p>
                    </div>

                    <Link
                        href="/integrations/settings"
                        className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                    >
                        Integration Keys
                    </Link>
                </div>
            </div>

            {error ? (
                <div className="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {error}
                </div>
            ) : null}

            {success ? (
                <div className="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {success}
                </div>
            ) : null}

            <div className="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                <Card
                    title="Google Business Profile"
                    description="OAuth connection, locations sync, and review import."
                    badge={googleConnected ? 'Connected' : 'Ready'}
                    action={
                        googleConnected ? (
                            <div className="space-y-2">
                                <button
                                    type="button"
                                    disabled={!googlePaidAllowed}
                                    onClick={() => router.post('/integrations/google-business/sync-locations')}
                                    className={`inline-flex w-full items-center justify-center rounded-md px-4 py-2 text-sm font-semibold text-white ${
                                        googlePaidAllowed
                                            ? 'bg-slate-900 hover:bg-slate-800'
                                            : 'cursor-not-allowed bg-slate-300'
                                    }`}
                                >
                                    Sync Locations
                                </button>
                                <button
                                    type="button"
                                    disabled={!googlePaidAllowed}
                                    onClick={() => router.post('/integrations/google-business/import-reviews')}
                                    className={`inline-flex w-full items-center justify-center rounded-md px-4 py-2 text-sm font-semibold ${
                                        googlePaidAllowed
                                            ? 'border border-slate-300 bg-white hover:bg-slate-50'
                                            : 'cursor-not-allowed border border-slate-200 bg-slate-100 text-slate-500'
                                    }`}
                                >
                                    Import Reviews
                                </button>
                                {!googlePaidAllowed ? (
                                    <div className="rounded-md border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900">
                                        Upgrade required: Google sync/import is available on paid plans only.
                                    </div>
                                ) : null}
                                <div className="text-xs text-slate-500">
                                    {google?.last_locations_sync_at ? (
                                        <div>Last locations sync: {google.last_locations_sync_at}</div>
                                    ) : null}
                                    {google?.last_reviews_import_at ? (
                                        <div>Last reviews import: {google.last_reviews_import_at}</div>
                                    ) : null}
                                </div>
                            </div>
                        ) : (
                            <a
                                href="/integrations/google-business/connect"
                                className="inline-flex w-full items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                            >
                                Connect
                            </a>
                        )
                    }
                />
                <Card
                    title="Yelp"
                    description="Business auth + polling/webhooks (depending on API access)."
                    badge="Coming soon"
                    action={
                        <button
                            type="button"
                            disabled
                            className="w-full cursor-not-allowed rounded-md bg-slate-200 px-4 py-2 text-sm font-medium text-slate-600"
                        >
                            Connect
                        </button>
                    }
                />
                <Card
                    title="Facebook / Instagram"
                    description="Page connection and reviews/messages ingestion."
                    badge="Coming soon"
                    action={
                        <button
                            type="button"
                            disabled
                            className="w-full cursor-not-allowed rounded-md bg-slate-200 px-4 py-2 text-sm font-medium text-slate-600"
                        >
                            Connect
                        </button>
                    }
                />
            </div>

            <div className="mt-8 rounded-xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-900 shadow-sm">
                <div className="font-medium">What happens later</div>
                <div className="mt-2 text-blue-800">
                    When you enable an integration, the system will store tokens securely per tenant, sync locations,
                    and periodically pull new reviews into your tenant database.
                </div>
            </div>
        </TenantLayout>
    );
}
