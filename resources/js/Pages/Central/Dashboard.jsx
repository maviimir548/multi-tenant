import React from 'react';
import CentralLayout from '../Shared/CentralLayout';
import { Link, router, usePage } from '@inertiajs/react';

export default function Dashboard({ tenants }) {
    const { props } = usePage();
    const user = props?.auth?.user;
    const canManage = user?.role === 'admin';

    function ensureDb(tenantId) {
        router.post(`/admin/tenants/${tenantId}/ensure-db`);
    }

    function migrate(tenantId) {
        router.post(`/admin/tenants/${tenantId}/migrate`);
    }

    function archive(tenantId) {
        router.post(`/admin/tenants/${tenantId}/archive`);
    }

    function destroy(tenantId) {
        const confirmText = `delete:${tenantId}`;
        const typed = window.prompt(`Type "${confirmText}" to delete this tenant. This will drop the tenant database.`);
        if (typed !== confirmText) return;
        router.delete(`/admin/tenants/${tenantId}`, {
            data: { confirm: typed },
        });
    }

    return (
        <CentralLayout title="Dashboard">
            <div className="flex flex-col gap-6">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h1 className="text-2xl font-semibold tracking-tight">Central Admin</h1>
                            <p className="mt-2 text-sm text-slate-600">
                                Manage workspaces and jump into tenant domains.
                            </p>
                            {user?.role ? (
                                <div className="mt-3 inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">
                                    Role: {user.role}
                                </div>
                            ) : null}
                        </div>

                        <div className="flex gap-2">
                            <Link
                                href="/admin/tenants/create"
                                className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                            >
                                New Workspace
                            </Link>
                            {canManage ? (
                                <Link
                                    href="/admin/audit"
                                    className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                                >
                                    Audit Log
                                </Link>
                            ) : null}
                            <Link
                                href="/admin/profile"
                                className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                            >
                                Profile
                            </Link>
                            <Link
                                href="/admin/logout"
                                method="post"
                                as="button"
                                className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                            >
                                Logout
                            </Link>
                        </div>
                    </div>

                    {props?.flash?.success ? (
                        <div className="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {props.flash.success}
                        </div>
                    ) : null}
                </div>

                <div className="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div className="border-b border-slate-200 p-5">
                        <div className="text-sm font-semibold text-slate-900">Workspaces</div>
                        <div className="mt-1 text-sm text-slate-600">{tenants.length} total</div>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th className="px-5 py-3">Tenant ID</th>
                                    <th className="px-5 py-3">Domains</th>
                                    <th className="px-5 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {tenants.map((t) => (
                                    <tr key={t.id} className="border-t border-slate-200">
                                        <td className="px-5 py-4">
                                            <Link
                                                href={`/admin/tenants/${t.id}`}
                                                className="font-mono text-xs text-slate-800 hover:underline"
                                            >
                                                {t.id}
                                            </Link>
                                            {t.archived_at ? (
                                                <div className="mt-2 inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800">
                                                    Archived
                                                </div>
                                            ) : null}
                                        </td>
                                        <td className="px-5 py-4">
                                            <div className="flex flex-col gap-2">
                                                {t.domains.map((d) => (
                                                    <div key={d} className="font-mono text-xs text-slate-700">
                                                        {d}
                                                    </div>
                                                ))}
                                            </div>
                                        </td>
                                        <td className="px-5 py-4">
                                            <div className="flex flex-wrap gap-2">
                                                {t.domains[0] ? (
                                                    <a
                                                        className="inline-flex items-center rounded-md bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800"
                                                        href={`http://${t.domains[0]}:8000/login`}
                                                    >
                                                        Open
                                                    </a>
                                                ) : null}
                                                <button
                                                    type="button"
                                                    onClick={() => ensureDb(t.id)}
                                                    className="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50"
                                                >
                                                    Ensure DB
                                                </button>
                                                {canManage ? (
                                                    <>
                                                        <button
                                                            type="button"
                                                            onClick={() => migrate(t.id)}
                                                            className="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50"
                                                        >
                                                            Migrate
                                                        </button>
                                                        {!t.archived_at ? (
                                                            <button
                                                                type="button"
                                                                onClick={() => archive(t.id)}
                                                                className="inline-flex items-center rounded-md border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-50"
                                                            >
                                                                Archive
                                                            </button>
                                                        ) : null}
                                                        <button
                                                            type="button"
                                                            onClick={() => destroy(t.id)}
                                                            className="inline-flex items-center rounded-md border border-red-300 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50"
                                                        >
                                                            Delete
                                                        </button>
                                                    </>
                                                ) : null}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </CentralLayout>
    );
}
