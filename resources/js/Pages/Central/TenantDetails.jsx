import React from 'react';
import CentralLayout from '../Shared/CentralLayout';
import { Link, router, usePage } from '@inertiajs/react';

export default function TenantDetails({ tenant }) {
    const { props } = usePage();
    const user = props?.auth?.user;
    const canManage = user?.role === 'admin';

    function updateSubscription(e) {
        e.preventDefault();

        const form = new FormData(e.currentTarget);
        router.put(`/admin/tenants/${tenant.id}/subscription`, {
            plan: form.get('plan'),
            subscription_status: form.get('subscription_status'),
        });
    }

    function ensureDb() {
        router.post(`/admin/tenants/${tenant.id}/ensure-db`);
    }

    function migrate() {
        router.post(`/admin/tenants/${tenant.id}/migrate`);
    }

    function archive() {
        router.post(`/admin/tenants/${tenant.id}/archive`);
    }

    function destroy() {
        const confirmText = `delete:${tenant.id}`;
        const typed = window.prompt(`Type "${confirmText}" to delete this tenant. This will drop the tenant database.`);
        if (typed !== confirmText) return;
        router.delete(`/admin/tenants/${tenant.id}`, {
            data: { confirm: typed },
        });
    }

    return (
        <CentralLayout title="Tenant details">
            <div className="mx-auto max-w-4xl">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <div className="text-xs font-semibold uppercase tracking-wide text-slate-500">Workspace</div>
                            <h1 className="mt-2 font-mono text-sm text-slate-900">{tenant.id}</h1>
                            <div className="mt-3 text-sm text-slate-600">Created: {tenant.created_at || '—'}</div>
                            {tenant.archived_at ? (
                                <div className="mt-3 inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                    Archived
                                </div>
                            ) : null}
                        </div>

                        <div className="flex gap-2">
                            <Link
                                href="/admin"
                                className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                            >
                                Back
                            </Link>
                            {tenant.domains?.[0] ? (
                                <a
                                    className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                                    href={`http://${tenant.domains[0]}:8000/login`}
                                >
                                    Open Tenant
                                </a>
                            ) : null}
                        </div>
                    </div>

                    {props?.flash?.success ? (
                        <div className="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {props.flash.success}
                        </div>
                    ) : null}

                    {props?.flash?.error ? (
                        <div className="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                            {props.flash.error}
                        </div>
                    ) : null}
                </div>

                <div className="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="text-sm font-semibold text-slate-900">Domains</div>
                        <div className="mt-3 space-y-2">
                            {tenant.domains?.length ? (
                                tenant.domains.map((d) => (
                                    <div key={d} className="rounded-md bg-slate-50 px-3 py-2 font-mono text-xs text-slate-800">
                                        {d}
                                    </div>
                                ))
                            ) : (
                                <div className="text-sm text-slate-500">No domains attached.</div>
                            )}
                        </div>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="text-sm font-semibold text-slate-900">Database</div>
                        <div className="mt-3 text-sm text-slate-600">
                            Name:
                            <span className="ml-2 font-mono text-xs text-slate-900">{tenant.db?.name}</span>
                        </div>
                        <div className="mt-2 text-sm text-slate-600">
                            Exists:
                            <span className="ml-2 font-semibold text-slate-900">{tenant.db?.exists ? 'Yes' : 'No'}</span>
                        </div>

                        <div className="mt-6 flex flex-wrap gap-2">
                            <button
                                type="button"
                                onClick={ensureDb}
                                className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50"
                            >
                                Ensure DB
                            </button>
                            {canManage ? (
                                <>
                                    <button
                                        type="button"
                                        onClick={migrate}
                                        className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50"
                                    >
                                        Run Migrations
                                    </button>
                                    {!tenant.archived_at ? (
                                        <button
                                            type="button"
                                            onClick={archive}
                                            className="inline-flex items-center rounded-md border border-amber-300 bg-white px-4 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-50"
                                        >
                                            Archive
                                        </button>
                                    ) : null}
                                    <button
                                        type="button"
                                        onClick={destroy}
                                        className="inline-flex items-center rounded-md border border-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50"
                                    >
                                        Delete Tenant
                                    </button>
                                </>
                            ) : (
                                <div className="text-sm text-slate-500">Admin role required for destructive actions.</div>
                            )}
                        </div>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="text-sm font-semibold text-slate-900">Subscription</div>
                        <div className="mt-2 text-sm text-slate-600">Plan: {tenant.plan || 'free'}</div>
                        <div className="mt-1 text-sm text-slate-600">Status: {tenant.subscription_status || 'active'}</div>

                        {canManage ? (
                            <form onSubmit={updateSubscription} className="mt-4 space-y-3">
                                <div>
                                    <label className="text-sm font-medium text-slate-700">Plan</label>
                                    <select
                                        name="plan"
                                        defaultValue={tenant.plan || 'free'}
                                        className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                                    >
                                        <option value="free">free</option>
                                        <option value="pro">pro</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="text-sm font-medium text-slate-700">Status</label>
                                    <select
                                        name="subscription_status"
                                        defaultValue={tenant.subscription_status || 'active'}
                                        className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                                    >
                                        <option value="active">active</option>
                                        <option value="past_due">past_due</option>
                                        <option value="canceled">canceled</option>
                                    </select>
                                </div>

                                <button
                                    type="submit"
                                    className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                                >
                                    Save
                                </button>
                            </form>
                        ) : (
                            <div className="mt-4 text-sm text-slate-500">Admin role required to edit subscription.</div>
                        )}
                    </div>
                </div>
            </div>
        </CentralLayout>
    );
}
