import React from 'react';
import CentralLayout from '../../Shared/CentralLayout';
import { Link, useForm } from '@inertiajs/react';

export default function ResetPassword({ token, email }) {
    const form = useForm({
        token,
        email: email || '',
        password: '',
        password_confirmation: '',
    });

    function submit(e) {
        e.preventDefault();
        form.post('/admin/reset-password');
    }

    return (
        <CentralLayout title="Reset password">
            <div className="mx-auto max-w-md">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h1 className="text-2xl font-semibold tracking-tight">Choose a new password</h1>

                    <form onSubmit={submit} className="mt-6 space-y-4">
                        <div>
                            <label className="text-sm font-medium text-slate-700">Email</label>
                            <input
                                value={form.data.email}
                                onChange={(e) => form.setData('email', e.target.value)}
                                className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                placeholder="admin@admin.com"
                                autoComplete="email"
                            />
                            {form.errors.email ? (
                                <div className="mt-2 text-sm text-red-700">{form.errors.email}</div>
                            ) : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">New password</label>
                            <input
                                type="password"
                                value={form.data.password}
                                onChange={(e) => form.setData('password', e.target.value)}
                                className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                autoComplete="new-password"
                            />
                            {form.errors.password ? (
                                <div className="mt-2 text-sm text-red-700">{form.errors.password}</div>
                            ) : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Confirm password</label>
                            <input
                                type="password"
                                value={form.data.password_confirmation}
                                onChange={(e) => form.setData('password_confirmation', e.target.value)}
                                className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                autoComplete="new-password"
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="inline-flex w-full items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                        >
                            Reset password
                        </button>

                        <div className="text-sm text-slate-600">
                            <Link href="/admin/login" className="hover:underline">
                                Back to login
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </CentralLayout>
    );
}
