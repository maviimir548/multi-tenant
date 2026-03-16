import React from 'react';
import CentralLayout from '../../Shared/CentralLayout';
import { Link, useForm, usePage } from '@inertiajs/react';

export default function ForgotPassword() {
    const { props } = usePage();

    const form = useForm({
        email: '',
    });

    function submit(e) {
        e.preventDefault();
        form.post('/admin/forgot-password');
    }

    return (
        <CentralLayout title="Forgot password">
            <div className="mx-auto max-w-md">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h1 className="text-2xl font-semibold tracking-tight">Reset password</h1>
                    <p className="mt-2 text-sm text-slate-600">We will email you a reset link.</p>

                    {props?.flash?.success ? (
                        <div className="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {props.flash.success}
                        </div>
                    ) : null}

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

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="inline-flex w-full items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                        >
                            Email reset link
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
