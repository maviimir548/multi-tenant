import React from 'react';
import TenantLayout from '../Shared/TenantLayout';
import { Link, usePage } from '@inertiajs/react';

export default function Dashboard({ totalReviews, unansweredReviews }) {
    const { props } = usePage();
    const tenantId = props?.tenant?.id ?? null;

    return (
        <TenantLayout title="Dashboard">
            <div className="rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 p-6 sm:p-8 text-white shadow-sm">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 className="text-2xl sm:text-3xl font-semibold tracking-tight">Dashboard</h1>
                        <p className="mt-2 text-sm text-slate-200">
                            Tenant: <span className="font-mono">{tenantId ?? '-'}</span>
                        </p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2">
                        <Link
                            href="/reviews"
                            className="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100"
                        >
                            View Reviews
                        </Link>
                        <Link
                            href="/integrations"
                            className="inline-flex items-center rounded-md bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/15"
                        >
                            Integrations
                        </Link>
                    </div>
                </div>
            </div>

            <div className="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div className="text-sm text-slate-600">Total reviews</div>
                    <div className="mt-2 text-3xl font-semibold tracking-tight">{totalReviews}</div>
                    <div className="mt-2 text-xs text-slate-500">All platforms combined</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div className="text-sm text-slate-600">Unanswered reviews</div>
                    <div className="mt-2 text-3xl font-semibold tracking-tight">{unansweredReviews}</div>
                    <div className="mt-2 text-xs text-slate-500">Focus on these first</div>
                </div>
            </div>

            <div className="mt-8 grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <div className="font-semibold tracking-tight">Connect your platforms</div>
                            <div className="mt-1 text-sm text-slate-600">
                                Integrations will import reviews automatically into this tenant.
                            </div>
                        </div>
                        <Link
                            href="/integrations"
                            className="shrink-0 inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50"
                        >
                            Manage
                        </Link>
                    </div>
                    <div className="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-3">
                        <div className="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Google</div>
                        <div className="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Yelp</div>
                        <div className="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Facebook</div>
                    </div>
                </div>

                <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div className="font-semibold tracking-tight">Next steps</div>
                    <div className="mt-3 text-sm text-slate-600">
                        Import reviews, then generate AI reply drafts and publish once integrations are enabled.
                    </div>
                    <div className="mt-4">
                        <Link
                            href="/reviews"
                            className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                        >
                            Open Reviews
                        </Link>
                    </div>
                </div>
            </div>
        </TenantLayout>
    );
}
