import React, { useState } from 'react';
import CentralLayout from '../../Shared/CentralLayout';
import { Link, router, usePage } from '@inertiajs/react';

export default function UsersCreate({ roles }) {
    const { props } = usePage();
    const [form, setForm] = useState({
        name: '',
        email: '',
        role: roles?.[0] || 'staff',
        password: '',
        password_confirmation: '',
    });

    const errors = props?.errors || {};

    function submit(e) {
        e.preventDefault();
        router.post('/admin/users', form);
    }

    return (
        <CentralLayout title="Create user">
            <div className="mx-auto max-w-xl">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <h1 className="text-2xl font-semibold tracking-tight">New user</h1>
                            <p className="mt-2 text-sm text-slate-600">Create a central admin user.</p>
                        </div>
                        <Link
                            href="/admin/users"
                            className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                        >
                            Back
                        </Link>
                    </div>

                    <form onSubmit={submit} className="mt-6 space-y-4">
                        <div>
                            <label className="text-sm font-medium text-slate-700">Name</label>
                            <input
                                className="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                                value={form.name}
                                onChange={(e) => setForm({ ...form, name: e.target.value })}
                            />
                            {errors.name ? <div className="mt-1 text-sm text-red-700">{errors.name}</div> : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Email</label>
                            <input
                                type="email"
                                className="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                                value={form.email}
                                onChange={(e) => setForm({ ...form, email: e.target.value })}
                            />
                            {errors.email ? <div className="mt-1 text-sm text-red-700">{errors.email}</div> : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Role</label>
                            <select
                                className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                                value={form.role}
                                onChange={(e) => setForm({ ...form, role: e.target.value })}
                            >
                                {(roles || ['admin', 'staff']).map((r) => (
                                    <option key={r} value={r}>
                                        {r}
                                    </option>
                                ))}
                            </select>
                            {errors.role ? <div className="mt-1 text-sm text-red-700">{errors.role}</div> : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Password</label>
                            <input
                                type="password"
                                className="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                                value={form.password}
                                onChange={(e) => setForm({ ...form, password: e.target.value })}
                            />
                            {errors.password ? <div className="mt-1 text-sm text-red-700">{errors.password}</div> : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Confirm password</label>
                            <input
                                type="password"
                                className="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                                value={form.password_confirmation}
                                onChange={(e) => setForm({ ...form, password_confirmation: e.target.value })}
                            />
                        </div>

                        <div className="flex items-center justify-end gap-2 pt-2">
                            <button
                                type="submit"
                                className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                            >
                                Create
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </CentralLayout>
    );
}
