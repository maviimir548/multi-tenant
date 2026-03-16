import React from 'react';
import { useForm } from '@inertiajs/react';
import CentralLayout from '../Shared/CentralLayout';

export default function CreateTenant({ postUrl = '/tenants' }) {
    const form = useForm({
        subdomain: '',
    });

    function submit(e) {
        e.preventDefault();
        form.post(postUrl);
    }

    return (
        <CentralLayout title="Create workspace">
            <div className="mx-auto max-w-2xl">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h1 className="text-2xl font-semibold tracking-tight">Create a workspace</h1>
                    <p className="mt-2 text-sm text-slate-600">
                        This will create a tenant on{' '}
                        <span className="font-mono">{'{subdomain}'}.127.0.0.1.nip.io</span>.
                    </p>

                    <form onSubmit={submit} className="mt-6 space-y-4">
                        <div>
                            <label className="text-sm font-medium text-slate-700">Subdomain</label>
                            <input
                                value={form.data.subdomain}
                                onChange={(e) => form.setData('subdomain', e.target.value)}
                                className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                placeholder="acme"
                                autoComplete="off"
                            />
                            {form.errors.subdomain && (
                                <div className="mt-2 text-sm text-red-700">{form.errors.subdomain}</div>
                            )}
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="inline-flex w-full items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                        >
                            Create &amp; Go To Login
                        </button>
                    </form>
                </div>

                <div className="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="text-sm font-semibold text-slate-900">What this does</div>
                    <div className="mt-2 text-sm text-slate-600">
                        Each tenant gets its own isolated database and its own users, reviews, and integrations.
                    </div>
                </div>
            </div>
        </CentralLayout>
    );
}
