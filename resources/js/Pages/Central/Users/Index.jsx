import React from 'react';
import CentralLayout from '../../Shared/CentralLayout';
import { Link, router, usePage } from '@inertiajs/react';

export default function UsersIndex({ users }) {
    const { props } = usePage();

    function updateRole(userId, role) {
        router.put(`/admin/users/${userId}/role`, { role });
    }

    function deactivate(userId) {
        if (!window.confirm('Deactivate this user?')) return;
        router.delete(`/admin/users/${userId}`);
    }

    function reactivate(userId) {
        router.post(`/admin/users/${userId}/restore`);
    }

    return (
        <CentralLayout title="Users">
            <div className="mx-auto max-w-6xl">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <h1 className="text-2xl font-semibold tracking-tight">Users</h1>
                            <p className="mt-2 text-sm text-slate-600">Central admin users and roles.</p>
                        </div>
                        <div className="flex gap-2">
                            <Link
                                href="/admin"
                                className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                            >
                                Back
                            </Link>
                            <Link
                                href="/admin/users/create"
                                className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                            >
                                New User
                            </Link>
                        </div>
                    </div>

                    {props?.flash?.success ? (
                        <div className="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {props.flash.success}
                        </div>
                    ) : null}

                    {props?.flash?.error ? (
                        <div className="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                            {props.flash.error}
                        </div>
                    ) : null}
                </div>

                <div className="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th className="px-5 py-3">Name</th>
                                    <th className="px-5 py-3">Email</th>
                                    <th className="px-5 py-3">Role</th>
                                    <th className="px-5 py-3">Status</th>
                                    <th className="px-5 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {users.map((u) => (
                                    <tr key={u.id} className="border-t border-slate-200">
                                        <td className="px-5 py-4 font-semibold text-slate-900">{u.name}</td>
                                        <td className="px-5 py-4 font-mono text-xs text-slate-700">{u.email}</td>
                                        <td className="px-5 py-4">
                                            <select
                                                className="rounded-md border border-slate-300 bg-white px-2 py-1 text-sm"
                                                value={u.role || 'staff'}
                                                onChange={(e) => updateRole(u.id, e.target.value)}
                                                disabled={!!u.deleted_at}
                                            >
                                                <option value="admin">admin</option>
                                                <option value="staff">staff</option>
                                            </select>
                                        </td>
                                        <td className="px-5 py-4">
                                            {u.deleted_at ? (
                                                <span className="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                                    Deactivated
                                                </span>
                                            ) : (
                                                <span className="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800">
                                                    Active
                                                </span>
                                            )}
                                        </td>
                                        <td className="px-5 py-4">
                                            <div className="flex flex-wrap gap-2">
                                                {!u.deleted_at ? (
                                                    <button
                                                        type="button"
                                                        onClick={() => deactivate(u.id)}
                                                        className="inline-flex items-center rounded-md border border-red-300 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50"
                                                    >
                                                        Deactivate
                                                    </button>
                                                ) : (
                                                    <button
                                                        type="button"
                                                        onClick={() => reactivate(u.id)}
                                                        className="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50"
                                                    >
                                                        Reactivate
                                                    </button>
                                                )}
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
