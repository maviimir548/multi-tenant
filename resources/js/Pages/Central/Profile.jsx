import React from 'react';
import CentralLayout from '../Shared/CentralLayout';
import { Link, useForm, usePage } from '@inertiajs/react';

export default function Profile({ user }) {
    const { props } = usePage();

    const form = useForm({
        name: user?.name || '',
        email: user?.email || '',
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    function submit(e) {
        e.preventDefault();
        form.put('/admin/profile');
    }

    return (
        <CentralLayout title="Profile">
            <div className="mx-auto max-w-2xl">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <h1 className="text-2xl font-semibold tracking-tight">Your profile</h1>
                            <p className="mt-2 text-sm text-slate-600">Update your email and password.</p>
                        </div>
                        <Link
                            href="/admin"
                            className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                        >
                            Back
                        </Link>
                    </div>

                    {props?.flash?.success ? (
                        <div className="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {props.flash.success}
                        </div>
                    ) : null}

                    <form onSubmit={submit} className="mt-6 space-y-4">
                        <div>
                            <label className="text-sm font-medium text-slate-700">Name</label>
                            <input
                                value={form.data.name}
                                onChange={(e) => form.setData('name', e.target.value)}
                                className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                autoComplete="name"
                            />
                            {form.errors.name ? <div className="mt-2 text-sm text-red-700">{form.errors.name}</div> : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Email</label>
                            <input
                                value={form.data.email}
                                onChange={(e) => form.setData('email', e.target.value)}
                                className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                autoComplete="email"
                            />
                            {form.errors.email ? <div className="mt-2 text-sm text-red-700">{form.errors.email}</div> : null}
                        </div>

                        <div className="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div className="text-sm font-semibold text-slate-900">Change password</div>
                            <div className="mt-3 grid grid-cols-1 gap-4">
                                <div>
                                    <label className="text-sm font-medium text-slate-700">Current password</label>
                                    <input
                                        type="password"
                                        value={form.data.current_password}
                                        onChange={(e) => form.setData('current_password', e.target.value)}
                                        className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                        autoComplete="current-password"
                                    />
                                    {form.errors.current_password ? (
                                        <div className="mt-2 text-sm text-red-700">{form.errors.current_password}</div>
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
                            </div>
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                        >
                            Save changes
                        </button>
                    </form>
                </div>
            </div>
        </CentralLayout>
    );
}
