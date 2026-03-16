import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthLayout from '../../Shared/AuthLayout';

export default function Login() {
    const form = useForm({
        email: '',
        password: '',
        remember: false,
    });

    function submit(e) {
        e.preventDefault();
        form.post('/login');
    }

    return (
        <AuthLayout title="Sign in">
            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h1 className="text-xl font-semibold tracking-tight">Login</h1>
                <p className="mt-1 text-sm text-slate-600">Sign in to your tenant workspace.</p>

                <form onSubmit={submit} className="mt-6 space-y-4">
                    <div>
                        <label className="text-sm font-medium text-slate-700">Email</label>
                        <input
                            type="email"
                            value={form.data.email}
                            onChange={(e) => form.setData('email', e.target.value)}
                            className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                            autoComplete="email"
                        />
                        {form.errors.email && <div className="mt-2 text-sm text-red-700">{form.errors.email}</div>}
                    </div>

                    <div>
                        <label className="text-sm font-medium text-slate-700">Password</label>
                        <input
                            type="password"
                            value={form.data.password}
                            onChange={(e) => form.setData('password', e.target.value)}
                            className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                            autoComplete="current-password"
                        />
                        {form.errors.password && (
                            <div className="mt-2 text-sm text-red-700">{form.errors.password}</div>
                        )}
                    </div>

                    <label className="flex items-center gap-2 text-sm text-slate-700">
                        <input
                            type="checkbox"
                            checked={form.data.remember}
                            onChange={(e) => form.setData('remember', e.target.checked)}
                            className="h-4 w-4 rounded border-slate-300"
                        />
                        Remember me
                    </label>

                    <button
                        type="submit"
                        disabled={form.processing}
                        className="inline-flex w-full items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                    >
                        Login
                    </button>
                </form>

                <div className="mt-6 text-sm text-slate-600">
                    Don&apos;t have an account?{' '}
                    <Link href="/register" className="font-medium text-slate-900 underline">
                        Register
                    </Link>
                </div>
            </div>
        </AuthLayout>
    );
}
