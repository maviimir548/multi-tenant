import React from 'react';
import TenantLayout from '../../Shared/TenantLayout';
import { Link, useForm, usePage } from '@inertiajs/react';

export default function Settings({ googleConfigured }) {
    const { props } = usePage();
    const error = props?.flash?.error;
    const success = props?.flash?.success;

    const form = useForm({
        client_id: '',
        client_secret: '',
    });

    function submit(e) {
        e.preventDefault();
        form.post('/integrations/settings/google');
    }

    return (
        <TenantLayout title="Integration Settings">
            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Integration Settings</h1>
                        <p className="mt-2 text-sm text-slate-600">
                            Store platform keys securely per tenant. Values are encrypted in the tenant database.
                        </p>
                    </div>

                    <Link
                        href="/integrations"
                        className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                    >
                        Back
                    </Link>
                </div>
            </div>

            {error ? (
                <div className="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">{error}</div>
            ) : null}

            {success ? (
                <div className="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {success}
                </div>
            ) : null}

            <div className="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div className="flex items-center justify-between gap-4">
                    <div>
                        <div className="font-semibold tracking-tight">Google Business Profile</div>
                        <div className="mt-1 text-sm text-slate-600">
                            Required to connect and import locations/reviews.
                        </div>
                    </div>
                    <span className="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                        {googleConfigured ? 'Configured' : 'Not configured'}
                    </span>
                </div>

                <form onSubmit={submit} className="mt-6 space-y-4">
                    <div>
                        <label className="text-sm font-medium text-slate-700">Client ID</label>
                        <input
                            value={form.data.client_id}
                            onChange={(e) => form.setData('client_id', e.target.value)}
                            className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                            placeholder="Google OAuth Client ID"
                            autoComplete="off"
                        />
                        {form.errors.client_id ? (
                            <div className="mt-2 text-sm text-red-700">{form.errors.client_id}</div>
                        ) : null}
                    </div>

                    <div>
                        <label className="text-sm font-medium text-slate-700">Client Secret</label>
                        <input
                            value={form.data.client_secret}
                            onChange={(e) => form.setData('client_secret', e.target.value)}
                            className="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                            placeholder="Google OAuth Client Secret"
                            autoComplete="off"
                        />
                        {form.errors.client_secret ? (
                            <div className="mt-2 text-sm text-red-700">{form.errors.client_secret}</div>
                        ) : null}
                    </div>

                    <button
                        type="submit"
                        disabled={form.processing}
                        className="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                    >
                        Save Keys
                    </button>

                    <div className="text-xs text-slate-500">
                        Google Cloud Console redirect URI must include:
                        <span className="ml-1 font-mono">http://127.0.0.1:8000/oauth/google/callback</span>
                    </div>
                </form>
            </div>
        </TenantLayout>
    );
}
